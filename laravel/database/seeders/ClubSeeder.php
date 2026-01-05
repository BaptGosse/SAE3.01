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
            ['email' => 'system@orientation.fr'],
            [
                'firstname' => 'Système',
                'lastname' => 'Administrateur',
                'password' => Hash::make('password'),
                'birth_date' => '1990-01-01',
                'phone' => '0000000000',
                'address' => 'Adresse système',
            ]
        );

        $clubs = [
            ['name' => 'Balise 77', 'address' => 'Seine-et-Marne', 'postal_code' => '77000'],
            ['name' => 'CO Amiens', 'address' => 'Amiens', 'postal_code' => '80000'],
            ['name' => 'COCS - Compiègne', 'address' => 'Compiègne', 'postal_code' => '60200'],
            ['name' => 'CRCO - Reims', 'address' => 'Reims', 'postal_code' => '51100'],
            ['name' => 'Lutèce CO Paris', 'address' => 'Paris', 'postal_code' => '75000'],
            ['name' => 'OE42 - Saint-Étienne', 'address' => 'Saint-Étienne', 'postal_code' => '42000'],
            ['name' => 'NOSE - Nancy', 'address' => 'Nancy', 'postal_code' => '54000'],
            ['name' => 'Talant Sport Orientation', 'address' => 'Talant', 'postal_code' => '21240'],
            ['name' => 'ASUL CO - Lyon', 'address' => 'Lyon', 'postal_code' => '69000'],
            ['name' => 'TOAC Orientation', 'address' => 'Toulouse', 'postal_code' => '31000'],
            ['name' => 'Raidlinks 06', 'address' => 'Nice', 'postal_code' => '06000'],
            ['name' => 'Azimut 91', 'address' => 'Essonne', 'postal_code' => '91000'],
            ['name' => 'COCS Lille', 'address' => 'Lille', 'postal_code' => '59000'],
            ['name' => 'COBuhl', 'address' => 'Buhl', 'postal_code' => '68530'],
            ['name' => 'ABOrienteering', 'address' => 'Besançon', 'postal_code' => '25000'],
        ];

        foreach ($clubs as $clubData) {
            Club::query()->firstOrCreate(
                ['name' => $clubData['name']],
                [
                    'user_id' => $systemUser->id,
                    'address' => $clubData['address'],
                    'postal_code' => $clubData['postal_code'],
                ]
            );
        }
    }
}
