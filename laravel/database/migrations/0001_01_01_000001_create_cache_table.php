<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cache Tables Migration
 *
 * Creates tables for Laravel's caching system:
 * - cache: Stores cached application data (key-value pairs with expiration)
 * - cache_locks: Manages atomic locks for concurrent operations
 *
 * These tables are used when cache driver is set to 'database' in config/cache.php
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates cache storage and locking tables for database-backed caching.
     */
    public function up(): void
    {
        // Main cache storage table
        Schema::create('cache', function (Blueprint $table) {
            // Cache key (unique identifier for cached item)
            $table->string('key')->primary();
            // Serialized cached value (supports large data with mediumText)
            $table->mediumText('value');
            // Unix timestamp when cache entry expires
            $table->integer('expiration');
        });

        // Cache lock table for preventing race conditions
        Schema::create('cache_locks', function (Blueprint $table) {
            // Lock identifier (primary key)
            $table->string('key')->primary();
            // Process/thread owner of the lock
            $table->string('owner');
            // Unix timestamp when lock expires
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops both cache tables, removing all cached data and locks.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
