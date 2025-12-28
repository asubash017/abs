<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::hasColumn('organizations', 'full_name')) {
                $table->string('full_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('organizations', 'location')) {
                $table->string('location')->nullable()->after('address');
            }
            if (!Schema::hasColumn('organizations', 'fax')) {
                $table->string('fax')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('organizations', 'branding_colors')) {
                $table->json('branding_colors')->nullable()->after('settings');
            }
            if (!Schema::hasColumn('organizations', 'email_branding')) {
                $table->json('email_branding')->nullable()->after('branding_colors');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'location', 'fax', 'branding_colors', 'email_branding']);
        });
    }
};
