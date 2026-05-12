<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id'); // reference to central companies.id
            $table->string('title')->nullable();
            $table->json('periods_compared'); // e.g. [{"year":2024,"period":3},{"year":2024,"period":4}]
            $table->decimal('threshold_used', 15, 2)->nullable();
            $table->enum('status', ['pending', 'fetching_documents', 'generating', 'completed', 'failed'])->default('pending');
            $table->longText('report_body')->nullable(); // Final AI-generated HTML report
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('gl_account_code', 20)->index();
            $table->integer('period_a_year');
            $table->tinyInteger('period_a');
            $table->integer('period_b_year');
            $table->tinyInteger('period_b');
            $table->decimal('balance_a', 15, 2)->default(0);
            $table->decimal('balance_b', 15, 2)->default(0);
            $table->decimal('variance', 15, 2)->default(0);
            $table->decimal('threshold', 15, 2)->default(0);
            $table->enum('status', ['open', 'resolved', 'dismissed'])->default('open');
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flag_id')->constrained()->cascadeOnDelete();
            $table->string('gl_account_code', 20)->index();
            $table->string('exact_document_id', 100)->nullable();
            $table->string('document_type')->nullable();
            $table->string('subject')->nullable();
            $table->json('content')->nullable(); // full document JSON from Exact
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();
        });

        Schema::create('report_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flag_id')->constrained('flags')->cascadeOnDelete();
            $table->longText('summary_text'); // AI-generated per-flag summary
            $table->string('model_used')->nullable();
            $table->integer('tokens_used')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_summaries');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('flags');
        Schema::dropIfExists('reports');
    }
};
