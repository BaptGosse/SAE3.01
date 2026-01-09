<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Race Type Table Migration
 *
 * Creates the race type classification table.
 * Race types categorize races by distance/duration (Sprint, Short, Medium, Long, Discovery).
 *
 * Used to standardize race categories across all raids.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_race_type table for race category definitions.
     */
    public function up(): void
    {
        Schema::create('vik_race_type', function (Blueprint $table) {
            // Unique race type identifier (primary key)
            $table->integer('race_id')->primary();
            // Race category label (e.g., 'Sprint', 'Courte', 'Moyenne', 'Longue', 'Découverte')
            $table->string('race_label', 20);
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_race_type table, removing all race category definitions.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_race_type');
    }
};
