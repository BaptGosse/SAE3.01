<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Race Table Migration
 *
 * Creates the races table for individual competitions within raids.
 * A race is a specific competition (e.g., Sprint, Marathon) within a raid event.
 * Includes participant limits, age restrictions, pricing, difficulty, and team configurations.
 *
 * Foreign Keys:
 * - raid_id: Parent raid event (cascades on delete)
 * - race_id_vik_allocate: Race type/category (cascades on delete)
 * - user_id: Race organizer (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_race table with comprehensive race configuration fields.
     */
    public function up(): void
    {
        Schema::create('vik_race', function (Blueprint $table) {
            // Unique race identifier (primary key)
            $table->integer('race_id')->primary();
            // Parent raid event ID
            $table->integer('raid_id');
            // Race type/category ID (Sprint, Short, Medium, Long, Discovery)
            $table->integer('race_id_vik_allocate');
            // Race organizer user ID
            $table->string('user_id', 32);
            // Foreign key to parent raid (deletes race if raid is deleted)
            $table->foreign('raid_id')->references('raid_id')->on('vik_raid')->onDelete('cascade');
            // Foreign key to race type (deletes race if type is deleted)
            $table->foreign('race_id_vik_allocate')->references('race_id')->on('vik_race_type')->onDelete('cascade');
            // Foreign key to organizer user (deletes race if user is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Race name/title
            $table->string('race_name', 32);
            // Race start date/time
            $table->dateTime('race_start');
            // Race end date/time
            $table->dateTime('race_end');
            // Minimum participants required for race to proceed
            $table->integer('race_min_participant');
            // Maximum participants allowed (capacity limit)
            $table->integer('race_max_participant');
            // Difficulty level (e.g., 'Facile', 'Moyen', 'Difficile')
            $table->string('race_difficulty', 255);
            // License/registration price in euros (max 999.99)
            $table->decimal('race_licprice', 5, 2);
            // Race start/finish location address
            $table->string('race_address', 64);
            // Whether race uses electronic timing chips (true/false)
            $table->boolean('race_puce');
            // Minimum age to participate
            $table->integer('race_min_age');
            // Maximum age allowed
            $table->integer('race_limit_age');
            // Age of majority for legal requirements
            $table->integer('race_major_age');
            // Minimum number of teams required (optional)
            $table->integer('race_min_team')->nullable();
            // Maximum number of teams allowed (optional, null = unlimited)
            $table->integer('race_max_team')->nullable();
            // Maximum participants per team (optional, null = no limit)
            $table->integer('race_max_participant_team')->nullable();
            // Optional meal price in euros (max 99,999,999,999.99)
            $table->decimal('race_meal_price', 13, 2)->nullable();
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_race table, removing all race records.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_race');
    }
};
