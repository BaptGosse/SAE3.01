<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

/**
 * Member Seeder
 *
 * Seeds club memberships linking users to their clubs.
 * Members are users who belong to a club with a license number.
 *
 * Memberships:
 * - Club 1 (Vikazim CO): USR001, USR002 (owner), USR003
 * - Club 2 (Caen Orient): USR007 (owner)
 * - Club 3 (Bayeux Raid): USR021 (owner)
 */
class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates club memberships for club owners and test members.
     */
    public function run(): void
    {
        $members = [
            // Vikazim CO members
            ['club_id' => 1, 'user_id' => 'USR001', 'memb_license_number' => 140001],  // Pierre DORBEC
            ['club_id' => 1, 'user_id' => 'USR002', 'memb_license_number' => 140002],  // Francoise JORT (owner)
            ['club_id' => 1, 'user_id' => 'USR003', 'memb_license_number' => 140003],  // Thomas LECLERC
            // Caen Orient member
            ['club_id' => 2, 'user_id' => 'USR007', 'memb_license_number' => 140007],  // Antoine PETIT (owner)
            // Bayeux Raid member
            ['club_id' => 3, 'user_id' => 'USR021', 'memb_license_number' => 140021],  // Jean MULLER (owner)
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
