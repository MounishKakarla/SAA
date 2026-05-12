<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Extend Users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
        });

        // Extend Companies
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'business_type')) {
                $table->string('business_type')->nullable()->after('division_id');
                $table->string('address')->nullable()->after('business_type');
                $table->string('contact_name')->nullable()->after('address');
                $table->string('contact_phone')->nullable()->after('contact_name');
                $table->string('status_label')->default('New')->after('db_provisioned');
            }
        });

        // Create Fetch Requests (Screen 7 Audit Trail)
        Schema::create('fetch_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('FETCH'); // FETCH, ANALYZE, SYNC
            $table->string('period_range')->nullable(); // e.g., "2024 P01 - P06"
            $table->string('status')->default('QUEUED'); // QUEUED, PROCESSING, COMPLETED, FAILED
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fetch_requests');
        
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['business_type', 'address', 'contact_name', 'contact_phone', 'status_label']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
