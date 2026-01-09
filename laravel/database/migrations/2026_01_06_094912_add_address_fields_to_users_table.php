<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add Address Fields to Users Table Migration
 *
 * Modifies the vik_user table to add complete address information.
 * Changes user_phone from integer to string to support international formats.
 * Adds street address, city, postal code, and country fields.
 *
 * Changes:
 * - Modifies: user_phone (integer -> string, adds nullable)
 * - Adds: user_address, user_city, user_postal_code, user_country
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds address fields and modifies phone field type in vik_user table.
     */
    public function up(): void
    {
        Schema::table('vik_user', function (Blueprint $table) {
            // Change user_phone from integer to string to support international formats and prefixes
            $table->string('user_phone', 20)->nullable()->change();

            // Add street address field (optional)
            $table->string('user_address', 255)->nullable()->after('user_phone');
            // Add city field (optional)
            $table->string('user_city', 100)->nullable()->after('user_address');
            // Add postal/zip code field (optional)
            $table->string('user_postal_code', 20)->nullable()->after('user_city');
            // Add country field (optional, defaults to France)
            $table->string('user_country', 100)->nullable()->default('France')->after('user_postal_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes address fields and reverts phone field to integer type.
     */
    public function down(): void
    {
        Schema::table('vik_user', function (Blueprint $table) {
            // Remove address fields
            $table->dropColumn(['user_address', 'user_city', 'user_postal_code', 'user_country']);

            // Revert user_phone back to integer type
            $table->integer('user_phone')->nullable()->change();
        });
    }
};
