<?php

namespace Tests\Feature\Api;

use App\Models\Race;
use App\Models\RaceType;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RaceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_races(): void
    {
        Race::factory()->count(12)->create();

        $response = $this->getJson('/api/v1/races');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'race_id',
                        'raid_id',
                        'race_name',
                        'race_start',
                        'race_end',
                        'race_difficulty',
                        'race_min_participant',
                        'race_max_participant',
                    ],
                ],
            ]);
    }

    public function test_can_show_single_race(): void
    {
        $race = Race::factory()->create();

        $response = $this->getJson("/api/v1/races/{$race->race_id}");

        $response->assertStatus(200)
            ->assertJson([
                'race_id' => $race->race_id,
                'race_name' => $race->race_name,
            ]);
    }

    public function test_show_returns404_for_nonexistent_race(): void
    {
        $response = $this->getJson('/api/v1/races/99999');

        $response->assertStatus(404);
    }

    public function test_can_create_race_when_authenticated(): void
    {
        $user = User::factory()->create();
        $raid = Raid::factory()->create(['user_id' => $user->user_id]); // User is raid organizer
        $raceType = RaceType::factory()->create();

        $raceData = [
            'raid_id' => $raid->raid_id,
            'race_id_vik_allocate' => $raceType->race_id,
            'user_id' => $user->user_id,
            'race_name' => 'Test Race',
            'race_start' => now()->addDays(30)->toDateTimeString(),
            'race_end' => now()->addDays(30)->addHours(4)->toDateTimeString(),
            'race_min_participant' => 1,
            'race_max_participant' => 100,
            'race_difficulty' => 'Moyen',
            'race_licprice' => 25.00,
            'race_address' => '456 Race Street',
            'race_puce' => true,
            'race_min_age' => 18,
            'race_limit_age' => 99,
            'race_major_age' => 18,
            'race_min_team' => 1,
        ];

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/races', $raceData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'race' => [
                    'race_id',
                    'race_name',
                    'race_difficulty',
                ],
            ]);

        $this->assertDatabaseHas('vik_race', [
            'race_name' => 'Test Race',
            'race_difficulty' => 'Moyen',
        ]);
    }

    public function test_cannot_create_race_when_unauthenticated(): void
    {
        $user = User::factory()->create();
        $raid = Raid::factory()->create();
        $raceType = RaceType::factory()->create();

        $raceData = [
            'raid_id' => $raid->raid_id,
            'race_id_vik_allocate' => $raceType->race_id,
            'user_id' => $user->user_id,
            'race_name' => 'Test Race',
            'race_start' => now()->addDays(30)->toDateTimeString(),
            'race_end' => now()->addDays(30)->addHours(4)->toDateTimeString(),
            'race_min_participant' => 1,
            'race_max_participant' => 100,
            'race_difficulty' => 'Moyen',
        ];

        $response = $this->postJson('/api/v1/races', $raceData);

        $response->assertStatus(401);
    }

    public function test_create_race_validates_required_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/races', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['race_name', 'race_start', 'race_end']);
    }

    public function test_can_update_race_when_authenticated(): void
    {
        $user = User::factory()->create();
        $raid = Raid::factory()->create(['user_id' => $user->user_id]); // User is raid organizer
        $race = Race::factory()->create(['raid_id' => $raid->raid_id]);

        $updateData = [
            'race_name' => 'Updated Race Name',
            'race_difficulty' => 'Difficile',
            'race_max_participant' => 150,
        ];

        $response = $this->actingAs($user, 'web')
            ->putJson("/api/v1/races/{$race->race_id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Race updated successfully',
                'race' => [
                    'race_name' => 'Updated Race Name',
                    'race_difficulty' => 'Difficile',
                ],
            ]);

        $this->assertDatabaseHas('vik_race', [
            'race_id' => $race->race_id,
            'race_name' => 'Updated Race Name',
            'race_difficulty' => 'Difficile',
            'race_max_participant' => 150,
        ]);
    }

    public function test_cannot_update_race_when_unauthenticated(): void
    {
        $race = Race::factory()->create();

        $response = $this->putJson("/api/v1/races/{$race->race_id}", [
            'race_name' => 'Updated Name',
        ]);

        $response->assertStatus(401);
    }

    public function test_can_delete_race_when_authenticated(): void
    {
        $user = User::factory()->create();
        $raid = Raid::factory()->create(['user_id' => $user->user_id]); // User is raid organizer
        $race = Race::factory()->create(['raid_id' => $raid->raid_id]);

        $response = $this->actingAs($user, 'web')
            ->deleteJson("/api/v1/races/{$race->race_id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('vik_race', [
            'race_id' => $race->race_id,
        ]);
    }

    public function test_cannot_delete_race_when_unauthenticated(): void
    {
        $race = Race::factory()->create();

        $response = $this->deleteJson("/api/v1/races/{$race->race_id}");

        $response->assertStatus(401);
    }

    public function test_delete_returns404_for_nonexistent_race(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
            ->deleteJson('/api/v1/races/99999');

        $response->assertStatus(404);
    }

    public function test_race_difficulty_validation(): void
    {
        $user = User::factory()->create();
        $raid = Raid::factory()->create();

        $raceData = [
            'raid_id' => $raid->raid_id,
            'race_name' => 'Test Race',
            'race_start' => now()->addDays(30)->toDateTimeString(),
            'race_end' => now()->addDays(30)->addHours(4)->toDateTimeString(),
            'race_difficulty' => 'Invalid',
            'race_min_participant' => 1,
            'race_max_participant' => 100,
        ];

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/races', $raceData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['race_difficulty']);
    }
}
