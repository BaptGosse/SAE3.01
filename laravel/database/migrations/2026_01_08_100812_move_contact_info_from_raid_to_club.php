<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new columns to vik_club
        Schema::table('vik_club', function (Blueprint $table) {
            $table->string('club_contact_info')->nullable()->after('club_postal_code');
            $table->string('club_website')->nullable()->after('club_contact_info');
        });

        // Copy data from vik_raid to vik_club (using the most recent raid for each club)
        $clubs = DB::table('vik_club')->get();
        foreach ($clubs as $club) {
            $latestRaid = DB::table('vik_raid')
                ->where('club_id', $club->club_id)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($latestRaid && ($latestRaid->raid_contact_info || $latestRaid->raid_website)) {
                DB::table('vik_club')
                    ->where('club_id', $club->club_id)
                    ->update([
                        'club_contact_info' => $latestRaid->raid_contact_info,
                        'club_website' => $latestRaid->raid_website,
                    ]);
            }
        }

        // Remove columns from vik_raid
        Schema::table('vik_raid', function (Blueprint $table) {
            $table->dropColumn(['raid_contact_info', 'raid_website']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add columns back to vik_raid
        Schema::table('vik_raid', function (Blueprint $table) {
            $table->string('raid_contact_info')->nullable()->after('raid_end');
            $table->string('raid_website')->nullable()->after('raid_contact_info');
        });

        // Remove columns from vik_club
        Schema::table('vik_club', function (Blueprint $table) {
            $table->dropColumn(['club_contact_info', 'club_website']);
        });
    }
};
