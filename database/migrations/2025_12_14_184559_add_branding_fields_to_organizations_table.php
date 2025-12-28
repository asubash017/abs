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
            // Organization Branding Fields
            $table->string('full_name')->nullable()->after('name'); // Full organization name
            $table->string('location')->nullable()->after('address'); // Location/City
            $table->string('fax')->nullable()->after('phone'); // Fax number
            
            // Branding Colors (JSON to store multiple color schemes)
            $table->json('branding_colors')->nullable()->after('logo'); // Primary, secondary, accent colors
            
            // Email Branding Settings (JSON)
            $table->json('email_branding')->nullable()->after('branding_colors'); // Email header, footer, signature
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn([
                'full_name',
                'location',
                'fax',
                'branding_colors',
                'email_branding'
            ]);
        });
    }
};
