<?php

namespace Tests\Feature;

use App\Models\Race;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TeamManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test que le capitaine peut ajouter un membre à son équipe.
     */
    public function test_captain_can_add_member_to_team(): void
    {
        Mail::fake();

        // Créer un utilisateur capitaine
        $captain = User::factory()->create();

        // Créer une course
        $race = Race::factory()->create([
            'race_max_participant_team' => 10,
        ]);

        // Créer une équipe
        $team = Team::factory()->create([
            'user_id' => $captain->user_id,
            'race_id' => $race->race_id,
        ]);

        // Ajouter le capitaine dans l'équipe
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $captain->user_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Créer un utilisateur à ajouter
        $newMember = User::factory()->create();

        // Le capitaine ajoute le membre
        $response = $this->actingAs($captain)->post(route('teams.add-member', $team->team_id), [
            'user_id' => $newMember->user_id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Vérifier que le membre a été ajouté
        $this->assertDatabaseHas('vik_participates_in', [
            'team_id' => $team->team_id,
            'user_id' => $newMember->user_id,
        ]);
    }

    /**
     * Test que seul le capitaine peut ajouter un membre.
     */
    public function test_only_captain_can_add_member(): void
    {
        Mail::fake();

        // Créer deux utilisateurs
        $captain = User::factory()->create();
        $otherUser = User::factory()->create();

        // Créer une course et une équipe
        $race = Race::factory()->create();
        $team = Team::factory()->create([
            'user_id' => $captain->user_id,
            'race_id' => $race->race_id,
        ]);

        // Créer un utilisateur à ajouter
        $newMember = User::factory()->create();

        // Un autre utilisateur essaie d'ajouter le membre
        $response = $this->actingAs($otherUser)->post(route('teams.add-member', $team->team_id), [
            'user_id' => $newMember->user_id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Seul le capitaine peut ajouter des membres à l\'équipe.');

        // Vérifier que le membre n'a pas été ajouté
        $this->assertDatabaseMissing('vik_participates_in', [
            'team_id' => $team->team_id,
            'user_id' => $newMember->user_id,
        ]);
    }

    /**
     * Test qu'on ne peut pas ajouter un membre déjà présent.
     */
    public function test_cannot_add_existing_member(): void
    {
        Mail::fake();

        // Créer un utilisateur capitaine
        $captain = User::factory()->create();

        // Créer une course et une équipe
        $race = Race::factory()->create();
        $team = Team::factory()->create([
            'user_id' => $captain->user_id,
            'race_id' => $race->race_id,
        ]);

        // Créer un utilisateur et l'ajouter à l'équipe
        $member = User::factory()->create();
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $member->user_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Essayer d'ajouter le membre à nouveau
        $response = $this->actingAs($captain)->post(route('teams.add-member', $team->team_id), [
            'user_id' => $member->user_id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('est déjà membre de cette équipe', session('error'));
    }

    /**
     * Test que la limite de participants est respectée.
     */
    public function test_respects_max_participants_limit(): void
    {
        Mail::fake();

        // Créer un utilisateur capitaine
        $captain = User::factory()->create();

        // Créer une course avec limite de 2 participants
        $race = Race::factory()->create([
            'race_max_participant_team' => 2,
        ]);

        // Créer une équipe
        $team = Team::factory()->create([
            'user_id' => $captain->user_id,
            'race_id' => $race->race_id,
        ]);

        // Ajouter 2 membres (limite atteinte)
        $member1 = User::factory()->create();
        $member2 = User::factory()->create();

        DB::table('vik_participates_in')->insert([
            ['team_id' => $team->team_id, 'user_id' => $member1->user_id, 'created_at' => now(), 'updated_at' => now()],
            ['team_id' => $team->team_id, 'user_id' => $member2->user_id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Essayer d'ajouter un troisième membre
        $member3 = User::factory()->create();
        $response = $this->actingAs($captain)->post(route('teams.add-member', $team->team_id), [
            'user_id' => $member3->user_id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('nombre maximal de participants', session('error'));

        // Vérifier que le membre n'a pas été ajouté
        $this->assertDatabaseMissing('vik_participates_in', [
            'team_id' => $team->team_id,
            'user_id' => $member3->user_id,
        ]);
    }

    /**
     * Test que le capitaine peut ajouter un membre avec un PPS.
     */
    public function test_captain_can_add_member_with_pps(): void
    {
        Mail::fake();

        // Créer un utilisateur capitaine
        $captain = User::factory()->create();

        // Créer une course et une équipe
        $race = Race::factory()->create();
        $team = Team::factory()->create([
            'user_id' => $captain->user_id,
            'race_id' => $race->race_id,
        ]);

        // Créer un utilisateur non licencié à ajouter
        $newMember = User::factory()->create([
            'user_medical_doc_path' => null,
        ]);

        // Le capitaine ajoute le membre avec un PPS
        $ppsNumber = 'PABC123EFG4';
        $response = $this->actingAs($captain)->post(route('teams.add-member', $team->team_id), [
            'user_id' => $newMember->user_id,
            'pps' => $ppsNumber,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Vérifier que le PPS a été mis à jour
        $this->assertDatabaseHas('vik_user', [
            'user_id' => $newMember->user_id,
            'user_medical_doc_path' => $ppsNumber,
        ]);
    }
}
