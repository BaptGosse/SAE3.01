<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Role Seeder
 *
 * Seeds the predefined user roles for the VIK application's permission system.
 * Roles define what actions users can perform (e.g., manage clubs, organize races).
 *
 * Roles Hierarchy (French names):
 * 1. Administrateur - Full system access
 * 2. Responsable Club - Club management
 * 3. Responsable Raid - Raid event organization
 * 4. Responsable Course - Individual race management
 * 5. Coureur - Basic participant/runner
 */
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates the five standard user roles used for authorization.
     */
    public function run(): void
    {
        $roles = [
            // System administrator with full access
            ['role_id' => 1, 'role_name' => 'Administrateur'],
            // Club manager who can manage club members and settings
            ['role_id' => 2, 'role_name' => 'Responsable Club'],
            // Raid organizer who can create and manage raid events
            ['role_id' => 3, 'role_name' => 'Responsable Raid'],
            // Race manager who can manage individual races within raids
            ['role_id' => 4, 'role_name' => 'Responsable Course'],
            // Basic participant/runner role
            ['role_id' => 5, 'role_name' => 'Coureur'],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
