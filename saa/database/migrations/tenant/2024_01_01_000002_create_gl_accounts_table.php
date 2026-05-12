<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gl_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name')->nullable();
            $table->enum('standard', ['GBR', 'RGS']);
            $table->enum('report_type', ['PL', 'BS'])->nullable();
            // GBR: 3 levels | RGS: 4 levels
            $table->string('category', 100)->nullable();
            $table->string('subcategory', 100)->nullable();
            $table->string('sub_subcategory', 100)->nullable(); // RGS only
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gl_accounts');
    }
};
