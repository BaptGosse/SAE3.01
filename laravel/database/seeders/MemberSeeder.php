<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            ['club_id' => 1, 'user_id' => 'USR001', 'memb_license_number' => 140001],
            ['club_id' => 1, 'user_id' => 'USR002', 'memb_license_number' => 140002],
            ['club_id' => 1, 'user_id' => 'USR003', 'memb_license_number' => 140003],
            ['club_id' => 2, 'user_id' => 'USR007', 'memb_license_number' => 140007],
            ['club_id' => 3, 'user_id' => 'USR021', 'memb_license_number' => 140021],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
