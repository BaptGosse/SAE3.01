<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur système pour les clubs si nécessaire
        $systemUser = User::query()->firstOrCreate(
            ['user_email' => 'system@orientation.fr'],
            [
                'user_id' => 'USR000',
                'user_firstname' => 'Système',
                'user_lastname' => 'Administrateur',
                'user_pwd' => Hash::make('password'),
                'user_birthdate' => '1990-01-01',
                'user_phone' => '0000000000',
            ]
        );

        // Attribuer le rôle admin
        if (! $systemUser->roles()->where('vik_has.role_id', 1)->exists()) {
            $systemUser->roles()->attach(1);
        }

        $clubs = [
            ['club_name' => 'Balise 77', 'club_address' => 'Seine-et-Marne', 'club_zipcode' => '77000'],
            ['club_name' => 'CO Amiens', 'club_address' => 'Amiens', 'club_zipcode' => '80000'],
            ['club_name' => 'COCS - Compiègne', 'club_address' => 'Compiègne', 'club_zipcode' => '60200'],
            ['club_name' => 'CRCO - Reims', 'club_address' => 'Reims', 'club_zipcode' => '51100'],
            ['club_name' => 'Lutèce CO Paris', 'club_address' => 'Paris', 'club_zipcode' => '75000'],
            ['club_name' => 'OE42 - Saint-Étienne', 'club_address' => 'Saint-Étienne', 'club_zipcode' => '42000'],
            ['club_name' => 'NOSE - Nancy', 'club_address' => 'Nancy', 'club_zipcode' => '54000'],
            ['club_name' => 'Talant Sport Orientation', 'club_address' => 'Talant', 'club_zipcode' => '21240'],
            ['club_name' => 'ASUL CO - Lyon', 'club_address' => 'Lyon', 'club_zipcode' => '69000'],
            ['club_name' => 'TOAC Orientation', 'club_address' => 'Toulouse', 'club_zipcode' => '31000'],
            ['club_name' => 'Raidlinks 06', 'club_address' => 'Nice', 'club_zipcode' => '06000'],
            ['club_name' => 'Azimut 91', 'club_address' => 'Essonne', 'club_zipcode' => '91000'],
            ['club_name' => 'COCS Lille', 'club_address' => 'Lille', 'club_zipcode' => '59000'],
            ['club_name' => 'COBuhl', 'club_address' => 'Buhl', 'club_zipcode' => '68530'],
            ['club_name' => 'ABOrienteering', 'club_address' => 'Besançon', 'club_zipcode' => '25000'],
        ];

        foreach ($clubs as $clubData) {
            Club::query()->firstOrCreate(
                ['club_name' => $clubData['club_name']],
                array_merge($clubData, [
                    'user_id' => $systemUser->user_id,
                ])
            );
        }
    }
}
