<?php

namespace App\Http\Controllers;

use App\Models\Club;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use OpenApi\Attributes as OA;

class ClubController extends Controller
{
    /**
     * Display a listing of clubs.
     */
    public function index(): View
    {
        $clubs = Club::with(['owner'])
            ->withCount('members')
            ->orderBy('club_name')
            ->get();

        return view('clubs.index', compact('clubs'));
    }

    /**
     * Show the form for creating a new club.
     */
    public function create(): View
    {
        return view('clubs.create');
    }

    /**
     * Store a newly created club.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Only admins can create clubs');
        }

        $validated = $request->validate([
            'responsible_id' => 'required|exists:vik_user,user_id',
            'license_number' => 'required|integer',
            'club_name' => 'required|string|max:255',
            'club_address' => 'required|string|max:255',
            'club_postal_code' => 'required|string|max:20',
        ]);

        DB::beginTransaction();

        try {
            $clubId = Club::max('club_id') ? Club::max('club_id') + 1 : 1;

            $club = Club::create([
                'club_id' => $clubId,
                'user_id' => $validated['responsible_id'],
                'club_name' => $validated['club_name'],
                'club_address' => $validated['club_address'],
                'club_postal_code' => $validated['club_postal_code'],
            ]);

            // Ajouter le responsable comme membre licencié avec validated_status = 1
            $club->members()->attach($validated['responsible_id'], [
                'memb_license_number' => $validated['license_number'],
                'validated_status' => 1,
            ]);

            // Ajouter le rôle de responsable de club (role_id = 2) si pas déjà présent
            $responsible = \App\Models\User::find($validated['responsible_id']);
            if ($responsible && ! $responsible->hasRole(2)) {
                $responsible->roles()->attach(2);
            }

            DB::commit();

            return redirect()->route('admin.dashboard')
                ->with('status', 'Club créé avec succès. Le responsable a été automatiquement ajouté comme membre licencié.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Erreur lors de la création du club : '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified club.
     */
    public function show(string $id): View
    {
        $club = Club::with(['owner', 'members'])
            ->withCount('members')
            ->findOrFail($id);

        return view('clubs.show', compact('club'));
    }

    /**
     * Show the form for editing the specified club.
     */
    public function edit(string $id): View
    {
        $club = Club::findOrFail($id);

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            abort(403, 'Only the club owner can edit this club');
        }

