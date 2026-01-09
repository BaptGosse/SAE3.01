<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;

/**
 * Club Seeder
 *
 * Seeds three test clubs in the Normandy region for the VIK application.
 * Each club has an owner/manager user and organizes raid events.
 *
 * Clubs:
 * - Vikazim CO (ID: 1) - Main club in Caen, managed by USR002
 * - Caen Orient (ID: 2) - Secondary Caen club, managed by USR007
 * - Bayeux Raid (ID: 3) - Bayeux club, managed by USR021
 */
class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates three sporting clubs with complete address and contact information.
     */
    public function run(): void
    {
        $clubs = [
            // Vikazim CO - Main test club in Caen
            [
                'club_id' => 1,
                'user_id' => 'USR002',  // Francoise JORT (Club + Raid Manager)
                'club_name' => 'Vikazim CO',
                'club_address' => '15 Rue Sports, Caen',
                'club_postal_code' => 14000,
                'club_contact_info' => 'contact@vikazim.fr',
                'club_website' => 'https://www.vik.fr',
            ],
            // Caen Orient - Secondary club in Caen
            [
                'club_id' => 2,
                'user_id' => 'USR007',  // Antoine PETIT (Club Manager)
                'club_name' => 'Caen Orient',
                'club_address' => '2 Rue Paix, Caen',
                'club_postal_code' => 14000,
                'club_contact_info' => 'contact@caen.fr',
                'club_website' => null,
            ],
            // Bayeux Raid - Club in Bayeux
            [
                'club_id' => 3,
                'user_id' => 'USR021',  // Jean MULLER
                'club_name' => 'Bayeux Raid',
                'club_address' => '1 Rue Mer, Bayeux',
                'club_postal_code' => 14400,
                'club_contact_info' => 'bayeux@raid.fr',
                'club_website' => 'https://www.bayeux.fr',
            ],
        ];

        foreach ($clubs as $club) {
            Club::create($club);
        }
    }
}
