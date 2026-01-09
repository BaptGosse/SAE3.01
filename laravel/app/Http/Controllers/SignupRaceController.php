<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SignupRaceController extends Controller
{
    /**
     * Display the race registration form.
     */
    public function show(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        // Check if the maximum number of teams has been reached
        $teamsCount = Team::where('race_id', $race->race_id)->count();
        $maxTeamsReached = $race->race_max_team !== null && $teamsCount >= $race->race_max_team;

        // Check if the user is already a participant (not just a manager) in this race
        $isAlreadyParticipant = false;
        if (auth()->check()) {
            $isAlreadyParticipant = auth()->user()->isParticipantInRace($race->race_id);
        }

        // Retrieve the selected team if it exists
        $selectedTeamId = $request->get('selected_team') ?? old('team_id');
        $selectedTeam = null;
        $availableMembers = collect();

        // If a Club Manager has selected a team
        if (auth()->check() && auth()->user()->hasRole('Responsable Club') && $selectedTeamId) {
            $selectedTeam = auth()->user()->team($race->race_id)->firstWhere('team_id', $selectedTeamId);

            if ($selectedTeam) {
                // Retrieve all members from the manager's clubs
                $allMembers = auth()->user()->clubs->flatMap->members->unique('user_id');

                // Retrieve members already in the team
                $alreadyInTeam = DB::table('vik_participates_in')
                    ->where('team_id', $selectedTeam->team_id)
                    ->pluck('user_id');

                // Filter to keep only available members
                $availableMembers = $allMembers->reject(function ($member) use ($alreadyInTeam) {
                    return $alreadyInTeam->contains($member->user_id);
                });
            }
        }

        return view('race.signupRace', compact('race', 'selectedTeamId', 'availableMembers', 'teamsCount', 'maxTeamsReached', 'isAlreadyParticipant'));
    }

    /**
     * Register a team for the race (Club Manager).
     */
    public function registerTeam(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        // Validate data
        $validator = Validator::make($request->all(), [
            'team_id' => 'required|exists:vik_team,team_id',
            'members' => 'required|array|min:1',
            'members.*' => 'exists:vik_user,user_id',
        ], [
            'team_id.required' => 'Veuillez sélectionner une équipe.',
            'team_id.exists' => 'L\'équipe sélectionnée n\'existe pas.',
            'members.required' => 'Veuillez sélectionner au moins un membre.',
            'members.min' => 'Vous devez sélectionner au moins un membre.',
            'members.*.exists' => 'Un ou plusieurs membres sélectionnés n\'existent pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check for schedule conflicts for each member
        $membersWithConflicts = [];
        foreach ($request->members as $memberId) {
            $member = User::find($memberId);
            if ($member) {
                $scheduleCheck = $member->hasScheduleConflict($race);
                if ($scheduleCheck['hasConflict']) {
                    $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                        ->map(fn ($r) => $r->race_name)
                        ->join(', ');
                    $membersWithConflicts[] = "{$member->user_firstname} {$member->user_name} (conflit avec : {$conflictingRaceNames})";
                }
            }
        }

        if (! empty($membersWithConflicts)) {
            return redirect()->back()
                ->with('error', 'Les membres suivants ont des conflits d\'horaires avec cette course : '.implode('; ', $membersWithConflicts))
                ->withInput();
        }

        // Verify that the team belongs to the user
        $team = Team::where('team_id', $request->team_id)
            ->where('user_id', auth()->id())
            ->where('race_id', $race->race_id)
            ->first();

        if (! $team) {
            return redirect()->back()
                ->with('error', 'Cette équipe ne vous appartient pas.')
                ->withInput();
        }

        // Major-minor links can be defined later from the team page
        $newResponsibles = [];

        try {
            DB::beginTransaction();

            // Verify that members belong to the user's clubs
            $userClubIds = auth()->user()->clubs->pluck('club_id')->toArray();

            $addedMembers = 0;
            $alreadyInTeam = 0;
            $errors = [];

            foreach ($request->members as $memberId) {
                $member = User::find($memberId);

                if (! $member) {
                    $errors[] = "Le membre {$memberId} n'existe pas.";

                    continue;
                }

                // Verify that the member belongs to one of the manager's clubs
                $memberClubIds = $member->clubs->pluck('club_id')->toArray();
                $hasCommonClub = ! empty(array_intersect($userClubIds, $memberClubIds));

                if (! $hasCommonClub) {
                    $errors[] = "{$member->user_firstname} {$member->user_name} ne fait pas partie de vos clubs.";

                    continue;
                }

                // Check if the member is not already in the team
                $exists = DB::table('vik_participates_in')
                    ->where('team_id', $team->team_id)
                    ->where('user_id', $memberId)
                    ->exists();

                if ($exists) {
                    $alreadyInTeam++;

                    continue;
                }

                // Check the participant limit per team
                if ($race->race_max_participant_team) {
                    $currentMembersCount = DB::table('vik_participates_in')
                        ->where('team_id', $team->team_id)
                        ->count();

                    if ($currentMembersCount >= $race->race_max_participant_team) {
                        DB::rollBack();

                        return redirect()->back()
                            ->with('error', "L'équipe a atteint le nombre maximum de participants ({$race->race_max_participant_team}).")
                            ->withInput();
                    }
                }

                // Insert the member into the VIK_PARTICIPATES_IN table
                DB::table('vik_participates_in')->insert([
                    'team_id' => $team->team_id,
                    'user_id' => $memberId,
                    'responsible_user_id' => null, // To be defined later
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $addedMembers++;
            }

            // If errors occurred but some members were added
            if (! empty($errors) && $addedMembers > 0) {
                DB::commit();
                $errorMessage = implode(' ', $errors);

                return redirect()->route('home')
                    ->with('warning', "{$addedMembers} membre(s) ajouté(s). Attention : {$errorMessage}")
                    ->with('success', "L'inscription a été partiellement complétée.");
            }

            // If no members were added
            if ($addedMembers === 0) {
                DB::rollBack();

                if ($alreadyInTeam > 0) {
                    return redirect()->back()
                        ->with('error', 'Tous les membres sélectionnés sont déjà dans l\'équipe.')
                        ->withInput();
                }

                if (! empty($errors)) {
                    return redirect()->back()
                        ->with('error', implode(' ', $errors))
                        ->withInput();
                }

                return redirect()->back()
                    ->with('error', 'Aucun membre n\'a pu être ajouté.')
                    ->withInput();
            }

            DB::commit();

            // Success message
            $message = "Équipe inscrite avec succès ! {$addedMembers} membre(s) ajouté(s).";
            if ($alreadyInTeam > 0) {
                $message .= " ({$alreadyInTeam} déjà inscrit(s))";
            }

            return redirect()->route('home')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error for debugging
            \Log::error('Erreur lors de l\'inscription de l\'équipe : '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de l\'inscription de l\'équipe.')
                ->withInput();
        }
    }

    /**
     * Register an individual runner (with PPS number).
     */
    public function register(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        // Check for schedule conflicts
        $scheduleCheck = auth()->user()->hasScheduleConflict($race);
        if ($scheduleCheck['hasConflict']) {
            $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                ->map(fn ($r) => "{$r->race_name} ({$r->race_start->format('d/m/Y H:i')} - {$r->race_end->format('d/m/Y H:i')})")
                ->join(', ');

            return redirect()->back()
                ->with('error', "Vous ne pouvez pas vous inscrire à cette course car elle chevauche les horaires d'une ou plusieurs courses auxquelles vous êtes déjà inscrit : {$conflictingRaceNames}.")
                ->withInput();
        }

        // Check age rules
        $ageValidation = $race->validateAgeRules(collect([auth()->user()]));

        if (! $ageValidation['valid']) {
            return redirect()->back()
                ->with('error', 'Impossible de s\'inscrire. '.$ageValidation['error'])
                ->withInput();
        }

        // Validate PPS number
        $validator = Validator::make($request->all(), [
            'numero_pps' => 'required|string|regex:/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/',
        ], [
            'numero_pps.required' => 'Le numéro PPS est obligatoire.',
            'numero_pps.regex' => 'Le format du numéro PPS est invalide (format attendu: PABC123EFG4).',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Update user PPS
            User::where('user_id', auth()->id())->update([
                'user_medical_doc_path' => $request->numero_pps,
            ]);

            // Generate a unique team ID
            $teamId = Team::max('team_id') + 1;
            $bibNumber = Team::where('race_id', $race->race_id)->max('team_bib_number') + 1;

            // Create a team for the runner
            $team = Team::create([
                'team_id' => $teamId,
                'race_id' => $race->race_id,
                'user_id' => auth()->id(),
                'team_name' => auth()->user()->user_firstname.' '.auth()->user()->user_name,
                'team_image' => null,
                'team_bib_number' => $bibNumber,
                'team_is_paid' => 0.00,
                'team_total_time' => null,
                'team_total_point' => null,
            ]);

            // Add the runner to their team
            DB::table('vik_participates_in')->insert([
                'team_id' => $teamId,
                'user_id' => auth()->id(),
                'responsible_user_id' => null, // No responsible for a solo
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('teams.show', $team->team_id)
                ->with('success', 'Inscription réussie ! Vous êtes maintenant inscrit à la course.');

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Erreur lors de l\'inscription individuelle : '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de l\'inscription.')
                ->withInput();
        }
    }
}
