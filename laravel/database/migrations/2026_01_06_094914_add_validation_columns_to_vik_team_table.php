<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add Validation Columns to Team Table Migration
 *
 * Adds race day validation and bib distribution tracking fields.
 * Enables organizers to track:
 * - Team presence verification on race day
 * - Document verification (medical certificates, IDs, etc.)
 * - Payment confirmation
 * - Bib/dossard distribution status
 *
 * Also modifies team_bib_number to string for generated bib formats.
 *
 * Changes:
 * - Adds: team_presence_checked, team_documents_verified, team_payment_verified, team_bib_distributed
 * - Modifies: team_bib_number (integer -> string)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds race day validation fields and modifies bib number type in vik_team table.
     */
    public function up(): void
    {
        Schema::table('vik_team', function (Blueprint $table) {
            // Race day validation columns
            // Team presence verified on race day (false until checked in)
            $table->boolean('team_presence_checked')->default(false)->after('team_is_paid');
            // Required documents verified (medical certificates, IDs, etc.)
            $table->boolean('team_documents_verified')->default(false)->after('team_presence_checked');
            // Payment verified as received
            $table->boolean('team_payment_verified')->default(false)->after('team_documents_verified');

            // Bib distribution column
            // Bib/dossard distributed to team (false until handed out)
            $table->boolean('team_bib_distributed')->default(false)->after('team_payment_verified');

            // Modify team_bib_number to accept string format for generated bibs (e.g., 'A-042', 'SPRINT-123')
            $table->string('team_bib_number', 100)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes validation columns and reverts bib number to integer type.
     */
    public function down(): void
    {
        Schema::table('vik_team', function (Blueprint $table) {
            // Remove race day validation columns
            $table->dropColumn([
                'team_presence_checked',
                'team_documents_verified',
                'team_payment_verified',
                'team_bib_distributed',
            ]);

            // Revert team_bib_number back to integer type
            $table->integer('team_bib_number')->change();
        });
    }
};
