<?php

namespace App\Http\Controllers;

use App\Services\ExactService;
use Illuminate\Http\Request;

class ExactCallbackController extends Controller
{
    public function __invoke(Request $request, ExactService $exactService)
    {
        $code  = $request->query('code');
        $state = $request->query('state');

        // CSRF state check
        if ($state !== session('exact_oauth_state')) {
            return redirect()->route('accounting-integration.connect')
                ->with('error', 'Invalid OAuth state. Please try connecting again.');
        }

        if (! $code) {
            return redirect()->route('accounting-integration.connect')
                ->with('error', 'No authorization code received from Exact Online.');
        }

        try {
            $exactService->handleCallback(auth()->user(), $code);
        } catch (\Throwable $e) {
            return redirect()->route('accounting-integration.connect')
                ->with('error', 'Failed to connect to Exact Online: ' . $e->getMessage());
        }

        return redirect()->route('accounting-integration.connect')
            ->with('success', 'Successfully connected to Exact Online!');
    }
}
