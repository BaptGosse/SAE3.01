<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Queue System Tables Migration
 *
 * Creates tables for Laravel's queue system:
 * - jobs: Pending queue jobs waiting for processing
 * - job_batches: Grouped jobs that can be tracked/managed together
 * - failed_jobs: Jobs that exceeded retry attempts or threw exceptions
 *
 * Used when queue driver is set to 'database' in config/queue.php
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates queue management tables for asynchronous job processing.
     */
    public function up(): void
    {
        // Queue jobs table for pending tasks
        Schema::create('jobs', function (Blueprint $table) {
            // Auto-incrementing job identifier
            $table->id();
            // Queue name (indexed for efficient job retrieval by queue)
            $table->string('queue')->index();
            // Serialized job data including class name and parameters
            $table->longText('payload');
            // Number of times this job has been attempted
            $table->unsignedTinyInteger('attempts');
            // Timestamp when job was reserved by a worker (null if not reserved)
            $table->unsignedInteger('reserved_at')->nullable();
            // Timestamp when job becomes available for processing
            $table->unsignedInteger('available_at');
            // Timestamp when job was created
            $table->unsignedInteger('created_at');
        });

        // Job batches table for grouped job management
        Schema::create('job_batches', function (Blueprint $table) {
            // Unique batch identifier (UUID)
            $table->string('id')->primary();
            // Human-readable batch name for identification
            $table->string('name');
            // Total number of jobs in this batch
            $table->integer('total_jobs');
            // Number of jobs still waiting to be processed
            $table->integer('pending_jobs');
            // Number of jobs that failed in this batch
            $table->integer('failed_jobs');
            // JSON array of failed job IDs for reference
            $table->longText('failed_job_ids');
            // Batch configuration options (JSON, nullable)
            $table->mediumText('options')->nullable();
            // Timestamp when batch was cancelled (null if not cancelled)
            $table->integer('cancelled_at')->nullable();
            // Timestamp when batch was created
            $table->integer('created_at');
            // Timestamp when batch completed (null if still processing)
            $table->integer('finished_at')->nullable();
        });

        // Failed jobs table for debugging and retry purposes
        Schema::create('failed_jobs', function (Blueprint $table) {
            // Auto-incrementing failed job identifier
            $table->id();
            // Unique UUID for this failed job attempt
            $table->string('uuid')->unique();
            // Queue connection name (database, redis, sqs, etc.)
            $table->text('connection');
            // Queue name where job failed
            $table->text('queue');
            // Serialized job data for potential retry
            $table->longText('payload');
            // Full exception stack trace for debugging
            $table->longText('exception');
            // Timestamp when job failed (defaults to current time)
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops all queue-related tables, removing job history and pending jobs.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
