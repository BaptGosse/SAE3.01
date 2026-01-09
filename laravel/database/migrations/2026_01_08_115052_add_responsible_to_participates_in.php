<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add Responsible User to Participates In Table Migration
 *
 * Adds a responsible/guardian user field to team participation records.
 * Allows tracking of legal guardians for minor participants.
 * Essential for races with age restrictions requiring parental consent.
 *
 * Foreign Key:
 * - responsible_user_id: Legal guardian/responsible adult (set null on delete)
 *
 * Changes:
 * - Adds: responsible_user_id (nullable)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds responsible_user_id field to vik_participates_in table.
     */
    public function up(): void
    {
        Schema::table('vik_participates_in', function (Blueprint $table) {
            // Legal guardian/responsible adult user ID (for minor participants)
            $table->string('responsible_user_id')->nullable()->after('user_id');
            // Foreign key to responsible user (sets to null if responsible user is deleted)
            $table->foreign('responsible_user_id')
                ->references('user_id')
                ->on('vik_user')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes responsible_user_id field and its foreign key from vik_participates_in table.
     */
    public function down(): void
    {
        Schema::table('vik_participates_in', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['responsible_user_id']);
            // Then drop the column
            $table->dropColumn('responsible_user_id');
        });
    }
};
