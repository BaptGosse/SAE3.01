<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTeamRequest;
use App\Models\Race;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Show the team creation form.
     */
    public function create(Request $request): View
    {
        $raceId = $request->query('race_id');
        $race = Race::with(['raid', 'raceType'])->findOrFail($raceId);

        // Vérifier si le nombre maximal d'équipes est atteint
        $teamsCount = Team::where('race_id', $race->race_id)->count();
        $maxTeamsReached = $race->race_max_team !== null && $teamsCount >= $race->race_max_team;

        return view('team.create', compact('race', 'teamsCount', 'maxTeamsReached'));
    }

    /**
     * Store a new team.
     */
    public function store(CreateTeamRequest $request): RedirectResponse
    {
        // Vérifier si le nombre maximal d'équipes est atteint
        $race = Race::with('raid')->findOrFail($request->race_id);

        // Vérifier si la date de clôture des inscriptions du raid est passée
        if ($race->raid->raid_end_insc && now()->isAfter($race->raid->raid_end_insc)) {
            return redirect()->back()
                ->with('error', 'Les inscriptions pour ce raid sont clôturées. Création d\'équipe impossible.')
                ->withInput();
        }

        if ($race->race_max_team !== null) {
            $currentTeamsCount = Team::where('race_id', $race->race_id)->count();

            if ($currentTeamsCount >= $race->race_max_team) {
                return redirect()->back()
                    ->with('error', "Le nombre maximal d'équipes ({$race->race_max_team}) pour cette course est atteint. Inscription impossible.")
                    ->withInput();
            }
        }

        // Vérifier les conflits d'horaires et si déjà participant pour les participants ajoutés
        $participants = $request->input('participants', []);
        $membersWithConflicts = [];
        $membersAlreadyParticipant = [];

        foreach ($participants as $userId) {
            $user = User::find($userId);
            if ($user) {
                // Vérifier si déjà participant (non responsable) à cette course
                if ($user->isParticipantInRace($race->race_id)) {
                    $membersAlreadyParticipant[] = "{$user->user_firstname} {$user->user_name}";
                }

                // Vérifier les conflits d'horaires
                $scheduleCheck = $user->hasScheduleConflict($race);
                if ($scheduleCheck['hasConflict']) {
                    $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                        ->map(fn ($r) => "{$r->race_name} ({$r->race_start->format('d/m/Y H:i')} - {$r->race_end->format('d/m/Y H:i')})")
                        ->join(', ');
                    $membersWithConflicts[] = "{$user->user_firstname} {$user->user_name} (conflit avec : {$conflictingRaceNames})";
                }
            }
        }

        if (! empty($membersAlreadyParticipant)) {
            return redirect()->back()
                ->with('error', 'Impossible de créer l\'équipe. Les membres suivants sont déjà inscrits en tant que participants à cette course : '.implode(', ', $membersAlreadyParticipant).'. Ils ne peuvent pas rejoindre une autre équipe.')
                ->withInput();
        }

        if (! empty($membersWithConflicts)) {
            return redirect()->back()
                ->with('error', 'Impossible de créer l\'équipe. Les membres suivants ont des conflits d\'horaires avec cette course : '.implode('; ', $membersWithConflicts))
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Générer un team_id unique
            $teamId = Team::max('team_id') + 1;

            // Créer l'équipe avec le user connecté comme capitaine
            $team = Team::create([
                'team_id' => $teamId,
                'race_id' => $request->race_id,
                'user_id' => Auth::id(),
                'team_name' => $request->team_name,
                'team_image' => null,
                'team_bib_number' => $teamId, // On pourrait générer un dossard unique
                'team_is_paid' => 0.00,
                'team_total_time' => null,
                'team_total_point' => null,
            ]);

            // Ajouter tous les participants et mettre à jour leur PPS si nécessaire
            $participants = $request->input('participants', []);
            $ppsNumbers = $request->input('pps', []);

            foreach ($participants as $userId) {
                // Insérer le participant dans l'équipe
                DB::table('vik_participates_in')->insert([
                    'team_id' => $team->team_id,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Mettre à jour le PPS de l'utilisateur s'il est fourni
                if (isset($ppsNumbers[$userId]) && ! empty($ppsNumbers[$userId])) {
                    User::where('user_id', $userId)->update([
                        'user_medical_doc_path' => $ppsNumbers[$userId],
                    ]);
                }

                // Envoyer un email au participant
                $participant = User::find($userId);
                if ($participant) {
                    \Mail::to($participant->user_email)->send(new \App\Mail\TeamParticipantAdded($team, $participant));
                }
            }

            // Gérer les invitations pour les utilisateurs non inscrits
            $invitations = $request->input('invitations', []);
            foreach ($invitations as $invitation) {
                \Mail::to($invitation['email'])->send(new \App\Mail\TeamInvitation($team, $invitation));
            }

            DB::commit();

            // Vérifier les PPS manquants
            $participantsWithoutPps = [];
            foreach ($participants as $userId) {
                $participant = User::find($userId);
                if ($participant && ! $participant->hasLicence() && ! $participant->user_medical_doc_path) {
                    $participantsWithoutPps[] = $participant->user_firstname.' '.$participant->user_name;
                }
            }

            $successMessage = 'Équipe créée avec succès !';
            if (count($participantsWithoutPps) > 0) {
                $successMessage .= ' Attention : '.count($participantsWithoutPps).' participant(s) doivent encore ajouter leur PPS : '.implode(', ', $participantsWithoutPps).'.';
            }

            // Avertir si l'équipe est incomplète
            $team->load('race');
            if (! $team->isComplete()) {
                $minParticipants = $race->race_min_participant ?? 1;
                $successMessage .= " L'équipe est actuellement incomplète ({$team->participants()->count()}/{$minParticipants} participants minimum).";
            }

            return redirect()->route('teams.show', $team->team_id)
                ->with('success', $successMessage);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Search for users (autocomplete API).
     */
    public function searchUsers(Request $request): JsonResponse
    {
        $query = $request->input('q', '');
        $raceId = $request->input('race_id'); // Obtenir l'ID de la course

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // Charger la course si un race_id est fourni
        $race = $raceId ? Race::find($raceId) : null;

        $users = User::query()
            ->where(function ($q) use ($query) {
                $q->where('user_firstname', 'LIKE', "%{$query}%")
                    ->orWhere('user_name', 'LIKE', "%{$query}%")
                    ->orWhere('user_email', 'LIKE', "%{$query}%");
            })
            ->select('user_id', 'user_firstname', 'user_name', 'user_email', 'user_medical_doc_path')
            ->limit(10)
            ->get()
            ->map(function ($user) use ($race, $raceId) {
                $hasConflict = false;
                $conflictingRaces = [];
                $isAlreadyParticipant = false;

                // Vérifier si l'utilisateur est déjà participant (non responsable) à cette course
                if ($raceId) {
                    $isAlreadyParticipant = $user->isParticipantInRace($raceId);
                }

                // Vérifier les conflits d'horaires si une course est fournie
                if ($race) {
                    $scheduleCheck = $user->hasScheduleConflict($race);
                    $hasConflict = $scheduleCheck['hasConflict'];
                    if ($hasConflict) {
                        $conflictingRaces = $scheduleCheck['conflictingRaces']
                            ->map(fn ($r) => [
                                'name' => $r->race_name,
                                'start' => $r->race_start->format('d/m/Y H:i'),
                                'end' => $r->race_end->format('d/m/Y H:i'),
                            ])
                            ->toArray();
                    }
                }

                return [
                    'id' => $user->user_id,
                    'name' => "{$user->user_firstname} {$user->user_name}",
                    'email' => $user->user_email,
                    'hasLicense' => $user->hasLicence(),
                    'pps' => $user->user_medical_doc_path ?? '',
                    'hasScheduleConflict' => $hasConflict,
                    'conflictingRaces' => $conflictingRaces,
                    'isAlreadyParticipant' => $isAlreadyParticipant,
                ];
            });

        return response()->json($users);
    }

    /**
     * Show a team.
     */
    public function show(string $id): View
    {
        $team = Team::with(['race.raid', 'race', 'captain', 'participants'])->findOrFail($id);

        return view('team.show', compact('team'));
    }

    /**
     * Show all teams for the authenticated user.
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Get Race IDs for teams captained by the user
        $captainedTeamIds = $user->captainedTeams()->pluck('team_id');
        $captainedRaceIds = $user->captainedTeams()->pluck('race_id')->unique();

        $captainedRaces = Race::whereIn('race_id', $captainedRaceIds)
            ->with(['raid', 'teams' => function ($query) use ($captainedTeamIds) {
                // Load the specific team captained by the user for this race
                $query->whereIn('team_id', $captainedTeamIds)
                    ->with('participants', 'captain');
            }])
            ->orderBy('race_start', 'asc')
            ->get();

        // Get Race IDs for all teams the user is a member of
        $memberTeamIds = $user->teams()->pluck('vik_team.team_id');

        $memberRaces = Race::whereHas('teams', function ($query) use ($memberTeamIds) {
            $query->whereIn('team_id', $memberTeamIds);
        })
            ->with(['raid', 'teams' => function ($query) use ($memberTeamIds) {
                // Get all teams in this race the user is a part of
                $query->whereIn('team_id', $memberTeamIds)
                    ->with('participants', 'captain');
            }])
            ->orderBy('race_start', 'asc')
            ->get();

        return view('team.index', compact('captainedRaces', 'memberRaces'));
    }

    /**
     * Update user's PPS number.
     */
    public function updatePps(Request $request): RedirectResponse
    {
        // Vérifier que l'utilisateur n'est pas licencié
        if (Auth::user()->hasLicence()) {
            return redirect()->back()->with('error', 'Les utilisateurs licenciés n\'ont pas besoin de PPS.');
        }

        $request->validate([
            'pps' => ['required', 'string', 'regex:/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/'],
        ], [
            'pps.required' => 'Le numéro PPS est obligatoire.',
            'pps.regex' => 'Le format du numéro PPS est invalide. Format attendu : PABC123EFG4',
        ]);

        User::where('user_id', Auth::id())->update([
            'user_medical_doc_path' => $request->pps,
        ]);

        return redirect()->back()->with('success', 'Votre numéro PPS a été mis à jour avec succès.');
    }

    /**
     * Update a team member's PPS number (captain only).
     */
    public function updateMemberPps(Request $request, string $teamId, string $userId): RedirectResponse
    {
        // Vérifier que l'utilisateur est le capitaine de l'équipe
        $team = Team::findOrFail($teamId);

        if ($team->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Seul le capitaine peut modifier les PPS des membres de l\'équipe.');
        }

        // Vérifier que l'utilisateur est membre de l'équipe
        $isMember = DB::table('vik_participates_in')
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->exists();

        if (! $isMember) {
            return redirect()->back()->with('error', 'Cet utilisateur n\'est pas membre de l\'équipe.');
        }

        // Vérifier que l'utilisateur n'est pas licencié (les licenciés n'ont pas besoin de PPS)
        $user = User::findOrFail($userId);
        if ($user->hasLicence()) {
            return redirect()->back()->with('error', 'Les utilisateurs licenciés n\'ont pas besoin de PPS.');
        }

        // Validation du PPS
        $request->validate([
            'pps' => ['required', 'string', 'regex:/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/'],
        ], [
            'pps.required' => 'Le numéro PPS est obligatoire.',
            'pps.regex' => 'Le format du numéro PPS est invalide. Format attendu : PABC123EFG4',
        ]);

        // Mettre à jour le PPS du membre
        $user = User::findOrFail($userId);
        $user->update([
            'user_medical_doc_path' => $request->pps,
        ]);

        return redirect()->back()->with('success', "Le PPS de {$user->user_firstname} {$user->user_name} a été mis à jour avec succès.");
    }

    /**
     * Add a member to an existing team (captain only).
     */
    public function addMember(Request $request, string $teamId): RedirectResponse
    {
        $team = Team::with('race.raid')->findOrFail($teamId);

        // Vérifier que l'utilisateur est le capitaine
        if ($team->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Seul le capitaine peut ajouter des membres à l\'équipe.');
        }

        // Vérifier si la date de clôture des inscriptions du raid est passée
        if ($team->race->raid->raid_end_insc && now()->isAfter($team->race->raid->raid_end_insc)) {
            return redirect()->back()->with('error', 'Les inscriptions pour ce raid sont clôturées. Ajout de membre impossible.');
        }

        // Validation
        $request->validate([
            'user_id' => ['required', 'exists:vik_user,user_id'],
            'pps' => ['nullable', 'string', 'regex:/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/'],
        ], [
            'user_id.required' => 'Veuillez sélectionner un utilisateur.',
            'user_id.exists' => 'L\'utilisateur sélectionné n\'existe pas.',
            'pps.regex' => 'Le format du numéro PPS est invalide. Format attendu : PABC123EFG4',
        ]);

        $userId = $request->user_id;
        $user = User::findOrFail($userId);

        // Vérifier que l'utilisateur n'est pas déjà dans l'équipe
        $alreadyMember = DB::table('vik_participates_in')
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyMember) {
            return redirect()->back()->with('error', "{$user->user_firstname} {$user->user_name} est déjà membre de cette équipe.");
        }

        // Vérifier les conflits d'horaires
        $scheduleCheck = $user->hasScheduleConflict($team->race);
        if ($scheduleCheck['hasConflict']) {
            $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                ->map(fn ($r) => "{$r->race_name} ({$r->race_start->format('d/m/Y H:i')} - {$r->race_end->format('d/m/Y H:i')})")
                ->join(', ');

            return redirect()->back()->with('error', "Impossible d'ajouter {$user->user_firstname} {$user->user_name} à l'équipe. Ce membre a des conflits d'horaires avec cette course : {$conflictingRaceNames}");
        }

        // Vérifier la limite de participants
        if ($team->race->race_max_participant_team) {
            $currentMembersCount = DB::table('vik_participates_in')
                ->where('team_id', $teamId)
                ->count();

            if ($currentMembersCount >= $team->race->race_max_participant_team) {
                return redirect()->back()->with('error', "Le nombre maximal de participants ({$team->race->race_max_participant_team}) pour cette équipe est atteint.");
            }
        }

        DB::beginTransaction();

        try {
            // Ajouter le membre à l'équipe
            DB::table('vik_participates_in')->insert([
                'team_id' => $teamId,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Mettre à jour le PPS si fourni et si l'utilisateur n'est pas licencié
            if ($request->pps && ! $user->hasLicence()) {
                $user->update([
                    'user_medical_doc_path' => $request->pps,
                ]);
            }

            // Envoyer un email au nouveau membre
            \Mail::to($user->user_email)->send(new \App\Mail\TeamParticipantAdded($team, $user));

            DB::commit();

            $message = "{$user->user_firstname} {$user->user_name} a été ajouté à l'équipe avec succès.";

            // Avertir si le PPS est manquant
            if (! $user->hasLicence() && ! $user->user_medical_doc_path) {
                $message .= ' Attention : ce membre doit encore ajouter son numéro PPS.';
            }

            // Informer sur le statut de l'équipe
            $team->load('race');
            if ($team->isComplete()) {
                $message .= ' L\'équipe est maintenant complète !';
            } else {
                $minParticipants = $team->race->race_min_participant ?? 1;
                $currentCount = $team->participants()->count() + 1; // +1 car on vient d'ajouter un membre
                $message .= " L'équipe a {$currentCount}/{$minParticipants} participants minimum.";
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
