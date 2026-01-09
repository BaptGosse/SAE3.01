<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

class RaceController extends Controller
{
    /**
     * Display the race creation form
     */
    public function create(Request $request)
    {
        $raidId = $request->query('raid_id');

        if (! $raidId) {
            abort(404, 'Aucun raid sélectionné.');

        }

        $raid = Raid::findOrFail($raidId);

        // Sécurité : Seul le responsable du raid ou un admin peut créer une course
        if (auth()->user()->user_id !== $raid->user_id && ! auth()->user()->isAdmin()) {
            abort(403, "Vous n'êtes pas autorisé à gérer ce raid.");
        }

        $membres = User::orderBy('user_name')->get();

        return view('race.create', compact('raid', 'membres'));
    }

    /**
     * Store a new race in the database
     */
    public function store(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'race_name' => 'required|string|max:100',
            'raid_id' => 'required|exists:vik_raid,raid_id',
            'user_id' => 'required|exists:vik_user,user_id', // Le responsable
            'race_type' => 'required',
            'race_difficulty' => 'required',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after_or_equal:race_start',
            'race_min_age' => 'required|integer|min:0',
            'race_limit_age' => 'required|integer|gte:race_min_age',
        ]);

        $data = $request->all();

        $data['race_min_participant'] = $data['race_min_participant'] ?? 1;
        $data['race_address'] = $data['race_address'] ?? 'Non spécifiée';
        $data['race_min_age'] = $data['race_min_age'] ?? 0;
        $data['race_limit_age'] = $data['race_limit_age'] ?? 99;

        $data['race_puce'] = $request->has('race_puce') ? 1 : 0;

        if (! isset($data['race_id_vik_allocate'])) {
            $data['race_id_vik_allocate'] = 1;
        }

        // 3. Création de la course
        Race::create($data);

        // 4. Attribution du rôle "Organisateur de course"
        $this->assignOrganizerRole($data['user_id']);

        return redirect()->route('raids.organizer')
            ->with('success', 'La course a été créée et le responsable a reçu ses droits !');
    }

    /**
     * Display the race edit form
     */
    public function edit($id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && ! auth()->user()->isAdmin()) {
            abort(403, 'Accès interdit.');
        }

        $raid = $race->raid;
        $membres = User::all();

        // CORRECTION ICI : 'race.edit' (singulier)
        return view('race.edit', compact('race', 'raid', 'membres'));
    }

    /**
     * Update an existing race
     */
    public function update(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && ! auth()->user()->isAdmin()) {
            abort(403, 'Accès interdit.');
        }

        // 1. Validation
        $request->validate([
            'race_name' => 'required|string|max:100',
            'user_id' => 'required|exists:vik_user,user_id',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after_or_equal:race_start',
        ]);

        $data = $request->all();

        // 2. Gestion de la case à cocher (obligatoire en update sinon ça repasse à 0)
        $data['race_puce'] = $request->has('race_puce') ? 1 : 0;

        // 3. Mise à jour
        $race->update($data);

        // 4. Attribution du rôle si le responsable change ou si on force la mise à jour
        if ($request->has('user_id')) {
            $this->assignOrganizerRole($request->user_id);
        }

        return redirect()->route('raids.organizer')
            ->with('success', 'La course a été modifiée avec succès.');
    }

    private function assignOrganizerRole($userId)
    {
        $role = DB::table('vik_role')
            ->where('role_name', 'Responsable Course')
            ->first();

        if (! $role) {
            return;
        }

        $exists = DB::table('vik_has')
            ->where('role_id', $role->role_id)
            ->where('user_id', $userId)
            ->exists();

        if (! $exists) {
            DB::table('vik_has')->insert([
                'role_id' => $role->role_id,
                'user_id' => $userId,
            ]);
        }
    }

    public function destroy($id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($race->teams()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cette course car elle contient des équipes.');
        }

        $race->delete();

        return redirect()->route('raids.organizer')
            ->with('success', 'La course a été supprimée avec succès.');
    }

    // ==================== API METHODS ====================

    /**
     * List all races (API)
     */
    #[OA\Get(
        path: '/api/v1/races',
        summary: 'List all races with pagination, filtering, and sorting',
        description: 'Retrieve a paginated list of all races in the system. Supports filtering by raid, difficulty level, and sorting options. Each race includes associated raid information and team count. Use this endpoint to display race catalogs, search interfaces, or race selection lists.',
        tags: ['Races'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Page number for pagination (starts at 1). Navigate through result pages to load additional races.',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1, default: 1, minimum: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                description: 'Number of races to return per page. Maximum value is 100 to prevent performance issues. Default is 15.',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 15, default: 15, minimum: 1, maximum: 100)
            ),
            new OA\Parameter(
                name: 'raid_id',
                in: 'query',
                description: 'Filter races by parent raid ID. Use this to show all races belonging to a specific raid event.',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
            new OA\Parameter(
                name: 'difficulty',
                in: 'query',
                description: 'Filter races by difficulty level. Only returns races matching the specified difficulty. Possible values: "Facile" (Easy - suitable for beginners), "Moyen" (Medium - intermediate level), "Difficile" (Hard - expert level required).',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['Facile', 'Moyen', 'Difficile'], example: 'Moyen')
            ),
            new OA\Parameter(
                name: 'sort',
                in: 'query',
                description: 'Sort races by specific field. Available options: "difficulty" (sorts by difficulty level: Facile, Moyen, Difficile), "date" (default - sorts by race_start descending), "name" (alphabetical by race_name).',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['difficulty', 'date', 'name'], example: 'difficulty')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful response with paginated race list. Returns races with complete details including raid information and team statistics.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            description: 'Array of race objects for the current page',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'race_id', type: 'integer', example: 1, description: 'Unique race identifier'),
                                    new OA\Property(property: 'raid_id', type: 'integer', example: 1, description: 'Parent raid identifier'),
                                    new OA\Property(property: 'race_id_vik_allocate', type: 'integer', example: 1, description: 'Race type: 1=Competition (license required), 2=Recreational/Hiking'),
                                    new OA\Property(property: 'user_id', type: 'string', example: 'USR001', nullable: true, description: 'Race organizer identifier'),
                                    new OA\Property(property: 'race_name', type: 'string', example: 'Expert Mountain Challenge', description: 'Race name/title'),
                                    new OA\Property(property: 'race_start', type: 'string', format: 'date-time', example: '2024-06-15T09:00:00.000000Z', description: 'Race start date and time (ISO 8601)'),
                                    new OA\Property(property: 'race_end', type: 'string', format: 'date-time', example: '2024-06-15T17:00:00.000000Z', description: 'Race end date and time (ISO 8601)'),
                                    new OA\Property(property: 'race_min_participant', type: 'integer', example: 2, nullable: true, description: 'Minimum participants per team'),
                                    new OA\Property(property: 'race_max_participant', type: 'integer', example: 50, nullable: true, description: 'Maximum total participants across all teams'),
                                    new OA\Property(property: 'race_difficulty', type: 'string', example: 'Difficile', enum: ['Facile', 'Moyen', 'Difficile'], nullable: true, description: 'Technical and physical difficulty level'),
                                    new OA\Property(property: 'race_licprice', type: 'number', format: 'float', example: 25.50, nullable: true, description: 'Registration price for licensed participants (euros)'),
                                    new OA\Property(property: 'race_address', type: 'string', example: 'Parking du Col de la Croix', nullable: true, description: 'Race starting point address'),
                                    new OA\Property(property: 'race_puce', type: 'integer', example: 1, description: 'Electronic chip requirement: 0=Not required, 1=Mandatory (licensed only)'),
                                    new OA\Property(property: 'race_min_age', type: 'integer', example: 16, nullable: true, description: 'Minimum age required to participate (years)'),
                                    new OA\Property(property: 'race_limit_age', type: 'integer', example: 70, nullable: true, description: 'Maximum age allowed to participate (years)'),
                                    new OA\Property(property: 'race_major_age', type: 'integer', example: 18, description: 'Age threshold for adult pricing'),
                                    new OA\Property(property: 'race_min_team', type: 'integer', example: 2, nullable: true, description: 'Minimum participants required per team'),
                                    new OA\Property(property: 'race_max_team', type: 'integer', example: 10, nullable: true, description: 'Maximum number of teams allowed'),
                                    new OA\Property(property: 'race_max_participant_team', type: 'integer', example: 5, nullable: true, description: 'Maximum participants per team'),
                                    new OA\Property(property: 'race_meal_price', type: 'number', format: 'float', example: 15.00, nullable: true, description: 'Optional post-race meal price (euros)'),
                                    new OA\Property(property: 'race_type', type: 'string', example: 'Team', nullable: true, description: 'Race format (Solo, Duo, Team, Relay, etc.)'),
                                    new OA\Property(property: 'race_price_minor', type: 'number', format: 'float', example: 10.00, nullable: true, description: 'Registration price for minors without license (euros)'),
                                    new OA\Property(property: 'race_price_adult', type: 'number', format: 'float', example: 20.00, nullable: true, description: 'Registration price for adults without license (euros)'),
                                    new OA\Property(property: 'teams_count', type: 'integer', example: 8, description: 'Number of teams currently registered for this race'),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00.000000Z', description: 'Race creation timestamp'),
                                    new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00.000000Z', description: 'Last modification timestamp'),
                                    new OA\Property(
                                        property: 'raid',
                                        type: 'object',
                                        description: 'Parent raid information (loaded via Eloquent relationship)',
                                        properties: [
                                            new OA\Property(property: 'raid_id', type: 'integer', example: 1),
                                            new OA\Property(property: 'raid_name', type: 'string', example: 'Mountain Raid 2024'),
                                            new OA\Property(property: 'raid_start', type: 'string', format: 'date-time', example: '2024-06-15T08:00:00.000000Z'),
                                            new OA\Property(property: 'raid_end', type: 'string', format: 'date-time', example: '2024-06-15T18:00:00.000000Z'),
                                            new OA\Property(property: 'raid_address', type: 'string', example: 'Parc National des Écrins'),
                                        ]
                                    ),
                                ]
                            )
                        ),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1, description: 'Current page number'),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15, description: 'Number of items per page'),
                        new OA\Property(property: 'total', type: 'integer', example: 42, description: 'Total number of races matching the filters'),
                        new OA\Property(property: 'last_page', type: 'integer', example: 3, description: 'Last available page number'),
                        new OA\Property(property: 'from', type: 'integer', example: 1, description: 'Index of first item on current page'),
                        new OA\Property(property: 'to', type: 'integer', example: 15, description: 'Index of last item on current page'),
                        new OA\Property(
                            property: 'links',
                            type: 'array',
                            description: 'Pagination navigation links',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'url', type: 'string', nullable: true, example: 'http://localhost:8000/api/v1/races?page=2'),
                                    new OA\Property(property: 'label', type: 'string', example: '2'),
                                    new OA\Property(property: 'active', type: 'boolean', example: false),
                                ]
                            )
                        ),
                    ],
                    example: [
                        'data' => [
                            [
                                'race_id' => 1,
                                'raid_id' => 1,
                                'race_id_vik_allocate' => 1,
                                'user_id' => 'USR001',
                                'race_name' => 'Expert Mountain Challenge',
                                'race_start' => '2024-06-15T09:00:00.000000Z',
                                'race_end' => '2024-06-15T17:00:00.000000Z',
                                'race_min_participant' => 2,
                                'race_max_participant' => 50,
                                'race_difficulty' => 'Difficile',
                                'race_licprice' => 25.50,
                                'race_address' => 'Parking du Col de la Croix',
                                'race_puce' => 1,
                                'race_min_age' => 16,
                                'race_limit_age' => 70,
                                'race_major_age' => 18,
                                'race_min_team' => 2,
                                'race_max_team' => 10,
                                'race_max_participant_team' => 5,
                                'race_meal_price' => 15.00,
                                'race_type' => 'Team',
                                'race_price_minor' => 10.00,
                                'race_price_adult' => 20.00,
                                'teams_count' => 8,
                                'created_at' => '2024-01-15T10:30:00.000000Z',
                                'updated_at' => '2024-01-15T10:30:00.000000Z',
                                'raid' => [
                                    'raid_id' => 1,
                                    'raid_name' => 'Mountain Raid 2024',
                                    'raid_start' => '2024-06-15T08:00:00.000000Z',
                                    'raid_end' => '2024-06-15T18:00:00.000000Z',
                                    'raid_address' => 'Parc National des Écrins',
                                ],
                            ],
                            [
                                'race_id' => 2,
                                'raid_id' => 1,
                                'race_id_vik_allocate' => 2,
                                'user_id' => 'USR002',
                                'race_name' => 'Family Discovery Trail',
                                'race_start' => '2024-06-15T10:00:00.000000Z',
                                'race_end' => '2024-06-15T14:00:00.000000Z',
                                'race_min_participant' => 1,
                                'race_max_participant' => 100,
                                'race_difficulty' => 'Facile',
                                'race_licprice' => null,
                                'race_address' => 'Centre Ville - Place de la Mairie',
                                'race_puce' => 0,
                                'race_min_age' => 8,
                                'race_limit_age' => 99,
                                'race_major_age' => 18,
                                'race_min_team' => 1,
                                'race_max_team' => 30,
                                'race_max_participant_team' => 6,
                                'race_meal_price' => 12.00,
                                'race_type' => 'Family',
                                'race_price_minor' => 5.00,
                                'race_price_adult' => 12.00,
                                'teams_count' => 15,
                                'created_at' => '2024-01-16T14:20:00.000000Z',
                                'updated_at' => '2024-01-16T14:20:00.000000Z',
                                'raid' => [
                                    'raid_id' => 1,
                                    'raid_name' => 'Mountain Raid 2024',
                                    'raid_start' => '2024-06-15T08:00:00.000000Z',
                                    'raid_end' => '2024-06-15T18:00:00.000000Z',
                                    'raid_address' => 'Parc National des Écrins',
                                ],
                            ],
                        ],
                        'current_page' => 1,
                        'per_page' => 15,
                        'total' => 42,
                        'last_page' => 3,
                        'from' => 1,
                        'to' => 15,
                    ]
                )
            ),
        ]
    )]
    public function indexApi(Request $request): JsonResponse
    {
        $perPage = min($request->get('per_page', 15), 100);

        $query = Race::with(['raid'])->withCount('teams');

        if ($request->filled('raid_id')) {
            $query->where('raid_id', $request->raid_id);
        }

        if ($request->filled('difficulty')) {
            $query->where('race_difficulty', $request->difficulty);
        }

        // Sorting
        $sort = $request->get('sort', 'date');
        switch ($sort) {
            case 'difficulty':
                $query->orderByRaw("CASE
                    WHEN race_difficulty = 'Facile' THEN 1
                    WHEN race_difficulty = 'Moyen' THEN 2
                    WHEN race_difficulty = 'Difficile' THEN 3
                    ELSE 4
                END");
                break;
            case 'name':
                $query->orderBy('race_name', 'asc');
                break;
            case 'date':
            default:
                $query->orderBy('race_start', 'desc');
                break;
        }

        $races = $query->paginate($perPage);

        return response()->json($races);
    }

    /**
     * Get a single race (API)
     */
    #[OA\Get(
        path: '/api/v1/races/{id}',
        summary: 'Get detailed information about a specific race',
        description: 'Retrieve complete details for a single race including all pricing information, constraints, associated raid data, and registered teams. Use this endpoint when displaying race detail pages, registration forms, or race management interfaces.',
        tags: ['Races'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Unique race identifier (race_id). Must be a valid integer corresponding to an existing race in the system.',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful response with complete race details including parent raid information, all pricing fields, constraints (age, team size, participants), and list of registered teams with their current status.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'race_id', type: 'integer', example: 1, description: 'Unique race identifier'),
                        new OA\Property(property: 'raid_id', type: 'integer', example: 1, description: 'Parent raid identifier'),
                        new OA\Property(property: 'race_id_vik_allocate', type: 'integer', example: 1, description: 'Race type: 1=Competition (federal license required for all participants), 2=Recreational/Hiking (open to everyone)'),
                        new OA\Property(property: 'user_id', type: 'string', example: 'USR001', nullable: true, description: 'Identifier of the organizer responsible for this race. May differ from the main raid organizer'),
                        new OA\Property(property: 'race_name', type: 'string', example: 'Expert Mountain Challenge 25km', description: 'Complete race name clearly identifying level and characteristics'),
                        new OA\Property(property: 'race_start', type: 'string', format: 'date-time', example: '2024-06-15T09:00:00.000000Z', description: 'Race start date and time (ISO 8601 UTC format). Teams can start from this time'),
                        new OA\Property(property: 'race_end', type: 'string', format: 'date-time', example: '2024-06-15T17:00:00.000000Z', description: 'Race end date and time. Deadline for all teams to cross the finish line. Late teams may be disqualified'),
                        new OA\Property(property: 'race_min_participant', type: 'integer', example: 2, nullable: true, description: 'Minimum number of participants required per team. Used to validate team registration (e.g., duo race = 2)'),
                        new OA\Property(property: 'race_max_participant', type: 'integer', example: 50, nullable: true, description: 'Maximum total number of participants allowed across ALL teams. Limits total registrations for safety or capacity reasons'),
                        new OA\Property(property: 'race_difficulty', type: 'string', example: 'Difficile', enum: ['Facile', 'Moyen', 'Difficile'], nullable: true, description: 'Technical and physical difficulty level. Facile=Suitable for beginners, Moyen=Intermediate level, Difficile=Expert level required'),
                        new OA\Property(property: 'race_licprice', type: 'number', format: 'float', example: 25.50, nullable: true, description: 'Registration price for participants with federal orienteering license (euros). Usually discounted compared to non-licensed rates. If null, standard age-based pricing applies'),
                        new OA\Property(property: 'race_address', type: 'string', example: 'Parking du Col de la Croix, D526, 73450 Valloire', nullable: true, description: 'Precise location of race starting point. May differ from raid address if multiple races start from different locations'),
                        new OA\Property(property: 'race_puce', type: 'integer', example: 1, description: 'Electronic timing chip requirement: 0=Not mandatory (open to all), 1=Mandatory (only licensed participants with chips can register). Used for races with electronic timing systems'),
                        new OA\Property(property: 'race_min_age', type: 'integer', example: 16, nullable: true, description: 'Minimum age required to participate (completed years on race day). Calculated from user_birth_date. Restricts dangerous or difficult races to appropriate age groups'),
                        new OA\Property(property: 'race_limit_age', type: 'integer', example: 70, nullable: true, description: 'Maximum age allowed to participate (years). Beyond this age registration is refused. Used for races with significant physical constraints'),
                        new OA\Property(property: 'race_major_age', type: 'integer', example: 18, description: 'Age threshold determining adult vs minor pricing. Participants >= this age pay race_price_adult, those below pay race_price_minor. Can vary by race (some use 16, others 18)'),
                        new OA\Property(property: 'race_min_team', type: 'integer', example: 2, nullable: true, description: 'Minimum number of participants required per team for valid registration. Usually identical to race_min_participant. Used during team composition validation'),
                        new OA\Property(property: 'race_max_team', type: 'integer', example: 10, nullable: true, description: 'Maximum total number of teams allowed to register for this race. Limits team count for organization, safety, or course capacity reasons. Once reached, new registrations are refused'),
                        new OA\Property(property: 'race_max_participant_team', type: 'integer', example: 5, nullable: true, description: 'Maximum number of participants allowed in a single team. Defines race format: 1=Solo, 2=Duo, 3-5=Team, 5+=Large team. Teams exceeding this limit cannot register'),
                        new OA\Property(property: 'race_meal_price', type: 'number', format: 'float', example: 15.00, nullable: true, description: 'Optional post-race meal price offered to participants (euros). If null, no meal option available. Participants can add this during registration. Payment made on race day with team captain'),
                        new OA\Property(property: 'race_type', type: 'string', example: 'Team Endurance', nullable: true, description: 'Race format description indicating participation mode and style (Solo Sprint, Duo Adventure, Team Endurance, Family Discovery, Relay Competition, etc.). Helps quickly identify event nature'),
                        new OA\Property(property: 'race_price_minor', type: 'number', format: 'float', example: 10.00, nullable: true, description: 'Registration price for participants under race_major_age without federal license (euros). Usually reduced compared to adult rate. If participant has license, race_licprice applies instead'),
                        new OA\Property(property: 'race_price_adult', type: 'number', format: 'float', example: 20.00, nullable: true, description: 'Registration price for participants >= race_major_age without federal license (euros). Standard rate for adult non-licensed participants. Licensed participants pay race_licprice if defined'),
                        new OA\Property(property: 'teams_count', type: 'integer', example: 8, description: 'Current number of teams registered for this race. Useful to display "8/10 teams registered" information. Compare with race_max_team to check if race is full'),
                        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-01-15T10:30:00.000000Z', description: 'Timestamp when race was created in system (ISO 8601 UTC)'),
                        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2024-02-10T16:45:00.000000Z', description: 'Timestamp of last modification to race information (ISO 8601 UTC)'),
                        new OA\Property(
                            property: 'raid',
                            type: 'object',
                            description: 'Complete parent raid information (loaded via Eloquent with() relationship). Contains general event details, organizing club, and schedule',
                            properties: [
                                new OA\Property(property: 'raid_id', type: 'integer', example: 1),
                                new OA\Property(property: 'user_id', type: 'string', example: 'USR005'),
                                new OA\Property(property: 'club_id', type: 'integer', example: 1),
                                new OA\Property(property: 'raid_name', type: 'string', example: 'Mountain Raid 2024 - Alps Edition'),
                                new OA\Property(property: 'raid_start_insc', type: 'string', format: 'date-time', example: '2024-02-01T00:00:00.000000Z'),
                                new OA\Property(property: 'raid_end_insc', type: 'string', format: 'date-time', example: '2024-06-10T23:59:59.000000Z'),
                                new OA\Property(property: 'raid_start', type: 'string', format: 'date-time', example: '2024-06-15T08:00:00.000000Z'),
                                new OA\Property(property: 'raid_end', type: 'string', format: 'date-time', example: '2024-06-15T18:00:00.000000Z'),
                                new OA\Property(property: 'raid_address', type: 'string', example: 'Parc National des Écrins, Hautes-Alpes'),
                                new OA\Property(property: 'raid_image', type: 'string', nullable: true, example: 'raid_images/mountain_raid_2024.jpg'),
                            ]
                        ),
                        new OA\Property(
                            property: 'teams',
                            type: 'array',
                            description: 'List of all teams currently registered for this race (loaded via Eloquent with() relationship). Each team includes captain info and current status',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'team_id', type: 'integer', example: 101),
                                    new OA\Property(property: 'race_id', type: 'integer', example: 1),
                                    new OA\Property(property: 'user_id', type: 'string', example: 'USR010', description: 'Team captain user ID'),
                                    new OA\Property(property: 'team_name', type: 'string', example: 'Les Aventuriers du Sommet'),
                                    new OA\Property(property: 'team_bib_number', type: 'string', nullable: true, example: 'A42', description: 'Assigned bib number'),
                                    new OA\Property(property: 'team_has_paid', type: 'integer', example: 1, description: '0=Not paid, 1=Paid'),
                                    new OA\Property(property: 'team_total_time', type: 'integer', nullable: true, example: 7245, description: 'Finish time in seconds'),
                                    new OA\Property(property: 'team_total_point', type: 'integer', nullable: true, example: 150, description: 'Total points scored'),
                                ]
                            )
                        ),
                    ],
                    example: [
                        'race_id' => 1,
                        'raid_id' => 1,
                        'race_id_vik_allocate' => 1,
                        'user_id' => 'USR001',
                        'race_name' => 'Expert Mountain Challenge 25km',
                        'race_start' => '2024-06-15T09:00:00.000000Z',
                        'race_end' => '2024-06-15T17:00:00.000000Z',
                        'race_min_participant' => 2,
                        'race_max_participant' => 50,
                        'race_difficulty' => 'Difficile',
                        'race_licprice' => 25.50,
                        'race_address' => 'Parking du Col de la Croix, D526, 73450 Valloire',
                        'race_puce' => 1,
                        'race_min_age' => 16,
                        'race_limit_age' => 70,
                        'race_major_age' => 18,
                        'race_min_team' => 2,
                        'race_max_team' => 10,
                        'race_max_participant_team' => 5,
                        'race_meal_price' => 15.00,
                        'race_type' => 'Team Endurance',
                        'race_price_minor' => 10.00,
                        'race_price_adult' => 20.00,
                        'teams_count' => 8,
                        'created_at' => '2024-01-15T10:30:00.000000Z',
                        'updated_at' => '2024-02-10T16:45:00.000000Z',
                        'raid' => [
                            'raid_id' => 1,
                            'user_id' => 'USR005',
                            'club_id' => 1,
                            'raid_name' => 'Mountain Raid 2024 - Alps Edition',
                            'raid_start_insc' => '2024-02-01T00:00:00.000000Z',
                            'raid_end_insc' => '2024-06-10T23:59:59.000000Z',
                            'raid_start' => '2024-06-15T08:00:00.000000Z',
                            'raid_end' => '2024-06-15T18:00:00.000000Z',
                            'raid_address' => 'Parc National des Écrins, Hautes-Alpes',
                            'raid_image' => 'raid_images/mountain_raid_2024.jpg',
                        ],
                        'teams' => [
                            [
                                'team_id' => 101,
                                'race_id' => 1,
                                'user_id' => 'USR010',
                                'team_name' => 'Les Aventuriers du Sommet',
                                'team_bib_number' => 'A42',
                                'team_has_paid' => 1,
                                'team_total_time' => 7245,
                                'team_total_point' => 150,
                            ],
                            [
                                'team_id' => 102,
                                'race_id' => 1,
                                'user_id' => 'USR015',
                                'team_name' => 'Trail Runners Pro',
                                'team_bib_number' => 'A43',
                                'team_has_paid' => 0,
                                'team_total_time' => null,
                                'team_total_point' => null,
                            ],
                        ],
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Race not found. The specified race_id does not exist in the database or has been deleted.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Race not found', description: 'Error message indicating the race does not exist'),
                    ],
                    example: [
                        'message' => 'Race not found',
                    ]
                )
            ),
        ]
    )]
    public function showApi(int $id): JsonResponse
    {
        $race = Race::with(['raid', 'teams'])->withCount('teams')->find($id);

        if (! $race) {
            return response()->json(['message' => 'Race not found'], 404);
        }

        return response()->json($race);
    }

    /**
     * Create a new race (API)
     */
    #[OA\Post(
        path: '/api/v1/races',
        summary: 'Create a new race',
        security: [['sanctum' => []]],
        tags: ['Races'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['race_name', 'raid_id', 'race_difficulty', 'race_start', 'race_end'],
                properties: [
                    new OA\Property(property: 'race_name', type: 'string', example: 'Course Découverte'),
                    new OA\Property(property: 'raid_id', type: 'integer', example: 1),
                    new OA\Property(property: 'race_difficulty', type: 'string', enum: ['Facile', 'Moyen', 'Difficile']),
                    new OA\Property(property: 'race_start', type: 'string', format: 'date-time', example: '2024-06-15 09:00:00'),
                    new OA\Property(property: 'race_end', type: 'string', format: 'date-time', example: '2024-06-15 17:00:00'),
                    new OA\Property(property: 'race_address', type: 'string', nullable: true),
                    new OA\Property(property: 'race_min_participant', type: 'integer', example: 2),
                    new OA\Property(property: 'race_max_participant', type: 'integer', nullable: true),
                    new OA\Property(property: 'race_max_participant_team', type: 'integer', example: 4),
                    new OA\Property(property: 'race_max_team', type: 'integer', nullable: true),
                    new OA\Property(property: 'race_licprice', type: 'number', format: 'float', example: 15.50),
                    new OA\Property(property: 'race_min_age', type: 'integer', example: 18),
                    new OA\Property(property: 'race_limit_age', type: 'integer', example: 99),
                    new OA\Property(property: 'race_puce', type: 'boolean', example: false),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Race created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Race created successfully'),
                        new OA\Property(property: 'race', type: 'object'),
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                    ]
                )
            ),
        ]
    )]
    public function storeApi(Request $request): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $validated = $request->validate([
            'race_name' => 'required|string|max:100',
            'raid_id' => 'required|exists:vik_raid,raid_id',
            'race_id_vik_allocate' => 'required|exists:vik_race_type,race_id',
            'race_difficulty' => 'required|in:Facile,Moyen,Difficile',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after:race_start',
            'race_address' => 'nullable|string|max:255',
            'race_min_participant' => 'nullable|integer|min:1',
            'race_max_participant' => 'nullable|integer',
            'race_max_participant_team' => 'nullable|integer',
            'race_max_team' => 'nullable|integer',
            'race_licprice' => 'nullable|numeric',
            'race_min_age' => 'nullable|integer|min:0',
            'race_limit_age' => 'nullable|integer',
            'race_major_age' => 'nullable|integer|min:0',
            'race_puce' => 'nullable|boolean',
        ]);

        $raid = Raid::findOrFail($validated['raid_id']);

        if (Auth::user()->user_id !== $raid->user_id && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the raid organizer can create races'], 403);
        }

        $validated['user_id'] = Auth::id();
        $validated['race_min_participant'] = $validated['race_min_participant'] ?? 1;
        $validated['race_address'] = $validated['race_address'] ?? 'Non spécifiée';
        $validated['race_min_age'] = $validated['race_min_age'] ?? 0;
        $validated['race_limit_age'] = $validated['race_limit_age'] ?? 99;
        $validated['race_major_age'] = $validated['race_major_age'] ?? 18;
        $validated['race_puce'] = $validated['race_puce'] ?? false ? 1 : 0;

        $race = Race::create($validated);

        $race->load(['raid']);

        return response()->json([
            'message' => 'Race created successfully',
            'race' => $race,
        ], 201);
    }

    /**
     * Update a race (API)
     */
    #[OA\Put(
        path: '/api/v1/races/{id}',
        summary: 'Update a race',
        security: [['sanctum' => []]],
        tags: ['Races'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Race ID',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'race_name', type: 'string'),
                    new OA\Property(property: 'race_difficulty', type: 'string', enum: ['Facile', 'Moyen', 'Difficile']),
                    new OA\Property(property: 'race_start', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'race_end', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'race_address', type: 'string', nullable: true),
                    new OA\Property(property: 'race_min_participant', type: 'integer'),
                    new OA\Property(property: 'race_max_participant', type: 'integer', nullable: true),
                    new OA\Property(property: 'race_max_participant_team', type: 'integer'),
                    new OA\Property(property: 'race_max_team', type: 'integer', nullable: true),
                    new OA\Property(property: 'race_licprice', type: 'number', format: 'float'),
                    new OA\Property(property: 'race_min_age', type: 'integer'),
                    new OA\Property(property: 'race_limit_age', type: 'integer'),
                    new OA\Property(property: 'race_puce', type: 'boolean'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Race updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Race updated successfully'),
                        new OA\Property(property: 'race', type: 'object'),
                    ]
                )
            ),
        ]
    )]
    public function updateApi(Request $request, int $id): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $race = Race::findOrFail($id);

        if (Auth::user()->user_id !== $race->raid->user_id && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the raid organizer can update this race'], 403);
        }

        $validated = $request->validate([
            'race_name' => 'sometimes|string|max:100',
            'race_difficulty' => 'sometimes|in:Facile,Moyen,Difficile',
            'race_start' => 'sometimes|date',
            'race_end' => 'sometimes|date',
            'race_address' => 'nullable|string|max:255',
            'race_min_participant' => 'nullable|integer|min:1',
            'race_max_participant' => 'nullable|integer',
            'race_max_participant_team' => 'nullable|integer',
            'race_max_team' => 'nullable|integer',
            'race_licprice' => 'nullable|numeric',
            'race_min_age' => 'nullable|integer|min:0',
            'race_limit_age' => 'nullable|integer',
            'race_puce' => 'nullable|boolean',
        ]);

        if (isset($validated['race_puce'])) {
            $validated['race_puce'] = $validated['race_puce'] ? 1 : 0;
        }

        $race->update($validated);

        $race->load(['raid']);

        return response()->json([
            'message' => 'Race updated successfully',
            'race' => $race,
        ]);
    }

    /**
     * Delete a race (API)
     */
    #[OA\Delete(
        path: '/api/v1/races/{id}',
        summary: 'Delete a race',
        security: [['sanctum' => []]],
        tags: ['Races'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Race ID',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Race deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Race deleted successfully'),
                    ]
                )
            ),
        ]
    )]
    public function destroyApi(int $id): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $race = Race::findOrFail($id);

        if (Auth::user()->user_id !== $race->raid->user_id && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the raid organizer can delete this race'], 403);
        }

        if ($race->teams()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete this race because it contains teams',
            ], 422);
        }

        $race->delete();

        return response()->json(['message' => 'Race deleted successfully']);
    }
}
