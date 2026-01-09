<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sessions Table Migration
 *
 * Creates table for database-backed session storage.
 * Stores user session data including authentication state, cart contents, etc.
 *
 * Used when session driver is set to 'database' in config/session.php
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates sessions table for storing user session data.
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            // Unique session identifier (primary key)
            $table->string('id')->primary();
            // Associated user ID for authenticated sessions (indexed for efficient queries, nullable for guests)
            $table->foreignId('user_id')->nullable()->index();
            // IP address of the client (supports IPv6 with length 45)
            $table->string('ip_address', 45)->nullable();
            // Browser user agent string for session identification
            $table->text('user_agent')->nullable();
            // Serialized session data (flash messages, cart, auth state, etc.)
            $table->longText('payload');
            // Unix timestamp of last activity (indexed for garbage collection)
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops sessions table, removing all active session data.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
