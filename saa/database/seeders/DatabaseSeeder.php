<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Create demo tenant ────────────────────────────────────────────────
        // In a real stancl/tenancy setup, this would use the Tenant model.
        // For local dev, we seed users directly in the central DB.

        // ── Admin user ────────────────────────────────────────────────────────
        $admin = User::create([
            'tenant_id' => 'firm-demo',
            'name'      => 'SAA Admin',
            'email'     => 'admin@saa.test',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // ── Accountants ───────────────────────────────────────────────────────
        $accountant = User::create([
            'tenant_id' => 'firm-demo',
            'name'      => 'Jan de Vries',
            'email'     => 'jan@saa.test',
            'password'  => Hash::make('password'),
            'role'      => 'accountant',
            'is_active' => true,
        ]);

        $jrAccountant = User::create([
            'tenant_id' => 'firm-demo',
            'name'      => 'Sophie Bakker',
            'email'     => 'sophie@saa.test',
            'password'  => Hash::make('password'),
            'role'      => 'jr_accountant',
            'is_active' => true,
        ]);

        // ── Demo companies ────────────────────────────────────────────────────
        $company1 = Company::create([
            'tenant_id'           => 'firm-demo',
            'name'                => 'Bakkerij De Hoven BV',
            'division_id'         => '100001',
            'accounting_standard' => 'GBR',
            'variance_threshold'  => 1000.00,
            'database_name'       => null,
            'db_provisioned'      => false,
        ]);

        $company2 = Company::create([
            'tenant_id'           => 'firm-demo',
            'name'                => 'TechLogic Nederland BV',
            'division_id'         => '100002',
            'accounting_standard' => 'RGS',
            'variance_threshold'  => 5000.00,
            'database_name'       => null,
            'db_provisioned'      => false,
        ]);

        // ── Assign users to companies ──────────────────────────────────────────
        $company1->users()->attach([$admin->id, $accountant->id]);
        $company2->users()->attach([$admin->id, $jrAccountant->id]);

        $this->command->info('✅ Demo data seeded!');
        $this->command->info('   Admin:       admin@saa.test / password');
        $this->command->info('   Accountant:  jan@saa.test / password');
        $this->command->info('   Jr. Account: sophie@saa.test / password');
    }
}
