<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Team Table Migration
 *
 * Creates the teams table for race participants.
 * Teams are groups of users competing together in a race.
 * Tracks bib numbers, payment status, and race results (time/points).
 *
 * Foreign Keys:
 * - race_id: Race the team is registered for (cascades on delete)
 * - user_id: Team captain/creator (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_team table with race results and payment tracking.
     */
    public function up(): void
    {
        Schema::create('vik_team', function (Blueprint $table) {
            // Unique team identifier (primary key)
            $table->integer('team_id')->primary();
            // Race this team is registered for
            $table->integer('race_id');
            // Team captain/creator user ID
            $table->string('user_id', 32);
            // Foreign key to race (deletes team if race is deleted)
            $table->foreign('race_id')->references('race_id')->on('vik_race')->onDelete('cascade');
            // Foreign key to team captain (deletes team if captain is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Team name
            $table->string('team_name', 32);
            // Path to team logo/image (optional)
            $table->string('team_image', 255)->nullable();
            // Bib/dossard number for race identification
            $table->integer('team_bib_number');
            // Payment status (1 = paid, 0 = not paid)
            $table->integer('team_has_paid', 1);
            // Total race completion time in seconds (null until race is completed)
            $table->integer('team_total_time')->nullable();
            // Total points scored (null until race is scored)
            $table->integer('team_total_point')->nullable();
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_team table, removing all team records.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_team');
    }
};