        return view('clubs.edit', compact('club'));
    }

    /**
     * Update the specified club.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $club = Club::findOrFail($id);

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            abort(403, 'Only the club owner can update this club');
        }

        $validated = $request->validate([
            'club_name' => 'required|string|max:255',
            'club_address' => 'required|string|max:255',
            'club_postal_code' => 'required|string|max:20',
        ]);

        $club->update($validated);

        return redirect()->route('clubs.index')
            ->with('success', 'Club updated successfully');
    }

    /**
     * Remove the specified club.
     */
    public function destroy(string $id): RedirectResponse
    {
        $club = Club::findOrFail($id);

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            abort(403, 'Only the club owner can delete this club');
        }

        $club->delete();

        return redirect()->route('clubs.index')
            ->with('success', 'Club deleted successfully');
    }

    // ==================== API METHODS ====================

    /**
     * List all clubs (API)
     */
    #[OA\Get(
        path: '/api/v1/clubs',
        summary: 'Get all clubs',
        tags: ['Clubs'],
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
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of clubs',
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

        $clubs = Club::with(['owner'])
            ->withCount('members')
            ->orderBy('club_name')
            ->paginate($perPage);

        return response()->json($clubs);
    }

    /**
     * Get a single club (API)
     */
    #[OA\Get(
        path: '/api/v1/clubs/{id}',
        summary: 'Get a specific club',
        tags: ['Clubs'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Club ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'CLB001')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Club details',
                content: new OA\JsonContent(type: 'object')
            ),
            new OA\Response(
                response: 404,
                description: 'Club not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Club not found'),
                    ]
                )
            ),
        ]
    )]
    public function showApi(string $id): JsonResponse
    {
        $club = Club::with(['owner', 'members'])
            ->withCount('members')
            ->find($id);

        if (! $club) {
            return response()->json(['message' => 'Club not found'], 404);
        }

        return response()->json($club);
    }

    /**
     * Create a new club (API)
     */
    #[OA\Post(
        path: '/api/v1/clubs',
        summary: 'Create a new club',
        security: [['sanctum' => []]],
        tags: ['Clubs'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['club_name', 'club_address', 'club_postal_code'],
                properties: [
                    new OA\Property(property: 'club_name', type: 'string', example: 'Club Aventure', maxLength: 255),
                    new OA\Property(property: 'club_address', type: 'string', example: '123 Rue du Sport', maxLength: 255),
                    new OA\Property(property: 'club_postal_code', type: 'string', example: '75001', maxLength: 20),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Club created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Club created successfully'),
                        new OA\Property(property: 'club', type: 'object'),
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

        if (! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only admins can create clubs'], 403);
        }

        $validated = $request->validate([
            'responsible_id' => 'required|exists:vik_user,user_id',
            'license_number' => 'required|integer',
            'club_name' => 'required|string|max:255',
            'club_address' => 'required|string|max:255',
            'club_postal_code' => 'required|string|max:20',
        ]);

        DB::beginTransaction();

        try {
            $clubId = Club::max('club_id') ? Club::max('club_id') + 1 : 1;

            $club = Club::create([
                'club_id' => $clubId,
                'user_id' => $validated['responsible_id'],
                'club_name' => $validated['club_name'],
                'club_address' => $validated['club_address'],
                'club_postal_code' => $validated['club_postal_code'],
            ]);

            // Ajouter le responsable comme membre licencié avec validated_status = 1
            $club->members()->attach($validated['responsible_id'], [
                'memb_license_number' => $validated['license_number'],
                'validated_status' => 1,
            ]);

            // Ajouter le rôle de responsable de club (role_id = 2) si pas déjà présent
            $responsible = \App\Models\User::find($validated['responsible_id']);
            if ($responsible && ! $responsible->hasRole(2)) {
                $responsible->roles()->attach(2);
            }

            DB::commit();

            $club->load(['owner']);

            return response()->json([
                'message' => 'Club created successfully. The manager has been automatically added as a licensed member.',
                'club' => $club,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error creating club',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a club (API)
     */
    #[OA\Put(
        path: '/api/v1/clubs/{id}',
        summary: 'Update a club',
        security: [['sanctum' => []]],
        tags: ['Clubs'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Club ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'CLB001')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'club_name', type: 'string'),
                    new OA\Property(property: 'club_address', type: 'string'),
                    new OA\Property(property: 'club_postal_code', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Club updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Club updated successfully'),
                        new OA\Property(property: 'club', type: 'object'),
                    ]
                )
            ),
        ]
    )]
    public function updateApi(Request $request, string $id): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $club = Club::find($id);

        if (! $club) {
            return response()->json(['message' => 'Club not found'], 404);
        }

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the club owner can update this club'], 403);
        }

        $validated = $request->validate([
            'club_name' => 'sometimes|string|max:255',
            'club_address' => 'sometimes|string|max:255',
            'club_postal_code' => 'sometimes|string|max:20',
        ]);

        $club->update($validated);

        $club->load(['owner']);

        return response()->json([
            'message' => 'Club updated successfully',
            'club' => $club,
        ]);
    }

    /**
     * Delete a club (API)
     */
    #[OA\Delete(
        path: '/api/v1/clubs/{id}',
        summary: 'Delete a club',
        security: [['sanctum' => []]],
        tags: ['Clubs'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Club ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'CLB001')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Club deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Club deleted successfully'),
                    ]
                )
            ),
        ]
    )]
    public function destroyApi(string $id): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $club = Club::find($id);

        if (! $club) {
            return response()->json(['message' => 'Club not found'], 404);
        }

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the club owner can delete this club'], 403);
        }

        $club->delete();

        return response()->json(['message' => 'Club deleted successfully']);
    }

    /**
     * Get club members (API)
     */
    #[OA\Get(
        path: '/api/v1/clubs/{id}/members',
        summary: 'Get club members',
        tags: ['Clubs'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Club ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'CLB001')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of club members',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(type: 'object')
                )
            ),
        ]
    )]
    public function membersApi(string $id): JsonResponse
    {
        $club = Club::find($id);

        if (! $club) {
            return response()->json(['message' => 'Club not found'], 404);
        }

        $members = $club->members()->get();

        return response()->json($members);
    }

    /**
     * Add a member to a club (API)
     */
    #[OA\Post(
        path: '/api/v1/clubs/{id}/members',
        summary: 'Add a member to a club',
        security: [['sanctum' => []]],
        tags: ['Clubs'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Club ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'CLB001')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['user_id', 'license_number'],
                properties: [
                    new OA\Property(property: 'user_id', type: 'string', example: 'USR001'),
                    new OA\Property(property: 'license_number', type: 'string', example: 'LIC123456'),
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
        ]
    )]
    public function addMemberApi(Request $request, string $id): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $club = Club::find($id);

        if (! $club) {
            return response()->json(['message' => 'Club not found'], 404);
        }

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the club owner can add members'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:vik_user,user_id',
            'license_number' => 'required|string|max:50',
        ]);

        $alreadyMember = $club->members()->where('vik_member.user_id', $validated['user_id'])->exists();

        if ($alreadyMember) {
            return response()->json(['message' => 'User is already a member of this club'], 422);
        }

        $club->members()->attach($validated['user_id'], [
            'memb_license_number' => $validated['license_number'],
        ]);

        return response()->json(['message' => 'Member added successfully']);
    }

    /**
     * Remove a member from a club (API)
     */
    #[OA\Delete(
        path: '/api/v1/clubs/{id}/members/{userId}',
        summary: 'Remove a member from a club',
        security: [['sanctum' => []]],
        tags: ['Clubs'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Club ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'CLB001')
            ),
            new OA\Parameter(
                name: 'userId',
                in: 'path',
                description: 'User ID',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'USR001')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Member removed successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Member removed successfully'),
                    ]
                )
            ),
        ]
    )]
    public function removeMemberApi(string $id, string $userId): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $club = Club::find($id);

        if (! $club) {
            return response()->json(['message' => 'Club not found'], 404);
        }

        if (! Auth::user()->ownsClub($club) && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only the club owner can remove members'], 403);
        }

        $club->members()->detach($userId);

        return response()->json(['message' => 'Member removed successfully']);
    }
}
