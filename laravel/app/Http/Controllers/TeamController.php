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
use OpenApi\Attributes as OA;

class TeamController extends Controller
{
    /**
     * Show the team creation form.
     */
    public function create(Request $request): View
    {
        $raceId = $request->query('race_id');
        $race = Race::with(['raid', 'raceType'])->findOrFail($raceId);

        // Check if the maximum number of teams has been reached
        $teamsCount = Team::where('race_id', $race->race_id)->count();
        $maxTeamsReached = $race->race_max_team !== null && $teamsCount >= $race->race_max_team;

        return view('team.create', compact('race', 'teamsCount', 'maxTeamsReached'));
    }

    /**
     * Store a new team.
     */
    public function store(CreateTeamRequest $request): RedirectResponse
    {
        // Retrieve the race with its raid
        $race = Race::with('raid')->findOrFail($request->race_id);

        // Check if the raid registration deadline has passed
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

        // Check for schedule conflicts and if participants are already registered
        $participants = $request->input('participants', []);
        $membersWithConflicts = [];
        $membersAlreadyParticipant = [];

        // Check if the race requires a license (chip required or competition)
        $requiresLicense = $race->race_puce == 1 || $race->race_id_vik_allocate == 1;
        $nonLicensedMembers = [];

        foreach ($participants as $userId) {
            $user = User::find($userId);
            if ($user) {
                // Check if already a participant (not just a manager) in this race
                if ($user->isParticipantInRace($race->race_id)) {
                    $membersAlreadyParticipant[] = "{$user->user_firstname} {$user->user_name}";
                }

                // Check if unlicensed when the race requires a license
                if ($requiresLicense && ! $user->hasLicence()) {
                    $reason = $race->race_puce == 1 ? 'puce obligatoire' : 'compétition';
                    $nonLicensedMembers[] = "{$user->user_firstname} {$user->user_name} ({$reason})";
                }

                // Check for schedule conflicts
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

        if (! empty($nonLicensedMembers)) {
            $raceTypeMessage = $race->race_puce == 1 ? 'nécessite une puce' : 'est une compétition';

            return redirect()->back()
                ->with('error', 'Impossible de créer l\'équipe. Cette course '.$raceTypeMessage.' et seuls les membres licenciés peuvent y participer. Les membres suivants ne sont pas licenciés : '.implode(', ', $nonLicensedMembers))
                ->withInput();
        }

        if (! empty($membersWithConflicts)) {
            return redirect()->back()
                ->with('error', 'Impossible de créer l\'équipe. Les membres suivants ont des conflits d\'horaires avec cette course : '.implode('; ', $membersWithConflicts))
                ->withInput();
        }

        // Note: Age rule verification with major-minor links will be done after team creation,
        // from the team details page

        DB::beginTransaction();

        try {
            // Generate a unique team_id
            $teamId = Team::max('team_id') + 1;

            // Create the team with the logged-in user as captain
            $team = Team::create([
                'team_id' => $teamId,
                'race_id' => $request->race_id,
                'user_id' => Auth::id(),
                'team_name' => $request->team_name,
                'team_image' => null,
                'team_bib_number' => $teamId, // We could generate a unique bib number
                'team_is_paid' => 0.00,
                'team_total_time' => null,
                'team_total_point' => null,
            ]);

            // Add all participants and update their PPS if necessary
            $participants = $request->input('participants', []);
            $ppsNumbers = $request->input('pps', []);

            foreach ($participants as $userId) {
                // Insert the participant into the team
                DB::table('vik_participates_in')->insert([
                    'team_id' => $team->team_id,
                    'user_id' => $userId,
                    'responsible_user_id' => null, // To be defined later from the details page
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Update the user's PPS if provided
                if (isset($ppsNumbers[$userId]) && ! empty($ppsNumbers[$userId])) {
                    User::where('user_id', $userId)->update([
                        'user_medical_doc_path' => $ppsNumbers[$userId],
                    ]);
                }

                // Send an email to the participant
                $participant = User::find($userId);
                if ($participant) {
                    \Mail::to($participant->user_email)->send(new \App\Mail\TeamParticipantAdded($team, $participant));
                }
            }

            // Handle invitations for unregistered users
            $invitations = $request->input('invitations', []);
            foreach ($invitations as $invitation) {
                \Mail::to($invitation['email'])->send(new \App\Mail\TeamInvitation($team, $invitation));
            }

            DB::commit();

            // Check for missing PPS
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

            // Warn if the team is incomplete
            $team->load('race');
            if (! $team->isComplete()) {
                $minParticipants = $race->race_min_participant ?? 1;
                $successMessage .= " L'équipe est actuellement incomplète ({$team->participants()->count()}/{$minParticipants} participants minimum).";
            }

            // Check if minors require a responsible adult
            $allParticipants = User::whereIn('user_id', $participants)->get();
            $ageValidation = $race->validateAgeRules($allParticipants, []);

            if (! $ageValidation['valid']) {
                $successMessage .= ' ⚠️ IMPORTANT : '.str_replace(['doit avoir', 'doit soit avoir'], ['devra avoir', 'devra soit avoir'], $ageValidation['error']).' Vous pourrez définir ces liaisons depuis la page de l\'équipe.';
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
    #[OA\Get(
        path: '/api/v1/users/search',
        summary: 'Search for users (autocomplete)',
        tags: ['Users'],
        parameters: [
            new OA\Parameter(
                name: 'q',
                in: 'query',
                description: 'Search query (minimum 2 characters)',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'Jean')
            ),
            new OA\Parameter(
                name: 'race_id',
                in: 'query',
                description: 'Race ID to check for conflicts and participation',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of matching users with conflict and license information',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'id', type: 'string', example: 'USR001'),
                            new OA\Property(property: 'name', type: 'string', example: 'Jean DUPONT'),
                            new OA\Property(property: 'email', type: 'string', example: 'jean.dupont@example.com'),
                            new OA\Property(property: 'hasLicense', type: 'boolean', example: true),
                            new OA\Property(property: 'pps', type: 'string', example: 'PABC123EFG4'),
                            new OA\Property(property: 'hasScheduleConflict', type: 'boolean', example: false),
                            new OA\Property(
                                property: 'conflictingRaces',
                                type: 'array',
                                items: new OA\Items(
                                    properties: [
                                        new OA\Property(property: 'name', type: 'string', example: 'Course Sprint'),
                                        new OA\Property(property: 'start', type: 'string', example: '15/06/2024 09:00'),
                                        new OA\Property(property: 'end', type: 'string', example: '15/06/2024 17:00'),
                                    ]
                                )
                            ),
                            new OA\Property(property: 'isAlreadyParticipant', type: 'boolean', example: false),
                        ]
                    )
                )
            ),
        ]
    )]
    public function searchUsers(Request $request): JsonResponse
    {
        $query = $request->input('q', '');
        $raceId = $request->input('race_id'); // Get the race ID

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // Load the race if a race_id is provided
        $race = $raceId ? Race::find($raceId) : null;

        // Check if the race requires a license
        $requiresLicense = $race && ($race->race_puce == 1 || $race->race_id_vik_allocate == 1);

        $users = User::query()
            ->where(function ($q) use ($query) {
                $q->where('user_firstname', 'LIKE', "%{$query}%")
                    ->orWhere('user_name', 'LIKE', "%{$query}%")
                    ->orWhere('user_email', 'LIKE', "%{$query}%");
            })
            ->select('user_id', 'user_firstname', 'user_name', 'user_email', 'user_medical_doc_path')
            ->limit(10)
            ->get()
            ->map(function ($user) use ($race, $raceId, $requiresLicense) {
                $hasConflict = false;
                $conflictingRaces = [];
                $isAlreadyParticipant = false;
                $notEligible = false;
                $notEligibleReason = '';

                // Check if the user is already a participant (not just a manager) in this race
                if ($raceId) {
                    $isAlreadyParticipant = $user->isParticipantInRace($raceId);
                }

                // Check if the user is unlicensed when the race requires a license
                if ($requiresLicense && ! $user->hasLicence()) {
                    $notEligible = true;
                    $notEligibleReason = $race->race_puce == 1 ? 'Puce obligatoire - licence requise' : 'Compétition - licence requise';
                }

                // Check for schedule conflicts if a race is provided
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
                    'notEligible' => $notEligible,
                    'notEligibleReason' => $notEligibleReason,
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

        // Retrieve current major-minor links
        $currentResponsibles = DB::table('vik_participates_in')
            ->where('team_id', $id)
            ->pluck('responsible_user_id', 'user_id')
            ->toArray();

        // Calculate participant ages at the date of the race
        $raceDate = $team->race->race_start;
        $participantsWithAge = $team->participants->map(function ($participant) use ($raceDate) {
            $birthDate = \Carbon\Carbon::parse($participant->user_birth_date);
            $age = $birthDate->diffInYears($raceDate);

            return [
                'participant' => $participant,
                'age' => $age,
                'is_major' => $age >= 18,
            ];
        });

        // Identify minors needing a responsible adult
        $minorsNeedingResponsible = [];
        if ($team->race->race_min_age < 18) {
            if ($team->race->race_limit_age) {
                $minorsNeedingResponsible = $participantsWithAge->filter(function ($data) use ($team) {
                    return $data['age'] < $team->race->race_limit_age;
                })->pluck('participant')->all();
            }

            // Also add those in the intermediate zone without a license
            if ($team->race->race_limit_age && $team->race->race_major_age) {
                $intermediateMinors = $participantsWithAge->filter(function ($data) use ($team) {
                    return $data['age'] >= $team->race->race_limit_age &&
                           $data['age'] < $team->race->race_major_age &&
                           ! $data['participant']->hasLicence();
                })->pluck('participant')->all();

                $minorsNeedingResponsible = array_merge($minorsNeedingResponsible, $intermediateMinors);
            }
        }

        // Identify majors available to be responsible adults
        $availableMajors = $participantsWithAge->filter(function ($data) {
            return $data['is_major'];
        })->pluck('participant')->all();

        return view('team.show', compact('team', 'currentResponsibles', 'minorsNeedingResponsible', 'availableMajors'));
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
        // Check that the user is not licensed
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
     * Update responsible assignments for minors (captain only).
     */
    public function updateResponsibles(Request $request, string $teamId): RedirectResponse
    {
        $team = Team::with('race')->findOrFail($teamId);

        // Verify that the user is the captain
        if ($team->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Seul le capitaine peut modifier les responsables.');
        }

        $responsibles = $request->input('responsibles', []);

        // Retrieve all team participants
        $allParticipants = User::whereIn('user_id', DB::table('vik_participates_in')
            ->where('team_id', $teamId)
            ->pluck('user_id'))
            ->get();

        // Validate age rules with the new links
        $ageValidation = $team->race->validateAgeRules($allParticipants, $responsibles);

        if (! $ageValidation['valid']) {
            return redirect()->back()->with('error', 'Liaisons invalides. '.$ageValidation['error']);
        }

        DB::beginTransaction();

        try {
            // Update the links
            foreach ($responsibles as $userId => $responsibleId) {
                DB::table('vik_participates_in')
                    ->where('team_id', $teamId)
                    ->where('user_id', $userId)
                    ->update([
                        'responsible_user_id' => $responsibleId ?: null,
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Les liaisons majeur-mineur ont été mises à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Erreur lors de la mise à jour des liaisons : '.$e->getMessage());
        }
    }

    /**
     * Update a team member's PPS number (captain only).
     */
    public function updateMemberPps(Request $request, string $teamId, string $userId): RedirectResponse
    {
        // Verify that the user is the team captain
        $team = Team::findOrFail($teamId);

        if ($team->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Seul le capitaine peut modifier les PPS des membres de l\'équipe.');
        }

        // Verify that the user is a member of the team
        $isMember = DB::table('vik_participates_in')
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->exists();

        if (! $isMember) {
            return redirect()->back()->with('error', 'Cet utilisateur n\'est pas membre de l\'équipe.');
        }

        // Verify that the user is not licensed (licensed users do not need PPS)
        $user = User::findOrFail($userId);
        if ($user->hasLicence()) {
            return redirect()->back()->with('error', 'Les utilisateurs licenciés n\'ont pas besoin de PPS.');
        }

        // PPS Validation
        $request->validate([
            'pps' => ['required', 'string', 'regex:/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/'],
        ], [
            'pps.required' => 'Le numéro PPS est obligatoire.',
            'pps.regex' => 'Le format du numéro PPS est invalide. Format attendu : PABC123EFG4',
        ]);

        // Update the member's PPS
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

        // Verify that the user is the captain
        if ($team->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Seul le capitaine peut ajouter des membres à l\'équipe.');
        }

        // Check if the raid registration deadline has passed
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

        // Verify that the user is not already in the team
        $alreadyMember = DB::table('vik_participates_in')
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyMember) {
            return redirect()->back()->with('error', "{$user->user_firstname} {$user->user_name} est déjà membre de cette équipe.");
        }

        // Check if the race requires a license (chip required or competition)
        $requiresLicense = $team->race->race_puce == 1 || $team->race->race_id_vik_allocate == 1;
        if ($requiresLicense && ! $user->hasLicence()) {
            $raceTypeMessage = $team->race->race_puce == 1 ? 'nécessite une puce' : 'est une compétition';

            return redirect()->back()->with('error', "Impossible d'ajouter {$user->user_firstname} {$user->user_name}. Cette course {$raceTypeMessage} et seuls les membres licenciés peuvent y participer.");
        }

        // Check for schedule conflicts
        $scheduleCheck = $user->hasScheduleConflict($team->race);
        if ($scheduleCheck['hasConflict']) {
            $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                ->map(fn ($r) => "{$r->race_name} ({$r->race_start->format('d/m/Y H:i')} - {$r->race_end->format('d/m/Y H:i')})")
                ->join(', ');

            return redirect()->back()->with('error', "Impossible d'ajouter {$user->user_firstname} {$user->user_name} à l'équipe. Ce membre a des conflits d'horaires avec cette course : {$conflictingRaceNames}");
        }

        // Check participant limit
        if ($team->race->race_max_participant_team) {
            $currentMembersCount = DB::table('vik_participates_in')
                ->where('team_id', $teamId)
                ->count();

            if ($currentMembersCount >= $team->race->race_max_participant_team) {
                return redirect()->back()->with('error', "Le nombre maximal de participants ({$team->race->race_max_participant_team}) pour cette équipe est atteint.");
            }
        }

        // The responsible major link can be defined later from the team page
        $newResponsible = $request->input('responsible_user_id');

        DB::beginTransaction();

        try {
            // Add the member to the team
            DB::table('vik_participates_in')->insert([
                'team_id' => $teamId,
                'user_id' => $userId,
                'responsible_user_id' => $newResponsible,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update PPS if provided and user is not licensed
            if ($request->pps && ! $user->hasLicence()) {
                $user->update([
                    'user_medical_doc_path' => $request->pps,
                ]);
            }

            // Send an email to the new member
            \Mail::to($user->user_email)->send(new \App\Mail\TeamParticipantAdded($team, $user));

            DB::commit();

            $message = "{$user->user_firstname} {$user->user_name} a été ajouté à l'équipe avec succès.";

            // Warn if PPS is missing
            if (! $user->hasLicence() && ! $user->user_medical_doc_path) {
                $message .= ' Attention : ce membre doit encore ajouter son numéro PPS.';
            }

            // Inform about team status
            $team->load('race');
            if ($team->isComplete()) {
                $message .= ' L\'équipe est maintenant complète !';
            } else {
                $minParticipants = $team->race->race_min_participant ?? 1;
                $currentCount = $team->participants()->count() + 1; // +1 car on vient d'ajouter un membre
                $message .= " L'équipe a {$currentCount}/{$minParticipants} participants minimum.";
            }

            // Check if the new member is a minor needing a responsible adult
            $allParticipantIds = DB::table('vik_participates_in')
                ->where('team_id', $teamId)
                ->pluck('user_id');
            $allParticipants = User::whereIn('user_id', $allParticipantIds)->get();

            $existingResponsibles = DB::table('vik_participates_in')
                ->where('team_id', $teamId)
                ->get(['user_id', 'responsible_user_id'])
                ->pluck('responsible_user_id', 'user_id')
                ->filter()
                ->toArray();

            $ageValidation = $team->race->validateAgeRules($allParticipants, $existingResponsibles);

            if (! $ageValidation['valid']) {
                $message .= ' ⚠️ '.str_replace(['doit avoir', 'doit soit avoir'], ['devra avoir', 'devra soit avoir'], $ageValidation['error']);
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // ==================== API METHODS ====================

    /**
     * List all teams (API)
     */
    #[OA\Get(
        path: '/api/v1/teams',
        summary: 'Get all teams',
        tags: ['Teams'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Page number for pagination',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Number of items per page',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 15, maximum: 100)
            ),
            new OA\Parameter(
                name: 'race_id',
                in: 'query',
                description: 'Filter by race ID',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of teams',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object')),
                    ]
                )
            ),
        ]
    )]
    public function indexApi(Request $request): JsonResponse
    {
        $perPage = min($request->get('per_page', 15), 100);

        $query = Team::with(['race', 'captain', 'participants'])
            ->withCount('participants');

        if ($request->filled('race_id')) {
            $query->where('race_id', $request->race_id);
        }

        $teams = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($teams);
    }

    /**
     * Get a single team (API)
     */
    #[OA\Get(
        path: '/api/v1/teams/{id}',
        summary: 'Get a specific team',
        tags: ['Teams'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Team ID',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Team details',
                content: new OA\JsonContent(type: 'object')
            ),
            new OA\Response(
                response: 404,
                description: 'Team not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Team not found'),
                    ]
                )
            ),
        ]
    )]
    public function showApi(string $id): JsonResponse
    {
        $team = Team::with(['race.raid', 'race', 'captain', 'participants'])->find($id);

        if (! $team) {
            return response()->json(['message' => 'Team not found'], 404);
        }

        return response()->json($team);
    }

    /**
     * Create a new team (API)
     */
    #[OA\Post(
        path: '/api/v1/teams',
        summary: 'Create a new team',
        security: [['sanctum' => []]],
        tags: ['Teams'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['race_id', 'team_name'],
                properties: [
                    new OA\Property(property: 'race_id', type: 'integer', example: 1),
                    new OA\Property(property: 'team_name', type: 'string', example: 'Les Aventuriers'),
                    new OA\Property(
                        property: 'participants',
                        type: 'array',
                        items: new OA\Items(type: 'string', example: 'USR001'),
                        description: 'Array of user IDs to add as participants'
                    ),
                    new OA\Property(
                        property: 'pps',
                        type: 'object',
                        description: 'Object with user_id as key and PPS number as value',
                        example: ['USR001' => 'PABC123EFG4']
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Team created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Team created successfully'),
                        new OA\Property(property: 'team', type: 'object'),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                    ]
                )
            ),
        ]
    )]
    public function storeApi(CreateTeamRequest $request): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $race = Race::with('raid')->findOrFail($request->race_id);

        // Check if the raid registration deadline has passed
        if ($race->raid->raid_end_insc && now()->isAfter($race->raid->raid_end_insc)) {
            return response()->json([
                'message' => 'Registrations for this raid are closed. Team creation impossible.',
            ], 422);
        }

        // Check maximum number of teams
        if ($race->race_max_team !== null) {
            $currentTeamsCount = Team::where('race_id', $race->race_id)->count();

            if ($currentTeamsCount >= $race->race_max_team) {
                return response()->json([
                    'message' => "Maximum number of teams ({$race->race_max_team}) for this race has been reached.",
                ], 422);
            }
        }

        // Check for schedule conflicts and existing participants
        $participants = $request->input('participants', []);
        $membersWithConflicts = [];
        $membersAlreadyParticipant = [];

        // Check if the race requires a license (chip required or competition)
        $requiresLicense = $race->race_puce == 1 || $race->race_id_vik_allocate == 1;
        $nonLicensedMembers = [];

        foreach ($participants as $userId) {
            $user = User::find($userId);
            if ($user) {
                if ($user->isParticipantInRace($race->race_id)) {
                    $membersAlreadyParticipant[] = "{$user->user_firstname} {$user->user_name}";
                }

                // Check if unlicensed when the race requires a license
                if ($requiresLicense && ! $user->hasLicence()) {
                    $reason = $race->race_puce == 1 ? 'chip required' : 'competition';
                    $nonLicensedMembers[] = "{$user->user_firstname} {$user->user_name} ({$reason})";
                }

                $scheduleCheck = $user->hasScheduleConflict($race);
                if ($scheduleCheck['hasConflict']) {
                    $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                        ->map(fn ($r) => "{$r->race_name}")
                        ->join(', ');
                    $membersWithConflicts[] = "{$user->user_firstname} {$user->user_name} (conflicts with: {$conflictingRaceNames})";
                }
            }
        }

        if (! empty($membersAlreadyParticipant)) {
            return response()->json([
                'message' => 'The following members are already registered as participants in this race: '.implode(', ', $membersAlreadyParticipant),
            ], 422);
        }

        if (! empty($nonLicensedMembers)) {
            $raceTypeMessage = $race->race_puce == 1 ? 'requires a chip' : 'is a competition';

            return response()->json([
                'message' => 'This race '.$raceTypeMessage.' and only licensed members can participate. The following members are not licensed: '.implode(', ', $nonLicensedMembers),
            ], 422);
        }

        if (! empty($membersWithConflicts)) {
            return response()->json([
                'message' => 'The following members have schedule conflicts: '.implode('; ', $membersWithConflicts),
            ], 422);
        }

        // Note: Age rule verification with major-minor links will be done after team creation

        DB::beginTransaction();

        try {
            $teamId = Team::max('team_id') + 1;

            $team = Team::create([
                'team_id' => $teamId,
                'race_id' => $request->race_id,
                'user_id' => Auth::id(),
                'team_name' => $request->team_name,
                'team_image' => null,
                'team_bib_number' => $teamId,
                'team_is_paid' => 0.00,
                'team_total_time' => null,
                'team_total_point' => null,
            ]);

            // Add all participants and update their PPS if necessary
            $ppsNumbers = $request->input('pps', []);

            foreach ($participants as $userId) {
                DB::table('vik_participates_in')->insert([
                    'team_id' => $team->team_id,
                    'user_id' => $userId,
                    'responsible_user_id' => null, // To be defined later
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (isset($ppsNumbers[$userId]) && ! empty($ppsNumbers[$userId])) {
                    User::where('user_id', $userId)->update([
                        'user_medical_doc_path' => $ppsNumbers[$userId],
                    ]);
                }
            }

            DB::commit();

            $team->load(['race', 'captain', 'participants']);

            return response()->json([
                'message' => 'Team created successfully',
                'team' => $team,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error creating team',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add a member to a team (API)
     */
    #[OA\Post(
        path: '/api/v1/teams/{id}/members',
        summary: 'Add a member to a team',
        security: [['sanctum' => []]],
        tags: ['Teams'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Team ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: '1')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['user_id'],
                properties: [
                    new OA\Property(property: 'user_id', type: 'string', example: 'USR001'),
                    new OA\Property(property: 'pps', type: 'string', nullable: true, example: 'PABC123EFG4'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Member added successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Member added successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden - only team captain can add members',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                    ]
                )
            ),
        ]
    )]
    public function addMemberApi(Request $request, string $teamId): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $team = Team::with('race.raid')->findOrFail($teamId);

        if ($team->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the team captain can add members'], 403);
        }

        // Check if the raid registration deadline has passed
        if ($team->race->raid->raid_end_insc && now()->isAfter($team->race->raid->raid_end_insc)) {
            return response()->json(['message' => 'Registrations for this raid are closed'], 422);
        }

        $request->validate([
            'user_id' => ['required', 'exists:vik_user,user_id'],
            'pps' => ['nullable', 'string', 'regex:/^P[A-Z]{3}\d{3}[A-Z]{3}\d$/'],
        ]);

        $userId = $request->user_id;
        $user = User::findOrFail($userId);

        // Verify that the user is not already in the team
        $alreadyMember = DB::table('vik_participates_in')
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyMember) {
            return response()->json(['message' => 'User is already a member of this team'], 422);
        }

        // Check if the race requires a license (chip required or competition)
        $requiresLicense = $team->race->race_puce == 1 || $team->race->race_id_vik_allocate == 1;
        if ($requiresLicense && ! $user->hasLicence()) {
            $raceTypeMessage = $team->race->race_puce == 1 ? 'requires a chip' : 'is a competition';

            return response()->json([
                'message' => "Cannot add this user. This race {$raceTypeMessage} and only licensed members can participate.",
            ], 422);
        }

        // Check for schedule conflicts
        $scheduleCheck = $user->hasScheduleConflict($team->race);
        if ($scheduleCheck['hasConflict']) {
            $conflictingRaceNames = $scheduleCheck['conflictingRaces']
                ->map(fn ($r) => $r->race_name)
                ->join(', ');

            return response()->json([
                'message' => "User has schedule conflicts with: {$conflictingRaceNames}",
            ], 422);
        }

        // Check participant limit
        if ($team->race->race_max_participant_team) {
            $currentMembersCount = DB::table('vik_participates_in')
                ->where('team_id', $teamId)
                ->count();

            if ($currentMembersCount >= $team->race->race_max_participant_team) {
                return response()->json([
                    'message' => "Maximum number of participants ({$team->race->race_max_participant_team}) for this team has been reached",
                ], 422);
            }
        }

        // The responsible major link can be defined later
        $newResponsible = $request->input('responsible_user_id');

        DB::beginTransaction();

        try {
            DB::table('vik_participates_in')->insert([
                'team_id' => $teamId,
                'user_id' => $userId,
                'responsible_user_id' => $newResponsible,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->pps && ! $user->hasLicence()) {
                $user->update([
                    'user_medical_doc_path' => $request->pps,
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'Member added successfully']);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error adding member',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
