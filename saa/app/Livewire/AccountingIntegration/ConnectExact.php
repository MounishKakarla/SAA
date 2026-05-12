<?php

namespace App\Livewire\AccountingIntegration;

use App\Models\User;
use App\Services\ExactService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Accounting Integration')]
class ConnectExact extends Component
{
    public bool $isConnected = false;
    public string $error = '';

    public function mount(ExactService $exactService): void
    {
        $user = auth()->user();
        $this->isConnected = $user->hasExactToken() && ! $user->exactTokenExpired();
    }

    /**
     * Redirect to Exact Online authorization page.
     */
    public function connectExact(ExactService $exactService): mixed
    {
        $state = csrf_token();
        session(['exact_oauth_state' => $state]);

        return $this->redirect($exactService->getAuthorizationUrl($state));
    }

    /**
     * Disconnect the current user from Exact.
     */
    public function disconnectCurrent(): void
    {
        auth()->user()->update(['exact_token' => null, 'exact_refresh_token' => null, 'exact_token_expires_at' => null]);
        $this->isConnected = false;
        $this->dispatch('notify', type: 'success', message: 'Disconnected from Exact Online.');
    }

    public function render()
    {
        // Only get users who have a token set, to display in the connected accounts list
        $connectedUsers = User::whereNotNull('exact_token')->get();

        return view('livewire.accounting-integration.connect-exact', [
            'connectedUsers' => $connectedUsers
        ]);
    }
}
