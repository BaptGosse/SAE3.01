<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Club Table Migration
 *
 * Creates the clubs table for sporting organizations.
 * Clubs can organize raids, have members, and are managed by a user owner.
 *
 * Foreign Keys:
 * - user_id: Club owner/manager (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_club table with owner relationship and location data.
     */
    public function up(): void
    {
        Schema::create('vik_club', function (Blueprint $table) {
            // Unique club identifier (primary key)
            $table->integer('club_id')->primary();
            // Club owner/manager user ID
            $table->string('user_id', 32);
            // Foreign key to user who owns/manages the club (deletes club if user is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Official club name
            $table->string('club_name', 32);
            // Street address of club headquarters
            $table->string('club_address', 64);
            // Postal/zip code for club location
            $table->integer('club_postal_code');
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_club table, removing all club records.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_club');
    }
};
