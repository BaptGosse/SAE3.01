<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Member Table Migration
 *
 * Creates the club membership junction table.
 * Represents the many-to-many relationship between users and clubs.
 * Tracks sports license numbers for each membership.
 *
 * Composite Primary Key: (club_id, user_id)
 *
 * Foreign Keys:
 * - club_id: Club being joined (cascades on delete)
 * - user_id: User joining the club (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_member junction table for user-club relationships.
     */
    public function up(): void
    {
        Schema::create('vik_member', function (Blueprint $table) {
            // Club identifier (part of composite primary key)
            $table->integer('club_id');
            // User identifier (part of composite primary key)
            $table->string('user_id', 32);
            // Foreign key to club (deletes membership if club is deleted)
            $table->foreign('club_id')->references('club_id')->on('vik_club')->onDelete('cascade');
            // Foreign key to user (deletes membership if user is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Sports license/membership number (optional)
            $table->integer('memb_license_number')->nullable();
            // Composite primary key ensures one membership per user per club
            $table->primary(['club_id', 'user_id']);
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_member table, removing all club membership records.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_member');
    }
};
