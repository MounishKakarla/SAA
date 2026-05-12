<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Company-level transactions table.
 * Runs inside each company's dedicated database.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('financial_year');
            $table->tinyInteger('period'); // 1–12
            $table->string('gl_account_code', 20)->index();
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['debit', 'credit']);
            $table->enum('report_type', ['PL', 'BS']); // P&L or Balance Sheet
            $table->string('journal', 20)->nullable();
            $table->string('vat_code', 10)->nullable();
            $table->decimal('vat_amount', 15, 2)->nullable();
            $table->string('document_number', 50)->nullable();
            $table->string('document_reference', 100)->nullable();
            $table->string('exact_entry_id', 100)->nullable()->unique(); // prevent duplicate imports
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();

            $table->index(['financial_year', 'period']);
            $table->index(['financial_year', 'period', 'gl_account_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
