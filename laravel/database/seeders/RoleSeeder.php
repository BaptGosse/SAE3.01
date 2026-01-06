<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['role_id' => 1, 'role_name' => 'Administrateur'],
            ['role_id' => 2, 'role_name' => 'Responsable Club'],
            ['role_id' => 3, 'role_name' => 'Responsable Raid'],
            ['role_id' => 4, 'role_name' => 'Responsable Course'],
            ['role_id' => 5, 'role_name' => 'Coureur'],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
