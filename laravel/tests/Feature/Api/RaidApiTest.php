<?php

namespace Tests\Feature\Api;

use App\Models\Club;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RaidApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_can_list_raids(): void
    {
        Raid::factory()->count(15)->create();

        $response = $this->getJson('/api/v1/raids');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'raid_id',
                        'user_id',
                        'club_id',
                        'raid_name',
                        'raid_start_insc',
                        'raid_end_insc',
                        'raid_start',
                        'raid_end',
                        'raid_address',
                    ],
                ],
            ]);
    }

    public function test_can_show_single_raid(): void
    {
        $raid = Raid::factory()->create();

        $response = $this->getJson("/api/v1/raids/{$raid->raid_id}");

        $response->assertStatus(200)
            ->assertJson([
                'raid_id' => $raid->raid_id,
                'raid_name' => $raid->raid_name,
            ]);
    }

    public function test_show_returns404_for_nonexistent_raid(): void
    {
        $response = $this->getJson('/api/v1/raids/99999');

        $response->assertStatus(404);
    }

    public function test_can_create_raid_when_authenticated(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1); // Make user admin
        $club = Club::factory()->create(['user_id' => $user->user_id]);

        $raidData = [
            'raid_name' => 'Test Raid',
            'raid_start_insc' => now()->toDateTimeString(),
            'raid_end_insc' => now()->addDays(27)->toDateTimeString(),
            'raid_start' => now()->addDays(30)->toDateTimeString(),
            'raid_end' => now()->addDays(32)->toDateTimeString(),
            'raid_address' => '123 Test Street',
            'raid_contact_info' => 'test@example.com',
        ];

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/raids', $raidData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'raid' => [
                    'raid_id',
                    'raid_name',
                    'raid_start',
                    'raid_end',
                ],
            ]);

        $this->assertDatabaseHas('vik_raid', [
            'raid_name' => 'Test Raid',
            'raid_address' => '123 Test Street',
        ]);
    }

    public function test_cannot_create_raid_when_unauthenticated(): void
    {
        $user = User::factory()->create();
        $club = Club::factory()->create();

        $raidData = [
            'user_id' => $user->user_id,
            'club_id' => $club->club_id,
            'raid_name' => 'Test Raid',
            'raid_start_insc' => now()->toDateTimeString(),
            'raid_end_insc' => now()->addDays(60)->toDateTimeString(),
            'raid_start' => now()->addDays(30)->toDateTimeString(),
            'raid_end' => now()->addDays(32)->toDateTimeString(),
            'raid_address' => '123 Test Street',
        ];

        $response = $this->postJson('/api/v1/raids', $raidData);

        $response->assertStatus(401);
    }

    public function test_create_raid_validates_required_fields(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1); // Make user admin
        $club = Club::factory()->create(['user_id' => $user->user_id]);

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/raids', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['raid_name', 'raid_start', 'raid_end', 'raid_contact_info']);
    }

    public function test_can_update_raid_when_authenticated(): void
    {
        $user = User::factory()->create();
        $club = Club::factory()->create(['user_id' => $user->user_id]);
        $raid = Raid::factory()->create(['user_id' => $user->user_id, 'club_id' => $club->club_id]);

        $updateData = [
            'raid_name' => 'Updated Raid Name',
            'raid_address' => 'Updated Address',
        ];

        $response = $this->actingAs($user, 'web')
            ->putJson("/api/v1/raids/{$raid->raid_id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Raid updated successfully',
                'raid' => [
                    'raid_name' => 'Updated Raid Name',
                ],
            ]);

        $this->assertDatabaseHas('vik_raid', [
            'raid_id' => $raid->raid_id,
            'raid_name' => 'Updated Raid Name',
            'raid_address' => 'Updated Address',
        ]);
    }

    public function test_cannot_update_raid_when_unauthenticated(): void
    {
        $raid = Raid::factory()->create();

        $response = $this->putJson("/api/v1/raids/{$raid->raid_id}", [
            'raid_name' => 'Updated Name',
        ]);

        $response->assertStatus(401);
    }

    public function test_can_delete_raid_when_authenticated(): void
    {
        $user = User::factory()->create();
        $club = Club::factory()->create(['user_id' => $user->user_id]);
        $raid = Raid::factory()->create(['user_id' => $user->user_id, 'club_id' => $club->club_id]);

        $response = $this->actingAs($user, 'web')
            ->deleteJson("/api/v1/raids/{$raid->raid_id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Raid deleted successfully',
            ]);

        $this->assertDatabaseMissing('vik_raid', [
            'raid_id' => $raid->raid_id,
        ]);
    }

    public function test_cannot_delete_raid_when_unauthenticated(): void
    {
        $raid = Raid::factory()->create();

        $response = $this->deleteJson("/api/v1/raids/{$raid->raid_id}");

        $response->assertStatus(401);
    }

    public function test_delete_returns404_for_nonexistent_raid(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
            ->deleteJson('/api/v1/raids/99999');

        $response->assertStatus(404);
    }
}
