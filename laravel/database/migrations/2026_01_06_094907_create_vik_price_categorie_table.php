<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Price Category Table Migration
 *
 * Creates the price categories table for age-based race pricing.
 * Allows races to have different prices based on participant age ranges.
 * Example: Children (6-12) pay 10€, Adults (13-59) pay 25€, Seniors (60+) pay 15€
 *
 * Foreign Keys:
 * - race_id: Associated race (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_price_categorie table for age-based pricing tiers.
     */
    public function up(): void
    {
        Schema::create('vik_price_categorie', function (Blueprint $table) {
            // Unique price category identifier (primary key)
            $table->integer('pric_id')->primary();
            // Associated race ID
            $table->integer('race_id');
            // Foreign key to race (deletes price category if race is deleted)
            $table->foreign('race_id')->references('race_id')->on('vik_race')->onDelete('cascade');
            // Price amount for this age category (stored as integer, likely in cents or euros)
            $table->integer('pric_amount');
            // Minimum age for this price category (inclusive)
            $table->integer('pric_min_age');
            // Maximum age for this price category (inclusive)
            $table->integer('pric_max_age');
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_price_categorie table, removing all price category definitions.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_price_categorie');
    }
};
