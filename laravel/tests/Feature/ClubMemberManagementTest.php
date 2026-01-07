<?php

namespace Tests\Feature;

use App\Models\Club;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClubMemberManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite(); // Disable Vite for tests

        // Seed roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);
    }

    /** @test */
    public function guests_cannot_access_club_member_management_page(): void
    {
        $response = $this->get(route('club.members.index'));
        $response->assertRedirect('/auth/login');
    }

    /** @test */
    public function regular_users_cannot_access_club_member_management_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('club.members.index'));

        $response->assertForbidden();
    }

    /** @test */
    public function club_manager_can_access_their_club_member_management_page_and_see_pending_members(): void
    {
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2); // Attach Club Manager role (ID 2)
        $club = Club::factory()->create(['user_id' => $clubManager->user_id]);

        $pendingMemberUser = User::factory()->create();
        Member::factory()->create([
            'club_id' => $club->club_id,
            'user_id' => $pendingMemberUser->user_id,
            'validated_status' => 0,
        ]);

        $this->actingAs($clubManager);

        $response = $this->get(route('club.members.index'));

        $response->assertOk();
        $response->assertSee('Gestion des membres pour');
        $response->assertSee($pendingMemberUser->user_firstname);
        $response->assertSee($pendingMemberUser->user_name);
    }

    /** @test */
    public function club_manager_cannot_see_pending_members_from_other_clubs(): void
    {
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2);
        $club = Club::factory()->create(['user_id' => $clubManager->user_id]);

        $otherClub = Club::factory()->create();
        $otherClubPendingMemberUser = User::factory()->create();
        Member::factory()->create([
            'club_id' => $otherClub->club_id,
            'user_id' => $otherClubPendingMemberUser->user_id,
            'validated_status' => 0,
        ]);

        $this->actingAs($clubManager);

        $response = $this->get(route('club.members.index'));

        $response->assertOk();
        $response->assertDontSee($otherClubPendingMemberUser->user_firstname);
        $response->assertDontSee($otherClubPendingMemberUser->user_name);
    }

    /** @test */
    public function club_manager_can_approve_a_pending_member_of_their_club(): void
    {
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2);
        $club = Club::factory()->create(['user_id' => $clubManager->user_id]);

        $pendingMemberUser = User::factory()->create();
        Member::factory()->create([
            'club_id' => $club->club_id,
            'user_id' => $pendingMemberUser->user_id,
            'validated_status' => 0,
        ]);

        $this->actingAs($clubManager);

        $response = $this->patch(route('club.members.approve', $pendingMemberUser->user_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Membre approuvé avec succès.');
        $this->assertDatabaseHas('vik_member', [
            'club_id' => $club->club_id,
            'user_id' => $pendingMemberUser->user_id,
            'validated_status' => 1,
        ]);
    }

    /** @test */
    public function club_manager_cannot_approve_a_member_from_another_club(): void
    {
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2);
        $club = Club::factory()->create(['user_id' => $clubManager->user_id]);

        $otherClub = Club::factory()->create();
        $otherClubPendingMemberUser = User::factory()->create();
        Member::factory()->create([
            'club_id' => $otherClub->club_id,
            'user_id' => $otherClubPendingMemberUser->user_id,
            'validated_status' => 0,
        ]);

        $this->actingAs($clubManager);

        $response = $this->patch(route('club.members.approve', $otherClubPendingMemberUser->user_id));

        $response->assertNotFound();
        $this->assertDatabaseHas('vik_member', [
            'club_id' => $otherClub->club_id,
            'user_id' => $otherClubPendingMemberUser->user_id,
            'validated_status' => 0, // Should not have changed
        ]);
    }

    /** @test */
    public function club_manager_can_reject_a_pending_member_of_their_club(): void
    {
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2);
        $club = Club::factory()->create(['user_id' => $clubManager->user_id]);

        $pendingMemberUser = User::factory()->create();
        Member::factory()->create([
            'club_id' => $club->club_id,
            'user_id' => $pendingMemberUser->user_id,
            'validated_status' => 0,
        ]);

        $this->actingAs($clubManager);

        $response = $this->delete(route('club.members.reject', $pendingMemberUser->user_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Membre rejeté et supprimé avec succès.');
        $this->assertDatabaseMissing('vik_member', [
            'club_id' => $club->club_id,
            'user_id' => $pendingMemberUser->user_id,
        ]);
    }

    /** @test */
    public function club_manager_cannot_reject_a_member_from_another_club(): void
    {
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2);
        $club = Club::factory()->create(['user_id' => $clubManager->user_id]);

        $otherClub = Club::factory()->create();
        $otherClubPendingMemberUser = User::factory()->create();
        Member::factory()->create([
            'club_id' => $otherClub->club_id,
            'user_id' => $otherClubPendingMemberUser->user_id,
            'validated_status' => 0,
        ]);

        $this->actingAs($clubManager);

        $response = $this->delete(route('club.members.reject', $otherClubPendingMemberUser->user_id));

        $response->assertNotFound();
        $this->assertDatabaseHas('vik_member', [
            'club_id' => $otherClub->club_id,
            'user_id' => $otherClubPendingMemberUser->user_id,
            'validated_status' => 0, // Should still exist
        ]);
    }
}
