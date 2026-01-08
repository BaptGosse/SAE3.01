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
     * Affiche le formulaire d'inscription à la course
     */
    public function show(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        // Vérifier si le nombre maximal d'équipes est atteint
        $teamsCount = Team::where('race_id', $race->race_id)->count();
        $maxTeamsReached = $race->race_max_team !== null && $teamsCount >= $race->race_max_team;

        // Vérifier si l'utilisateur est déjà participant (non responsable) à cette course
        $isAlreadyParticipant = false;
        if (auth()->check()) {
            $isAlreadyParticipant = auth()->user()->isParticipantInRace($race->race_id);
        }

        // Récupérer l'équipe sélectionnée si elle existe
        $selectedTeamId = $request->get('selected_team') ?? old('team_id');
        $selectedTeam = null;
        $availableMembers = collect();

        // Si un responsable club a sélectionné une équipe
        if (auth()->check() && auth()->user()->hasRole('Responsable Club') && $selectedTeamId) {
            $selectedTeam = auth()->user()->team($race->race_id)->firstWhere('team_id', $selectedTeamId);

            if ($selectedTeam) {
                // Récupérer tous les membres des clubs du responsable
                $allMembers = auth()->user()->clubs->flatMap->members->unique('user_id');

                // Récupérer les membres déjà dans l'équipe
                $alreadyInTeam = DB::table('vik_participates_in')
                    ->where('team_id', $selectedTeam->team_id)
                    ->pluck('user_id');

                // Filtrer pour ne garder que les membres disponibles
                $availableMembers = $allMembers->reject(function ($member) use ($alreadyInTeam) {
                    return $alreadyInTeam->contains($member->user_id);
                });
            }
        }

        return view('race.signupRace', compact('race', 'selectedTeamId', 'availableMembers', 'teamsCount', 'maxTeamsReached', 'isAlreadyParticipant'));
    }

    /**
     * Inscription d'une équipe à la course (Responsable Club)
     */
    public function registerTeam(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        // Validation des données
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

        // Vérification des conflits d'horaires pour chaque membre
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

        // Vérifier que l'équipe appartient bien à l'utilisateur
        $team = Team::where('team_id', $request->team_id)
            ->where('user_id', auth()->id())
            ->where('race_id', $race->race_id)
            ->first();

        if (! $team) {
            return redirect()->back()
                ->with('error', 'Cette équipe ne vous appartient pas.')
                ->withInput();
        }

        // Les liaisons majeur-mineur pourront être définies plus tard depuis la page de l'équipe
        $newResponsibles = [];

        try {
            DB::beginTransaction();

            // Vérifier que les membres appartiennent bien aux clubs de l'utilisateur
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

                // Vérifier que le membre appartient à un des clubs du responsable
                $memberClubIds = $member->clubs->pluck('club_id')->toArray();
                $hasCommonClub = ! empty(array_intersect($userClubIds, $memberClubIds));

                if (! $hasCommonClub) {
                    $errors[] = "{$member->user_firstname} {$member->user_name} ne fait pas partie de vos clubs.";

                    continue;
                }

                // Vérifier si le membre n'est pas déjà dans l'équipe
                $exists = DB::table('vik_participates_in')
                    ->where('team_id', $team->team_id)
                    ->where('user_id', $memberId)
                    ->exists();

                if ($exists) {
                    $alreadyInTeam++;

                    continue;
                }

                // Vérifier la limite de participants par équipe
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

                // Insérer le membre dans la table VIK_PARTICIPATES_IN
                DB::table('vik_participates_in')->insert([
                    'team_id' => $team->team_id,
                    'user_id' => $memberId,
                    'responsible_user_id' => null, // À définir plus tard
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $addedMembers++;
            }

            // Si des erreurs sont survenues mais que des membres ont été ajoutés
            if (! empty($errors) && $addedMembers > 0) {
                DB::commit();
                $errorMessage = implode(' ', $errors);

                return redirect()->route('home')
                    ->with('warning', "{$addedMembers} membre(s) ajouté(s). Attention : {$errorMessage}")
                    ->with('success', "L'inscription a été partiellement complétée.");
            }

            // Si aucun membre n'a été ajouté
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

            // Message de succès
            $message = "Équipe inscrite avec succès ! {$addedMembers} membre(s) ajouté(s).";
            if ($alreadyInTeam > 0) {
                $message .= " ({$alreadyInTeam} déjà inscrit(s))";
            }

            return redirect()->route('home')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();

            // Logger l'erreur pour le débogage
            \Log::error('Erreur lors de l\'inscription de l\'équipe : '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de l\'inscription de l\'équipe.')
                ->withInput();
        }
    }

    /**
     * Inscription d'un coureur individuel (avec numéro PPS)
     */
    public function register(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        // Vérification des conflits d'horaires
        $scheduleCheck = auth()->user()->hasScheduleConflict($race);
        if ($scheduleCheck['hasConflict']) {
            $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                ->map(fn ($r) => "{$r->race_name} ({$r->race_start->format('d/m/Y H:i')} - {$r->race_end->format('d/m/Y H:i')})")
                ->join(', ');

            return redirect()->back()
                ->with('error', "Vous ne pouvez pas vous inscrire à cette course car elle chevauche les horaires d'une ou plusieurs courses auxquelles vous êtes déjà inscrit : {$conflictingRaceNames}.")
                ->withInput();
        }

        // Vérifier les règles d'âge
        $ageValidation = $race->validateAgeRules(collect([auth()->user()]));

        if (! $ageValidation['valid']) {
            return redirect()->back()
                ->with('error', 'Impossible de s\'inscrire. '.$ageValidation['error'])
                ->withInput();
        }

        // Validation du numéro PPS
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

            // Mettre à jour le PPS de l'utilisateur
            User::where('user_id', auth()->id())->update([
                'user_medical_doc_path' => $request->numero_pps,
            ]);

            // Génération d'un ID d'équipe unique
            $teamId = Team::max('team_id') + 1;
            $bibNumber = Team::where('race_id', $race->race_id)->max('team_bib_number') + 1;

            // Créer une équipe pour le coureur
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

            // Ajouter le coureur à son équipe
            DB::table('vik_participates_in')->insert([
                'team_id' => $teamId,
                'user_id' => auth()->id(),
                'responsible_user_id' => null, // Pas de responsable pour un solo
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
