<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->nullable()->index();
            $table->string('name');
            $table->string('division_id')->nullable(); // Exact Online division ID
            $table->string('exact_administration_code')->nullable();
            $table->enum('accounting_standard', ['GBR', 'RGS'])->default('GBR');
            $table->decimal('variance_threshold', 15, 2)->default(1000.00);
            $table->json('assigned_user_ids')->nullable(); // array of user IDs
            $table->string('database_name')->nullable(); // provisioned DB name
            $table->boolean('db_provisioned')->default(false);
            $table->timestamp('last_transaction_fetch')->nullable();
            $table->timestamps();
        });

        // Pivot: user ↔ company assignments
        Schema::create('company_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['company_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_user');
        Schema::dropIfExists('companies');
    }
};
