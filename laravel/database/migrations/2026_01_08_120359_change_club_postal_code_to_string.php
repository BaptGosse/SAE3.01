<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Change Club Postal Code to String Migration
 *
 * Modifies club_postal_code from integer to string type.
 * Necessary to support postal codes with leading zeros (e.g., French codes like "01000")
 * and international formats that may contain letters.
 *
 * Changes:
 * - Modifies: club_postal_code (integer -> string, max 5 chars, nullable)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Changes club_postal_code from integer to string in vik_club table.
     */
    public function up(): void
    {
        Schema::table('vik_club', function (Blueprint $table) {
            // Change postal code to string to preserve leading zeros and support international formats
            $table->string('club_postal_code', 5)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Reverts club_postal_code back to integer type (may lose leading zeros).
     */
    public function down(): void
    {
        Schema::table('vik_club', function (Blueprint $table) {
            // Revert postal code back to integer
            $table->integer('club_postal_code')->nullable()->change();
        });
    }
};
