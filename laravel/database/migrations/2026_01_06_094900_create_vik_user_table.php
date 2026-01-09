<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * VIK Users Table Migration
 *
 * Creates the main users table for the VIK (Viking Raid) application.
 * Stores user authentication credentials, personal information, and medical documentation.
 *
 * Users can be participants, organizers, or administrators depending on their assigned roles.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates vik_user table with authentication and personal data fields.
     */
    public function up(): void
    {
        Schema::create('vik_user', function (Blueprint $table) {
            // Unique user identifier (primary key, custom format like 'USR_xxxxx')
            $table->string('user_id', 32)->primary();
            // Hashed user password for authentication
            $table->string('user_password', 32);
            // User's last name/family name
            $table->string('user_name', 32);
            // User's first name/given name
            $table->string('user_firstname', 32);
            // Date of birth (used for age verification and eligibility checks)
            $table->date('user_birth_date');
            // Phone number for contact purposes (stored as integer)
            $table->integer('user_phone');
            // Email address (unique, used for login and notifications)
            $table->string('user_email', 32)->unique();
            // Path to uploaded medical certificate document (nullable until uploaded)
            $table->string('user_medical_doc_path', 32)->nullable();
            // Laravel's remember me token for persistent authentication
            $table->rememberToken();
            // Created at and updated at timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops vik_user table, removing all user accounts and authentication data.
     */
    public function down(): void
    {
        Schema::dropIfExists('vik_user');
    }
};
