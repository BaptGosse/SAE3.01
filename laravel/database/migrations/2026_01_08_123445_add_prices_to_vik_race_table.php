<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add Age-Based Prices to Race Table Migration
 *
 * Adds separate pricing fields for minors and adults in race registration.
 * Provides simple age-based pricing as an alternative to the more complex price_categorie system.
 * Uses decimal(8,2) to store prices in euros with cents (e.g., 12.50€).
 *
 * Changes:
 * - Adds: race_price_minor (for participants under age of majority)
 * - Adds: race_price_adult (for adult participants)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds race_price_minor and race_price_adult columns to vik_race table.
     */
    public function up(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            // Price for minor participants (under age of majority, defaults to 0.00€)
            $table->decimal('race_price_minor', 8, 2)->nullable()->default(0)->after('race_difficulty');
            // Price for adult participants (defaults to 0.00€)
            $table->decimal('race_price_adult', 8, 2)->nullable()->default(0)->after('race_price_minor');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes age-based pricing columns from vik_race table.
     */
    public function down(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            $table->dropColumn(['race_price_minor', 'race_price_adult']);
        });
    }
};
