<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Database Seeder
 *
 * Master seeder that orchestrates all other seeders for the VIK application.
 * Seeds must run in this specific order due to foreign key dependencies.
 *
 * Seeding Order:
 * 1. RoleSeeder - User permission roles
 * 2. RaceTypeSeeder - Race type classifications
 * 3. UserSeeder - Users with role assignments
 * 4. ClubSeeder - Sporting clubs
 * 5. MemberSeeder - Club memberships
 * 6. RaidSeeder - Raid events
 * 7. RaceSeeder - Individual races (with test scenarios)
 * 8. PriceCategorieSeeder - Age-based pricing
 * 9. TeamSeeder - Race teams (with test scenarios)
 * 10. ParticipatesInSeeder - Team memberships (with test scenarios)
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with test data.
     *
     * Calls all seeders in dependency order to populate the database
     * with a complete test dataset including users, clubs, raids, races, and teams.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,           // Foundation: User roles
            RaceTypeSeeder::class,       // Foundation: Race categories
            UserSeeder::class,           // Core: Users with role assignments
            ClubSeeder::class,           // Organizations
            MemberSeeder::class,         // Club memberships
            RaidSeeder::class,           // Events
            RaceSeeder::class,           // Individual competitions
            PriceCategorieSeeder::class, // Pricing tiers
            TeamSeeder::class,           // Race participants
            ParticipatesInSeeder::class, // Team memberships
        ]);
    }
}
