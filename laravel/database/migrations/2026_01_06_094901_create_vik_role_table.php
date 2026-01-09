<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Roles Table Migration
 *
 * Creates the roles table for user permission management.
 * Roles define user access levels (e.g., admin, organizer, participant).
 *
 * Used in conjunction with vik_has table to assign roles to users.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_role table for defining user permission levels.
     */
    public function up(): void
    {
        Schema::create('vik_role', function (Blueprint $table) {
            // Unique role identifier (primary key)
            $table->integer('role_id')->primary();
            // Human-readable role name (e.g., 'admin', 'organizer', 'participant')
            $table->string('role_name', 32);
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_role table, removing all role definitions.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_role');
    }
};
