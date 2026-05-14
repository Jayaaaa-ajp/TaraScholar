<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone')->nullable()->after('email');
            });
        }

        if (!Schema::hasColumn('users', 'address')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('address')->nullable()->after('phone');
            });
        }

        if (!Schema::hasColumn('scholarship_applications', 'applicant_name')) {
            Schema::table('scholarship_applications', function (Blueprint $table) {
                $table->string('applicant_name')->nullable()->after('scholarship_id');
                $table->string('applicant_email')->nullable()->after('applicant_name');
                $table->string('applicant_phone')->nullable()->after('applicant_email');
                $table->text('applicant_address')->nullable()->after('applicant_phone');
            });
        }

        // Update ENUM status column to include 'viewed'
        DB::statement("ALTER TABLE scholarship_applications MODIFY status ENUM('pending', 'approved', 'rejected', 'withdrawn', 'viewed') NOT NULL DEFAULT 'pending'");
        DB::statement("UPDATE scholarship_applications SET status = 'viewed' WHERE status IN ('pending', 'withdrawn')");
        DB::statement("ALTER TABLE scholarship_applications MODIFY status ENUM('viewed', 'approved', 'rejected') NOT NULL DEFAULT 'viewed'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE scholarship_applications MODIFY status ENUM('pending', 'approved', 'rejected', 'withdrawn') NOT NULL DEFAULT 'pending'");

        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->dropColumn(['applicant_name', 'applicant_email', 'applicant_phone', 'applicant_address']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'address']);
        });
    }
};
