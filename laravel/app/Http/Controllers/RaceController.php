<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class RaceController extends Controller
{
    /**
     * Affiche le formulaire de création
     */
    public function create(Request $request) 
    {
        $raidId = $request->query('raid_id');

        if (!$raidId) {
            abort(404, "Aucun raid sélectionné.");

        }

        $raid = Raid::findOrFail($raidId);

        // Sécurité : Seul le responsable du raid ou un admin peut créer une course
        if (auth()->user()->user_id !== $raid->user_id && !auth()->user()->isAdmin()) {
            abort(403, "Vous n'êtes pas autorisé à gérer ce raid.");
        }

        $membres = User::orderBy('user_name')->get();
        
        return view('race.create', compact('raid', 'membres'));
    }

    /**
     * Enregistre la nouvelle course dans la BDD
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
     * Affiche le formulaire de modification
     */
    public function edit($id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && !auth()->user()->isAdmin()) {
            abort(403, "Accès interdit.");
        }

        $raid = $race->raid;
        $membres = User::all();

        // CORRECTION ICI : 'race.edit' (singulier)
        return view('race.edit', compact('race', 'raid', 'membres'));
    }

    /**
     * Met à jour la course existante
     */
    public function update(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && !auth()->user()->isAdmin()) {
            abort(403, "Accès interdit.");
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

        if (!$role) {
            return;
        }

        $exists = DB::table('vik_has')
            ->where('role_id', $role->role_id)
            ->where('user_id', $userId)
            ->exists();

        if (!$exists) {
            DB::table('vik_has')->insert([
                'role_id' => $role->role_id,
                'user_id' => $userId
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
        summary: 'Get all races',
        tags: ['Races'],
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
                name: 'raid_id',
                in: 'query',
                description: 'Filter by raid ID',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
            new OA\Parameter(
                name: 'difficulty',
                in: 'query',
                description: 'Filter by difficulty',
                required: false,
                schema: new OA\Schema(type: 'string', enum: ['Facile', 'Moyen', 'Difficile'])
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of races',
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

        $query = Race::with(['raid'])->withCount('teams');

        if ($request->filled('raid_id')) {
            $query->where('raid_id', $request->raid_id);
        }

        if ($request->filled('difficulty')) {
            $query->where('race_difficulty', $request->difficulty);
        }

        $races = $query->orderBy('race_start', 'desc')->paginate($perPage);

        return response()->json($races);
    }

    /**
     * Get a single race (API)
     */
    #[OA\Get(
        path: '/api/v1/races/{id}',
        summary: 'Get a specific race',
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
                description: 'Race details',
                content: new OA\JsonContent(type: 'object')
            ),
            new OA\Response(
                response: 404,
                description: 'Race not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Race not found'),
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
        $validated['race_puce'] = $validated['race_puce'] ?? false ? 1 : 0;
        $validated['race_id_vik_allocate'] = 1;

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
