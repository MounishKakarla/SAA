<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind ExactService as singleton (shares connection state)
        $this->app->singleton(\App\Services\ExactService::class);
        $this->app->singleton(\App\Services\AiAnalysisService::class);
        $this->app->singleton(\App\Services\ReportEngine::class);
    }

    public function boot(): void
    {
        // Dynamically register company DB connections at runtime.
        // Called when a company connection is needed (e.g., 'company_5').
        //
        // Usage: DB::connection('company_5')->table('transactions')->...
        //
        // The connection template is resolved lazily to avoid overhead on startup.
    }

    /**
     * Register a dynamic database connection for a company.
     * Called by middleware or service layer before using a company DB.
     */
    public static function registerCompanyConnection(int $companyId, string $dbName): void
    {
        $key = "database.connections.company_{$companyId}";

        if (Config::get($key)) {
            return; // Already registered
        }

        Config::set($key, [
            'driver'    => 'mysql',
            'host'      => config('database.connections.mysql.host'),
            'port'      => config('database.connections.mysql.port'),
            'database'  => $dbName,
            'username'  => config('database.connections.mysql.username'),
            'password'  => config('database.connections.mysql.password'),
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => '',
            'strict'    => true,
        ]);
    }
}
