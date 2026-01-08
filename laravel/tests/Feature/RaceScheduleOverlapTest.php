<?php

namespace Tests\Feature;

use App\Models\Race;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RaceScheduleOverlapTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed roles for tests
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RoleSeeder']);
    }

    /**
     * Test that User model can retrieve all registered races.
     */
    public function test_user_can_get_registered_races(): void
    {
        $user = User::factory()->create();

        // Create two races
        $race1 = Race::factory()->create([
            'race_start' => now()->addDays(10),
            'race_end' => now()->addDays(10)->addHours(4),
        ]);

        $race2 = Race::factory()->create([
            'race_start' => now()->addDays(20),
            'race_end' => now()->addDays(20)->addHours(3),
        ]);

        // Register user to race1
        $team1 = Team::factory()->create([
            'race_id' => $race1->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team1->team_id,
            'user_id' => $user->user_id,
        ]);

        // Register user to race2
        $team2 = Team::factory()->create([
            'race_id' => $race2->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team2->team_id,
            'user_id' => $user->user_id,
        ]);

        $registeredRaces = $user->registeredRaces();

        $this->assertCount(2, $registeredRaces);
        $this->assertTrue($registeredRaces->contains('race_id', $race1->race_id));
        $this->assertTrue($registeredRaces->contains('race_id', $race2->race_id));
    }

    /**
     * Test that no conflict is detected when user has no registered races.
     */
    public function test_no_conflict_when_user_has_no_races(): void
    {
        $user = User::factory()->create();

        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10),
            'race_end' => now()->addDays(10)->addHours(4),
        ]);

        $result = $user->hasScheduleConflict($newRace);

        $this->assertFalse($result['hasConflict']);
        $this->assertCount(0, $result['conflictingRaces']);
    }

    /**
     * Test that no conflict is detected when races don't overlap.
     */
    public function test_no_conflict_when_races_dont_overlap(): void
    {
        $user = User::factory()->create();

        // Existing race: Day 10, 8:00 - 12:00
        $existingRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(12, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 14:00 - 18:00 (no overlap)
        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(14, 0),
            'race_end' => now()->addDays(10)->setTime(18, 0),
        ]);

        $result = $user->hasScheduleConflict($newRace);

        $this->assertFalse($result['hasConflict']);
        $this->assertCount(0, $result['conflictingRaces']);
    }

    /**
     * Test that conflict is detected when races overlap.
     */
    public function test_conflict_detected_when_races_overlap(): void
    {
        $user = User::factory()->create();

        // Existing race: Day 10, 8:00 - 14:00
        $existingRace = Race::factory()->create([
            'race_name' => 'Morning Race',
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(14, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 12:00 - 16:00 (overlaps with existing)
        $newRace = Race::factory()->create([
            'race_name' => 'Afternoon Race',
            'race_start' => now()->addDays(10)->setTime(12, 0),
            'race_end' => now()->addDays(10)->setTime(16, 0),
        ]);

        $result = $user->hasScheduleConflict($newRace);

        $this->assertTrue($result['hasConflict']);
        $this->assertCount(1, $result['conflictingRaces']);
        $this->assertEquals('Morning Race', $result['conflictingRaces']->first()->race_name);
    }

    /**
     * Test that conflict is detected when new race completely contains existing race.
     */
    public function test_conflict_when_new_race_contains_existing_race(): void
    {
        $user = User::factory()->create();

        // Existing race: Day 10, 10:00 - 12:00
        $existingRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(10, 0),
            'race_end' => now()->addDays(10)->setTime(12, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 8:00 - 14:00 (completely contains existing)
        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(14, 0),
        ]);

        $result = $user->hasScheduleConflict($newRace);

        $this->assertTrue($result['hasConflict']);
        $this->assertCount(1, $result['conflictingRaces']);
    }

    /**
     * Test that no conflict when races touch at boundaries (end = start).
     */
    public function test_no_conflict_when_races_touch_at_boundaries(): void
    {
        $user = User::factory()->create();

        // Existing race: Day 10, 8:00 - 12:00
        $existingRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(12, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 12:00 - 16:00 (touches but doesn't overlap)
        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(12, 0),
            'race_end' => now()->addDays(10)->setTime(16, 0),
        ]);

        $result = $user->hasScheduleConflict($newRace);

        $this->assertFalse($result['hasConflict']);
    }

    /**
     * Test individual registration is blocked when schedule conflicts.
     */
    public function test_individual_registration_blocked_with_conflict(): void
    {
        $user = User::factory()->create();

        // Existing race: Day 10, 8:00 - 14:00
        $existingRace = Race::factory()->create([
            'race_name' => 'Existing Race',
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(14, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 12:00 - 16:00 (overlaps)
        $newRace = Race::factory()->create([
            'race_name' => 'New Race',
            'race_start' => now()->addDays(10)->setTime(12, 0),
            'race_end' => now()->addDays(10)->setTime(16, 0),
        ]);

        $response = $this->actingAs($user)
            ->post(route('race.register', $newRace->race_id), [
                'numero_pps' => 'PABC123DEF4',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('chevauche les horaires', session('error'));
    }

    /**
     * Test individual registration succeeds when no conflict.
     */
    public function test_individual_registration_succeeds_without_conflict(): void
    {
        $user = User::factory()->create();

        // Existing race: Day 10, 8:00 - 12:00
        $existingRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(12, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 14:00 - 18:00 (no overlap)
        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(14, 0),
            'race_end' => now()->addDays(10)->setTime(18, 0),
        ]);

        $response = $this->actingAs($user)
            ->post(route('race.register', $newRace->race_id), [
                'numero_pps' => 'PABC123DEF4',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /**
     * Test team registration checks all members for conflicts.
     */
    public function test_team_registration_checks_all_members_for_conflicts(): void
    {
        // Create club manager with "Responsable Club" role
        $clubManager = User::factory()->create();
        $clubManager->roles()->attach(2);

        // Create two members
        $member1 = User::factory()->create();
        $member2 = User::factory()->create();

        // Member1 has an existing race
        $existingRace = Race::factory()->create([
            'race_name' => 'Conflicting Race',
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(14, 0),
        ]);

        $team1 = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $member1->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team1->team_id,
            'user_id' => $member1->user_id,
        ]);

        // New race: Day 10, 12:00 - 16:00 (overlaps with member1's race)
        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(12, 0),
            'race_end' => now()->addDays(10)->setTime(16, 0),
        ]);

        // Create team for new race
        $newTeam = Team::factory()->create([
            'race_id' => $newRace->race_id,
            'user_id' => $clubManager->user_id,
        ]);

        $response = $this->actingAs($clubManager)
            ->post(route('race.register.team', $newRace->race_id), [
                'team_id' => $newTeam->team_id,
                'members' => [$member1->user_id, $member2->user_id],
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('conflits d\'horaires', session('error'));
        $this->assertStringContainsString($member1->user_firstname, session('error'));
    }

    /**
     * Test that multiple conflicting races are all listed in error message.
     */
    public function test_multiple_conflicts_listed_in_error_message(): void
    {
        $user = User::factory()->create();

        // Two existing races with overlap
        $race1 = Race::factory()->create([
            'race_name' => 'Race 1',
            'race_start' => now()->addDays(10)->setTime(8, 0),
            'race_end' => now()->addDays(10)->setTime(12, 0),
        ]);

        $race2 = Race::factory()->create([
            'race_name' => 'Race 2',
            'race_start' => now()->addDays(10)->setTime(14, 0),
            'race_end' => now()->addDays(10)->setTime(18, 0),
        ]);

        // Register user to both races
        $team1 = Team::factory()->create([
            'race_id' => $race1->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team1->team_id,
            'user_id' => $user->user_id,
        ]);

        $team2 = Team::factory()->create([
            'race_id' => $race2->race_id,
            'user_id' => $user->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team2->team_id,
            'user_id' => $user->user_id,
        ]);

        // New race: Day 10, 10:00 - 16:00 (overlaps both)
        $newRace = Race::factory()->create([
            'race_start' => now()->addDays(10)->setTime(10, 0),
            'race_end' => now()->addDays(10)->setTime(16, 0),
        ]);

        $result = $user->hasScheduleConflict($newRace);

        $this->assertTrue($result['hasConflict']);
        $this->assertCount(2, $result['conflictingRaces']);
    }

    /**
     * Test team creation is allowed when captain has conflict but doesn't add himself.
     */
    public function test_team_creation_allowed_when_captain_has_conflict_but_not_participating(): void
    {
        $captain = User::factory()->create();

        // Captain has existing race: 21:00 - 22:00
        $existingRace = Race::factory()->create([
            'race_name' => 'Evening Race',
            'race_start' => now()->addDays(10)->setTime(21, 0),
            'race_end' => now()->addDays(10)->setTime(22, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $captain->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $captain->user_id,
        ]);

        // New race: 21:30 - 22:30 (overlaps)
        $newRace = Race::factory()->create([
            'race_name' => 'Late Evening Race',
            'race_start' => now()->addDays(10)->setTime(21, 30),
            'race_end' => now()->addDays(10)->setTime(22, 30),
        ]);

        // Captain creates team but doesn't add himself as participant
        $response = $this->actingAs($captain)
            ->post(route('teams.store'), [
                'race_id' => $newRace->race_id,
                'team_name' => 'Test Team',
                'participants' => [], // Captain not participating
            ]);

        // Should succeed because captain is not participating
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /**
     * Test team creation is blocked when captain adds himself and has conflict.
     */
    public function test_team_creation_blocked_when_captain_adds_himself_with_conflict(): void
    {
        $captain = User::factory()->create();

        // Captain has existing race: 21:00 - 22:00
        $existingRace = Race::factory()->create([
            'race_name' => 'Evening Race',
            'race_start' => now()->addDays(10)->setTime(21, 0),
            'race_end' => now()->addDays(10)->setTime(22, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $captain->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $captain->user_id,
        ]);

        // New race: 21:30 - 22:30 (overlaps)
        $newRace = Race::factory()->create([
            'race_name' => 'Late Evening Race',
            'race_start' => now()->addDays(10)->setTime(21, 30),
            'race_end' => now()->addDays(10)->setTime(22, 30),
        ]);

        // Captain tries to add himself as participant
        $response = $this->actingAs($captain)
            ->post(route('teams.store'), [
                'race_id' => $newRace->race_id,
                'team_name' => 'Test Team',
                'participants' => [$captain->user_id], // Captain adds himself
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('conflits d\'horaires', session('error'));
        $this->assertStringContainsString($captain->user_firstname, session('error'));
    }

    /**
     * Test team creation is blocked when any participant has conflict.
     */
    public function test_team_creation_blocked_when_participant_has_conflict(): void
    {
        $captain = User::factory()->create();
        $member = User::factory()->create();

        // Member has existing race: 21:00 - 22:00
        $existingRace = Race::factory()->create([
            'race_name' => 'Member Race',
            'race_start' => now()->addDays(10)->setTime(21, 0),
            'race_end' => now()->addDays(10)->setTime(22, 0),
        ]);

        $team = Team::factory()->create([
            'race_id' => $existingRace->race_id,
            'user_id' => $member->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $member->user_id,
        ]);

        // New race: 21:30 - 22:30 (overlaps)
        $newRace = Race::factory()->create([
            'race_name' => 'Overlapping Race',
            'race_start' => now()->addDays(10)->setTime(21, 30),
            'race_end' => now()->addDays(10)->setTime(22, 30),
        ]);

        $response = $this->actingAs($captain)
            ->post(route('teams.store'), [
                'race_id' => $newRace->race_id,
                'team_name' => 'Test Team',
                'participants' => [$member->user_id],
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('conflits d\'horaires', session('error'));
        $this->assertStringContainsString($member->user_firstname, session('error'));
    }

    /**
     * Test adding member to existing team is blocked when conflict.
     */
    public function test_adding_member_to_team_blocked_with_conflict(): void
    {
        $captain = User::factory()->create();
        $member = User::factory()->create();

        // Race: 21:00 - 22:00
        $race = Race::factory()->create([
            'race_name' => 'Main Race',
            'race_start' => now()->addDays(10)->setTime(21, 0),
            'race_end' => now()->addDays(10)->setTime(22, 0),
        ]);

        // Captain creates team for this race
        $team = Team::factory()->create([
            'race_id' => $race->race_id,
            'user_id' => $captain->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $team->team_id,
            'user_id' => $captain->user_id,
        ]);

        // Member has conflicting race: 21:30 - 22:30
        $conflictingRace = Race::factory()->create([
            'race_name' => 'Conflicting Race',
            'race_start' => now()->addDays(10)->setTime(21, 30),
            'race_end' => now()->addDays(10)->setTime(22, 30),
        ]);

        $memberTeam = Team::factory()->create([
            'race_id' => $conflictingRace->race_id,
            'user_id' => $member->user_id,
        ]);
        DB::table('vik_participates_in')->insert([
            'team_id' => $memberTeam->team_id,
            'user_id' => $member->user_id,
        ]);

        // Try to add member to team
        $response = $this->actingAs($captain)
            ->post(route('teams.add-member', $team->team_id), [
                'user_id' => $member->user_id,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('conflits d\'horaires', session('error'));
    }
}
