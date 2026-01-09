<?php

namespace Tests\Feature\Api;

use App\Models\Club;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClubApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_can_list_clubs(): void
    {
        Club::factory()->count(8)->create();

        $response = $this->getJson('/api/v1/clubs');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'club_id',
                        'user_id',
                        'club_name',
                        'club_address',
                        'club_postal_code',
                    ],
                ],
            ]);
    }

    public function test_can_show_single_club(): void
    {
        $club = Club::factory()->create();

        $response = $this->getJson("/api/v1/clubs/{$club->club_id}");

        $response->assertStatus(200)
            ->assertJson([
                'club_id' => $club->club_id,
                'club_name' => $club->club_name,
            ]);
    }

    public function test_show_returns404_for_nonexistent_club(): void
    {
        $response = $this->getJson('/api/v1/clubs/99999999');

        $response->assertStatus(404);
    }

    public function test_can_create_club_when_authenticated(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1); // Make user admin (role_id=1)

        $clubData = [
            'responsible_id' => $user->user_id,
            'license_number' => 123456,
            'club_name' => 'Test Club',
            'club_address' => '789 Club Avenue',
            'club_postal_code' => '12345',
        ];

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/clubs', $clubData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'club' => [
                    'club_id',
                    'club_name',
                    'club_address',
                ],
            ]);

        $this->assertDatabaseHas('vik_club', [
            'club_name' => 'Test Club',
            'club_postal_code' => '12345',
        ]);
    }

    public function test_cannot_create_club_when_unauthenticated(): void
    {
        $user = User::factory()->create();

        $clubData = [
            'user_id' => $user->user_id,
            'club_name' => 'Test Club',
            'club_address' => '789 Club Avenue',
            'club_postal_code' => '12345',
        ];

        $response = $this->postJson('/api/v1/clubs', $clubData);

        $response->assertStatus(401);
    }

    public function test_create_club_validates_required_fields(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1); // Make user admin (role_id=1)

        $response = $this->actingAs($user, 'web')
            ->postJson('/api/v1/clubs', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['club_name', 'responsible_id', 'license_number']);
    }

    public function test_can_update_club_when_authenticated(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1);
        $club = Club::factory()->create(['user_id' => $user->user_id]);

        $updateData = [
            'club_name' => 'Updated Club Name',
            'club_address' => 'New Address',
            'club_postal_code' => '54321',
        ];

        $response = $this->actingAs($user, 'web')
            ->putJson("/api/v1/clubs/{$club->club_id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Club updated successfully',
                'club' => [
                    'club_name' => 'Updated Club Name',
                    'club_postal_code' => '54321',
                ],
            ]);

        $this->assertDatabaseHas('vik_club', [
            'club_id' => $club->club_id,
            'club_name' => 'Updated Club Name',
            'club_address' => 'New Address',
        ]);
    }

    public function test_cannot_update_club_when_unauthenticated(): void
    {
        $club = Club::factory()->create();

        $response = $this->putJson("/api/v1/clubs/{$club->club_id}", [
            'club_name' => 'Updated Name',
        ]);

        $response->assertStatus(401);
    }

    public function test_can_delete_club_when_authenticated(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1);
        $club = Club::factory()->create(['user_id' => $user->user_id]);

        $response = $this->actingAs($user, 'web')
            ->deleteJson("/api/v1/clubs/{$club->club_id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Club deleted successfully',
            ]);

        $this->assertDatabaseMissing('vik_club', [
            'club_id' => $club->club_id,
        ]);
    }

    public function test_cannot_delete_club_when_unauthenticated(): void
    {
        $club = Club::factory()->create();

        $response = $this->deleteJson("/api/v1/clubs/{$club->club_id}");

        $response->assertStatus(401);
    }

    public function test_delete_returns404_for_nonexistent_club(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1);

        $response = $this->actingAs($user, 'web')
            ->deleteJson('/api/v1/clubs/99999999');

        $response->assertStatus(404);
    }

    public function test_can_get_club_members(): void
    {
        $club = Club::factory()->create();
        $members = User::factory()->count(3)->create();

        foreach ($members as $member) {
            $club->members()->attach($member->user_id);
        }

        $response = $this->getJson("/api/v1/clubs/{$club->club_id}/members");

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => [
                    'user_id',
                    'user_firstname',
                    'user_name',
                    'user_email',
                ],
            ]);
    }

    public function test_can_add_member_to_club_when_authenticated(): void
    {
        $clubOwner = User::factory()->create();
        $clubOwner->roles()->attach(1);
        $club = Club::factory()->create(['user_id' => $clubOwner->user_id]);
        $newMember = User::factory()->create();

        $response = $this->actingAs($clubOwner, 'web')
            ->postJson("/api/v1/clubs/{$club->club_id}/members", [
                'user_id' => $newMember->user_id,
                'license_number' => '123456',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('vik_member', [
            'club_id' => $club->club_id,
            'user_id' => $newMember->user_id,
        ]);
    }

    public function test_cannot_add_member_to_club_when_unauthenticated(): void
    {
        $club = Club::factory()->create();
        $newMember = User::factory()->create();

        $response = $this->postJson("/api/v1/clubs/{$club->club_id}/members", [
            'user_id' => $newMember->user_id,
        ]);

        $response->assertStatus(401);
    }

    public function test_add_member_validates_user_id(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(1);
        $club = Club::factory()->create(['user_id' => $user->user_id]);

        $response = $this->actingAs($user, 'web')
            ->postJson("/api/v1/clubs/{$club->club_id}/members", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['user_id']);
    }

    public function test_can_remove_member_from_club_when_authenticated(): void
    {
        $clubOwner = User::factory()->create();
        $clubOwner->roles()->attach(1);
        $club = Club::factory()->create(['user_id' => $clubOwner->user_id]);
        $member = User::factory()->create();

        $club->members()->attach($member->user_id);

        $response = $this->actingAs($clubOwner, 'web')
            ->deleteJson("/api/v1/clubs/{$club->club_id}/members/{$member->user_id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('vik_member', [
            'club_id' => $club->club_id,
            'user_id' => $member->user_id,
        ]);
    }

    public function test_cannot_remove_member_from_club_when_unauthenticated(): void
    {
        $club = Club::factory()->create();
        $member = User::factory()->create();

        $club->members()->attach($member->user_id);

        $response = $this->deleteJson("/api/v1/clubs/{$club->club_id}/members/{$member->user_id}");

        $response->assertStatus(401);
    }
}
