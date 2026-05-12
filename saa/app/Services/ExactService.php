<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Picqer\Financials\Exact\Connection;
use RuntimeException;

/**
 * Handles all Exact Online OAuth2 flows and API interactions.
 */
class ExactService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $redirectUri;
    protected string $baseUrl;

    public function __construct()
    {
        $this->clientId     = config('services.exact.client_id');
        $this->clientSecret = config('services.exact.client_secret');
        $this->redirectUri  = config('services.exact.redirect_uri');
        $this->baseUrl      = config('services.exact.base_url', 'https://start.exactonline.nl');
    }

    // -------------------------------------------------------------------------
    // OAuth2 — Authorization Code Flow
    // -------------------------------------------------------------------------

    /**
     * Generate the Exact Online authorization URL.
     */
    public function getAuthorizationUrl(string $state): string
    {
        $params = http_build_query([
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'response_type' => 'code',
            'state'         => $state,
        ]);

        return "{$this->baseUrl}/api/oauth2/auth?{$params}";
    }

    /**
     * Exchange authorization code for access + refresh tokens.
     * Stores them encrypted on the User record.
     */
    public function handleCallback(User $user, string $code): void
    {
        $response = Http::asForm()->post("{$this->baseUrl}/api/oauth2/token", [
            'code'          => $code,
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri'  => $this->redirectUri,
            'grant_type'    => 'authorization_code',
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Failed to exchange Exact authorization code: ' . $response->body());
        }

        $this->storeTokens($user, $response->json());
    }

    /**
     * Refresh the access token using the stored refresh token.
     */
    public function refreshToken(User $user): void
    {
        $token = $user->exact_token;

        if (empty($token['refresh_token'])) {
            throw new RuntimeException('No refresh token available. User must reconnect Exact.');
        }

        $response = Http::asForm()->post("{$this->baseUrl}/api/oauth2/token", [
            'refresh_token' => $token['refresh_token'],
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type'    => 'refresh_token',
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Failed to refresh Exact token: ' . $response->body());
        }

        $this->storeTokens($user, $response->json());
    }

    /**
     * Store tokens on the user record (encrypted).
     */
    protected function storeTokens(User $user, array $data): void
    {
        $user->update([
            'exact_token' => [
                'access_token'  => $data['access_token'],
                'refresh_token' => $data['refresh_token'] ?? $user->exact_token['refresh_token'] ?? null,
                'expires_at'    => now()->timestamp + ($data['expires_in'] ?? 600),
                'token_type'    => $data['token_type'] ?? 'Bearer',
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // Connection Factory
    // -------------------------------------------------------------------------

    /**
     * Build an authenticated Picqer Exact connection for a user.
     * Auto-refreshes token if expired.
     */
    public function getConnection(User $user): Connection
    {
        if ($user->exactTokenExpired()) {
            $this->refreshToken($user);
            $user->refresh();
        }

        $token  = $user->exact_token;
        $conn   = new Connection();

        $conn->setClientId($this->clientId);
        $conn->setClientSecret($this->clientSecret);
        $conn->setRedirectUrl($this->redirectUri);
        $conn->setAccessToken($token['access_token']);
        $conn->setRefreshToken($token['refresh_token']);
        $conn->setTokenExpires($token['expires_at']);
        $conn->setExactOnlineUrl($this->baseUrl);
        $conn->setBaseUrl("{$this->baseUrl}/api/v1");

        // Callback to persist refreshed tokens automatically
        $conn->setTokenUpdateCallback(function (Connection $conn) use ($user) {
            $user->update([
                'exact_token' => [
                    'access_token'  => $conn->getAccessToken(),
                    'refresh_token' => $conn->getRefreshToken(),
                    'expires_at'    => $conn->getTokenExpires(),
                    'token_type'    => 'Bearer',
                ],
            ]);
        });

        return $conn;
    }

    // -------------------------------------------------------------------------
    // API Calls
    // -------------------------------------------------------------------------

    /**
     * Fetch all divisions (client companies) available to the user in Exact.
     */
    public function getDivisions(User $user): array
    {
        $conn = $this->getConnection($user);

        $response = Http::withToken($user->exact_token['access_token'])
            ->get("{$this->baseUrl}/api/v1/current/Me", [
                '$select' => 'CurrentDivision,DivisionCode',
            ]);

        // Fetch the full list of divisions the user has access to
        $divisionsResponse = Http::withToken($user->exact_token['access_token'])
            ->get("{$this->baseUrl}/api/v1/{$response->json('d.results.0.CurrentDivision')}/hrm/Divisions", [
                '$select' => 'Code,Description,HID',
            ]);

        return $divisionsResponse->json('d.results', []);
    }

    /**
     * Fetch transaction lines for a company in a given year/period range.
     * Returns array of raw transaction data.
     */
    public function getTransactionLines(User $user, int $divisionId, int $year, int $periodFrom, int $periodTo): array
    {
        $accessToken = $user->exact_token['access_token'];
        $allLines    = [];
        $url         = "{$this->baseUrl}/api/v1/{$divisionId}/bulk/Finance/TransactionLines";

        $params = [
            '$filter' => "FinancialYear eq {$year} and FinancialPeriod ge {$periodFrom} and FinancialPeriod le {$periodTo}",
            '$select' => 'ID,FinancialYear,FinancialPeriod,GLAccountCode,AmountDC,Type,ReportingCode,'
                       . 'Journal,VATCode,VATBaseAmountDC,EntryNumber,Document',
            '$top'    => 1000,
        ];

        // Handle pagination via @odata.nextLink / __next
        do {
            $response = Http::withToken($accessToken)->get($url, $params);
            $data     = $response->json('d', []);
            $results  = $data['results'] ?? [];
            $allLines = array_merge($allLines, $results);
            $url      = $data['__next'] ?? null;
            $params   = []; // Clear params for subsequent paginated requests
        } while ($url);

        return $allLines;
    }

    /**
     * Fetch documents linked to a GL account code.
     */
    public function getDocumentsForGlAccount(User $user, int $divisionId, string $glCode, int $year, int $period): array
    {
        $accessToken = $user->exact_token['access_token'];

        $response = Http::withToken($accessToken)
            ->get("{$this->baseUrl}/api/v1/{$divisionId}/documents/Documents", [
                '$filter' => "FinancialYear eq {$year} and FinancialPeriod eq {$period}",
                '$select' => 'ID,Type,Subject,Modified,Body',
                '$top'    => 100,
            ]);

        return $response->json('d.results', []);
    }
}
