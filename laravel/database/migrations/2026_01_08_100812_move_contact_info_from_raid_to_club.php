<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Move Contact Info from Raid to Club Migration
 *
 * Migrates contact information and website fields from individual raids to clubs.
 * Rationale: Contact info is more appropriate at club level since clubs organize multiple raids.
 *
 * Migration Process:
 * 1. Add club_contact_info and club_website to vik_club
 * 2. Copy data from most recent raid for each club
 * 3. Remove raid_contact_info and raid_website from vik_raid
 *
 * Changes:
 * - Adds to vik_club: club_contact_info, club_website
 * - Removes from vik_raid: raid_contact_info, raid_website
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Moves contact information from raid level to club level with data migration.
     */
    public function up(): void
    {
        // Add new contact columns to vik_club
        Schema::table('vik_club', function (Blueprint $table) {
            // Club contact information (email or phone)
            $table->string('club_contact_info')->nullable()->after('club_postal_code');
            // Club official website URL
            $table->string('club_website')->nullable()->after('club_contact_info');
        });

        // Migrate data from vik_raid to vik_club (using the most recent raid for each club)
        $clubs = DB::table('vik_club')->get();
        foreach ($clubs as $club) {
            // Find the most recent raid for this club to copy contact info
            $latestRaid = DB::table('vik_raid')
                ->where('club_id', $club->club_id)
                ->orderBy('created_at', 'desc')
                ->first();

            // Copy contact info from raid to club if it exists
            if ($latestRaid && ($latestRaid->raid_contact_info || $latestRaid->raid_website)) {
                DB::table('vik_club')
                    ->where('club_id', $club->club_id)
                    ->update([
                        'club_contact_info' => $latestRaid->raid_contact_info,
                        'club_website' => $latestRaid->raid_website,
                    ]);
            }
        }

        // Remove old contact columns from vik_raid
        Schema::table('vik_raid', function (Blueprint $table) {
            $table->dropColumn(['raid_contact_info', 'raid_website']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * Reverts contact information back to raid level (data cannot be fully restored).
     */
    public function down(): void
    {
        // Add contact columns back to vik_raid
        Schema::table('vik_raid', function (Blueprint $table) {
            $table->string('raid_contact_info')->nullable()->after('raid_end');
            $table->string('raid_website')->nullable()->after('raid_contact_info');
        });

        // Remove contact columns from vik_club
        Schema::table('vik_club', function (Blueprint $table) {
            $table->dropColumn(['club_contact_info', 'club_website']);
        });
    }
};
