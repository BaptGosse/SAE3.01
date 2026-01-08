<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clubs = [
            [
                'club_id' => 1,
                'user_id' => 'USR002',
                'club_name' => 'Vikazim CO',
                'club_address' => '15 Rue Sports, Caen',
                'club_postal_code' => 14000,
                'club_contact_info' => 'contact@vikazim.fr',
                'club_website' => 'https://www.vik.fr',
            ],
            [
                'club_id' => 2,
                'user_id' => 'USR007',
                'club_name' => 'Caen Orient',
                'club_address' => '2 Rue Paix, Caen',
                'club_postal_code' => 14000,
                'club_contact_info' => 'contact@caen.fr',
                'club_website' => null,
            ],
            [
                'club_id' => 3,
                'user_id' => 'USR021',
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
