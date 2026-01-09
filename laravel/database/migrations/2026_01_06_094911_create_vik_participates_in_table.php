<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Participates In (Team-User) Table Migration
 *
 * Creates the team participation junction table.
 * Represents the many-to-many relationship between users and teams.
 * Tracks which users are members of which teams for races.
 *
 * Composite Primary Key: (team_id, user_id)
 *
 * Foreign Keys:
 * - team_id: Team being joined (cascades on delete)
 * - user_id: User joining the team (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_participates_in junction table for team membership.
     */
    public function up(): void
    {
        Schema::create('vik_participates_in', function (Blueprint $table) {
            // Team identifier (part of composite primary key)
            $table->integer('team_id');
            // User identifier (part of composite primary key)
            $table->string('user_id', 32);
            // Foreign key to team (deletes participation if team is deleted)
            $table->foreign('team_id')->references('team_id')->on('vik_team')->onDelete('cascade');
            // Foreign key to user (deletes participation if user is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Composite primary key ensures one participation per user per team
            $table->primary(['team_id', 'user_id']);
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_participates_in table, removing all team participation records.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_participates_in');
    }
};
