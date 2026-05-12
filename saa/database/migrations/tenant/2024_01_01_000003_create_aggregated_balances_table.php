<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aggregated_balances', function (Blueprint $table) {
            $table->id();
            $table->string('gl_account_code', 20)->index();
            $table->smallInteger('financial_year');
            $table->tinyInteger('period');
            $table->decimal('total_credit', 15, 2)->default(0);
            $table->decimal('total_debit', 15, 2)->default(0);
            // net_balance = total_credit - total_debit
            $table->decimal('net_balance', 15, 2)->default(0);
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();

            $table->unique(['gl_account_code', 'financial_year', 'period']);
            $table->index(['financial_year', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aggregated_balances');
    }
};
