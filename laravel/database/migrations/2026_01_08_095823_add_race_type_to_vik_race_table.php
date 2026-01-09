<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add Race Type to Race Table Migration
 *
 * Adds a race type classification field to distinguish between competitive and leisure races.
 * Examples: 'Loisir' (leisure), 'Compétition' (competitive), 'Découverte' (discovery)
 *
 * This is separate from race_id_vik_allocate which categorizes by distance/duration.
 *
 * Changes:
 * - Adds: race_type (default 'Loisir')
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds race_type classification column to vik_race table.
     */
    public function up(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            // Race type classification (Loisir/Compétition/etc., defaults to 'Loisir')
            $table->string('race_type', 20)->default('Loisir')->after('race_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes race_type column from vik_race table.
     */
    public function down(): void
    {
        Schema::table('vik_race', function (Blueprint $table) {
            $table->dropColumn('race_type');
        });
    }
};
