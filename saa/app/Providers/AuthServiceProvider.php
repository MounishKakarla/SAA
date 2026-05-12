<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // ── Core role gate ────────────────────────────────────────────────────
        Gate::define('manage-users', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('manage-companies', function (User $user): bool {
            return $user->isAdmin();
        });

        // ── Company access gate ───────────────────────────────────────────────
        Gate::define('view-company', function (User $user, \App\Models\Company $company): bool {
            return $company->isAccessibleBy($user);
        });

        // ── Reports ───────────────────────────────────────────────────────────
        Gate::define('access-reports', function (User $user, \App\Models\Company $company): bool {
            return $company->isAccessibleBy($user);
        });
    }
}
