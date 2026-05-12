<?php

namespace App\Jobs;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

/**
 * Provisions a new dedicated MySQL database for a company and runs all company-level migrations.
 */
class ProvisionCompanyDatabaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries   = 3;

    public function __construct(
        public readonly int $companyId,
        public readonly int $assignedUserId,
    ) {}

    public function handle(): void
    {
        $company    = Company::findOrFail($this->companyId);
        $dbName     = 'company_' . $this->companyId;

        // 1. Create the database
        DB::statement("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // 2. Register a runtime DB connection for this company
        Config::set("database.connections.{$dbName}", [
            'driver'    => 'mysql',
            'host'      => config('database.connections.mysql.host'),
            'port'      => config('database.connections.mysql.port'),
            'database'  => $dbName,
            'username'  => config('database.connections.mysql.username'),
            'password'  => config('database.connections.mysql.password'),
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => '',
        ]);

        // 3. Run tenant (company-level) migrations on the new DB
        Artisan::call('migrate', [
            '--database' => $dbName,
            '--path'     => 'database/migrations/tenant',
            '--force'    => true,
        ]);

        // 4. Mark company as provisioned
        $company->update([
            'database_name'  => $dbName,
            'db_provisioned' => true,
        ]);

        // 5. Assign the user to this company
        DB::table('company_user')->updateOrInsert(
            ['company_id' => $this->companyId, 'user_id' => $this->assignedUserId],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
}
