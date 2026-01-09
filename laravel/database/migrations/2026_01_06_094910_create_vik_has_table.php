<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Has (User-Role) Table Migration
 *
 * Creates the user-role junction table for role-based access control.
 * Represents the many-to-many relationship between users and roles.
 * Allows users to have multiple roles (e.g., participant + organizer).
 *
 * Composite Primary Key: (role_id, user_id)
 *
 * Foreign Keys:
 * - role_id: Role being assigned (cascades on delete)
 * - user_id: User receiving the role (cascades on delete)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_has junction table for user-role assignments.
     */
    public function up(): void
    {
        Schema::create('vik_has', function (Blueprint $table) {
            // Role identifier (part of composite primary key)
            $table->integer('role_id');
            // User identifier (part of composite primary key)
            $table->string('user_id', 32);
            // Foreign key to role (deletes assignment if role is deleted)
            $table->foreign('role_id')->references('role_id')->on('vik_role')->onDelete('cascade');
            // Foreign key to user (deletes assignment if user is deleted)
            $table->foreign('user_id')->references('user_id')->on('vik_user')->onDelete('cascade');
            // Composite primary key ensures one assignment per user per role
            $table->primary(['role_id', 'user_id']);
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_has table, removing all user-role assignments.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_has');
    }
};
