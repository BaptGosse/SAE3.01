<?php

namespace Database\Seeders;

use App\Models\Raid;
use Illuminate\Database\Seeder;

class RaidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $raids = [
            [
                'raid_id' => 10,
                'user_id' => 'USR002',
                'club_id' => 1,
                'raid_name' => 'Raid Normand 2026',
                'raid_start_insc' => '2025-12-01 08:00',
                'raid_end_insc' => '2026-03-01 23:59',
                'raid_start' => '2026-03-20 08:00',
                'raid_end' => '2026-03-21 18:00',
                'raid_contact_info' => 'contact@vikazim.fr',
                'raid_website' => 'www.vik.fr',
                'raid_address' => 'Grimbosq',
                'raid_image' => 'raid1.png',
            ],
            [
                'raid_id' => 20,
                'user_id' => 'USR009',
                'club_id' => 2,
                'raid_name' => 'Raid de Clécy',
                'raid_start_insc' => '2026-01-15 09:00',
                'raid_end_insc' => '2026-05-01 18:00',
                'raid_start' => '2026-05-15 07:00',
                'raid_end' => '2026-05-17 20:00',
                'raid_contact_info' => 'contact@caen.fr',
                'raid_website' => null,
                'raid_address' => 'Clécy',
                'raid_image' => 'raid2.jpg',
            ],
            [
                'raid_id' => 30,
                'user_id' => 'USR021',
                'club_id' => 3,
                'raid_name' => 'Bayeux Medieval Raid',
                'raid_start_insc' => '2026-06-01 08:00',
                'raid_end_insc' => '2026-08-30 20:00',
                'raid_start' => '2026-09-10 09:00',
                'raid_end' => '2026-09-11 17:00',
                'raid_contact_info' => 'bayeux@raid.fr',
                'raid_website' => 'www.bayeux.fr',
                'raid_address' => 'Bayeux',
                'raid_image' => 'raid3.png',
            ],
        ];

        foreach ($raids as $raid) {
            Raid::create($raid);
        }
    }
}
