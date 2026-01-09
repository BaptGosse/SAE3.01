<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add Validated Status to Member Table Migration
 *
 * Adds validation status field to club membership records.
 * Allows club administrators to approve/reject membership requests.
 * The field is indexed for efficient querying of pending validations.
 *
 * Changes:
 * - Adds: validated_status (indexed, default 0 = pending)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds validated_status column to vik_member table.
     */
    public function up(): void
    {
        Schema::table('vik_member', function (Blueprint $table) {
            // Validation status (0 = pending, 1 = validated, indexed for efficient queries)
            $table->integer('validated_status')->default(0)->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes validated_status column from vik_member table.
     */
    public function down(): void
    {
        Schema::table('vik_member', function (Blueprint $table) {
            $table->dropColumn('validated_status');
        });
    }
};
