<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Raid Table Migration
 *
 * Creates the raids table for multi-race sporting events.
 * A raid is an event that contains multiple individual races.
 * Includes registration periods, event dates, contact info, and venue details.
 *
 * Foreign Keys:
 * - user_id: Event organizer (cascades on delete)
 * - club_id: Organizing club (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_raid table with event details and relationships.
     */
    public function up(): void
    {
        Schema::create('vik_raid', function (Blueprint $table) {
            // Unique raid identifier (primary key)
            $table->integer('raid_id')->primary();
            // Organizer user ID
            $table->string('user_id', 32);
            // Organizing club ID
            $table->integer('club_id');
            // Foreign key to organizer user (deletes raid if user is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Foreign key to organizing club (deletes raid if club is deleted)
            $table->foreign('club_id')->references('club_id')->on('vik_club')->onDelete('cascade');
            // Raid event name
            $table->string('raid_name', 32);
            // Registration period start date/time
            $table->dateTime('raid_start_insc');
            // Registration period end date/time
            $table->dateTime('raid_end_insc');
            // Event start date/time
            $table->dateTime('raid_start');
            // Event end date/time
            $table->dateTime('raid_end');
            // Contact information for inquiries (email or phone)
            $table->string('raid_contact_info', 64);
            // Official raid website URL (optional)
            $table->string('raid_website', 255)->nullable();
            // Physical address of raid venue (optional)
            $table->string('raid_address', 64)->nullable();
            // Path to raid promotional image (optional)
            $table->string('raid_image', 255)->nullable();
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_raid table, removing all raid event records.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_raid');
    }
};
