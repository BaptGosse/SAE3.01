<?php

namespace App\Http\Controllers;

use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use OpenApi\Attributes as OA;

class RaidController extends Controller
{
    /**
     * Display a listing of raids based on user roles.
     */
    public function index()
    {
        $user = Auth::user();

        // Check if the user has the required permissions (Club Manager, Raid Organizer, or Admin)
        if (! $user->isClubManager() && ! $user->isRaidOrganizer() && ! $user->isAdmin()) {
            abort(403, 'Accès réservé aux responsables ou organisateurs.');
        }

        $query = \App\Models\Raid::with(['club', 'races']);

        // If not admin, filter raids based on user's role and associations
        if (! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                if ($user->isRaidOrganizer()) {
                    $q->orWhere('user_id', $user->user_id);
                }
                if ($user->isClubManager()) {
                    $myClubIds = $user->ownedClubs->pluck('club_id');
                    $q->orWhereIn('club_id', $myClubIds);
                }
            });
        }

        $raids = $query->orderBy('raid_start', 'desc')->get();

        return view('raids.index', compact('raids'));
    }

    /**
     * Show the form for creating a new raid.
     */
    public function create(): View
    {
        if (! Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        $clubs = Auth::user()->ownedClubs;

        // Ensure the user manages at least one club
        if ($clubs->isEmpty()) {
            return redirect()->route('home')
                ->with('error', 'Vous devez d\'abord créer un club pour organiser un raid.');
        }

        $club = $clubs->first();

        return view('raids.create', compact('clubs', 'club'));
    }

    /**
     * Store a newly created raid in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        // Validate the request data
        $validated = $request->validate([
            'raid_name' => ['required', 'string', 'max:32'],
            'organizer_id' => ['nullable', 'exists:vik_user,user_id'],
            'organizer_email' => ['nullable', 'email', 'required_without:organizer_id'],
            'organizer_firstname' => ['nullable', 'string', 'required_with:organizer_email'],
            'organizer_lastname' => ['nullable', 'string', 'required_with:organizer_email'],
            'raid_start_insc' => ['required', 'date', 'before:raid_end_insc'],
            'raid_end_insc' => ['required', 'date', 'before:raid_start'],
            'raid_start' => ['required', 'date', 'before:raid_end'],
            'raid_end' => ['required', 'date', 'after:raid_start'],
            'raid_address' => ['nullable', 'string', 'max:64'],
            'raid_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
        ], [
            'raid_name.required' => 'Le nom du raid est obligatoire.',
            'raid_name.max' => 'Le nom du raid ne peut pas dépasser 32 caractères.',
            'organizer_id.exists' => 'Le responsable sélectionné n\'existe pas.',
            'organizer_email.email' => 'L\'email doit être valide.',
            'organizer_email.required_without' => 'Vous devez sélectionner un responsable ou entrer un email.',
            'organizer_firstname.required_with' => 'Le prénom est obligatoire si vous entrez un email.',
            'organizer_lastname.required_with' => 'Le nom est obligatoire si vous entrez un email.',
            'raid_start_insc.required' => 'La date de début d\'inscription est obligatoire.',
            'raid_start_insc.before' => 'La date de début d\'inscription doit être avant la date de fin.',
            'raid_end_insc.required' => 'La date de fin d\'inscription est obligatoire.',
            'raid_end_insc.before' => 'La date de fin d\'inscription doit être avant le début du raid.',
            'raid_start.required' => 'La date de début du raid est obligatoire.',
            'raid_start.before' => 'La date de début doit être avant la date de fin du raid.',
            'raid_end.required' => 'La date de fin du raid est obligatoire.',
            'raid_end.after' => 'La date de fin doit être après la date de début du raid.',
            'raid_address.max' => 'L\'adresse ne peut pas dépasser 64 caractères.',
            'raid_image.image' => 'Le fichier doit être une image.',
            'raid_image.mimes' => 'L\'image doit être au format: jpeg, jpg, png, gif ou webp.',
            'raid_image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
        ]);

        $club = Auth::user()->ownedClubs->first();

        if (! $club) {
            return redirect()->route('raids.create')
                ->with('error', 'Vous devez d\'abord créer un club pour organiser un raid.');
        }

        // Handle raid image upload
        $imagePath = null;
        if ($request->hasFile('raid_image')) {
            $file = $request->file('raid_image');
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/raids'), $filename);
            $imagePath = $filename;
        }

        $organizerId = $validated['organizer_id'] ?? Auth::id();

        // Create the raid record
        $raid = Raid::create([
            'user_id' => $organizerId,
            'club_id' => $club->club_id,
            'raid_name' => $validated['raid_name'],
            'raid_start_insc' => $validated['raid_start_insc'],
            'raid_end_insc' => $validated['raid_end_insc'],
            'raid_start' => $validated['raid_start'],
            'raid_end' => $validated['raid_end'],
            'raid_address' => $validated['raid_address'],
            'raid_image' => $imagePath,
        ]);

        // Assign the "Raid Organizer" role (role_id = 3) to the designated organizer
        $organizer = User::find($organizerId);
        if ($organizer && ! $organizer->hasRole(3)) {
            $organizer->roles()->attach(3);
        }

        // Send an invitation email if an external organizer was specified by email
        if (! $validated['organizer_id'] && $validated['organizer_email']) {
            Mail::to($validated['organizer_email'])->send(
                new \App\Mail\RaidOrganizerInvitation(
                    $raid,
                    [
                        'firstname' => $validated['organizer_firstname'],
                        'lastname' => $validated['organizer_lastname'],
                        'email' => $validated['organizer_email'],
                    ],
                    Auth::user()
                )
            );

            return redirect()->route('raids.index')
                ->with('success', 'Le raid a été créé avec succès ! Une invitation a été envoyée à '.$validated['organizer_email'].'.');
        }

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été créé avec succès !');
    }

    /**
     * Show the form for editing the specified raid.
     */
    public function edit(Raid $raid): View
    {
        $clubIds = Auth::user()->ownedClubs->pluck('club_id');

        // Authorization check: User must own the club associated with the raid
        if (! $clubIds->contains($raid->club_id)) {
            abort(403, 'Vous ne pouvez modifier que les raids de vos clubs.');
        }

        $clubs = Auth::user()->ownedClubs;
        $club = $raid->club;

        return view('raids.edit', compact('raid', 'clubs', 'club'));
    }

    /**
     * Update the specified raid in storage.
     */
    public function update(Request $request, Raid $raid): RedirectResponse
    {
        $clubIds = Auth::user()->ownedClubs->pluck('club_id');

        // Authorization check
        if (! $clubIds->contains($raid->club_id)) {
            abort(403, 'Vous ne pouvez modifier que les raids de vos clubs.');
        }

        // Validate update data
        $validated = $request->validate([
            'raid_name' => ['required', 'string', 'max:32'],
            'organizer_id' => ['nullable', 'exists:vik_user,user_id'],
            'organizer_email' => ['nullable', 'email', 'required_without:organizer_id'],
            'organizer_firstname' => ['nullable', 'string', 'required_with:organizer_email'],
            'organizer_lastname' => ['nullable', 'string', 'required_with:organizer_email'],
            'raid_start_insc' => ['required', 'date', 'before:raid_end_insc'],
            'raid_end_insc' => ['required', 'date', 'before:raid_start'],
            'raid_start' => ['required', 'date', 'before:raid_end'],
            'raid_end' => ['required', 'date', 'after:raid_start'],
            'raid_address' => ['nullable', 'string', 'max:64'],
            'raid_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'raid_name.required' => 'Le nom du raid est obligatoire.',
            'raid_name.max' => 'Le nom du raid ne peut pas dépasser 32 caractères.',
            'organizer_id.exists' => 'Le responsable sélectionné n\'existe pas.',
            'organizer_email.email' => 'L\'email doit être valide.',
            'organizer_email.required_without' => 'Vous devez sélectionner un responsable ou entrer un email.',
            'organizer_firstname.required_with' => 'Le prénom est obligatoire si vous entrez un email.',
            'organizer_lastname.required_with' => 'Le nom est obligatoire si vous entrez un email.',
            'raid_start_insc.required' => 'La date de début d\'inscription est obligatoire.',
            'raid_start_insc.before' => 'La date de début d\'inscription doit être avant la date de fin.',
            'raid_end_insc.required' => 'La date de fin d\'inscription est obligatoire.',
            'raid_end_insc.before' => 'La date de fin d\'inscription doit être avant le début du raid.',
            'raid_start.required' => 'La date de début du raid est obligatoire.',
            'raid_start.before' => 'La date de début doit être avant la date de fin du raid.',
            'raid_end.required' => 'La date de fin du raid est obligatoire.',
            'raid_end.after' => 'La date de fin doit être après la date de début du raid.',
            'raid_address.max' => 'L\'adresse ne peut pas dépasser 64 caractères.',
            'raid_image.image' => 'Le fichier doit être une image.',
            'raid_image.mimes' => 'L\'image doit être au format: jpeg, jpg, png, gif ou webp.',
            'raid_image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
        ]);

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image) {
            if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
                unlink(public_path('images/raids/'.$raid->raid_image));
            }
            $validated['raid_image'] = null;
        } elseif ($request->hasFile('raid_image')) {
            // Handle image replacement
            if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
                unlink(public_path('images/raids/'.$raid->raid_image));
            }

            $file = $request->file('raid_image');
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/raids'), $filename);
            $validated['raid_image'] = $filename;
        } else {
            unset($validated['raid_image']);
        }

        unset($validated['remove_image']);
        unset($validated['organizer_email']);
        unset($validated['organizer_firstname']);
        unset($validated['organizer_lastname']);

        if ($validated['organizer_id']) {
            $validated['user_id'] = $validated['organizer_id'];

            // Assign the "Raid Organizer" role (role_id = 3) to the new organizer
            $newOrganizer = User::find($validated['organizer_id']);
            if ($newOrganizer && ! $newOrganizer->hasRole(3)) {
                $newOrganizer->roles()->attach(3);
            }
        }
        unset($validated['organizer_id']);

        $raid->update($validated);

        // Send invitation email if organizer changed to an email address
        if (! $request->organizer_id && $request->organizer_email) {
            Mail::to($request->organizer_email)->send(
                new \App\Mail\RaidOrganizerInvitation(
                    $raid,
                    [
                        'firstname' => $request->organizer_firstname,
                        'lastname' => $request->organizer_lastname,
                        'email' => $request->organizer_email,
                    ],
                    Auth::user()
                )
            );

            return redirect()->route('raids.index')
                ->with('success', 'Le raid a été modifié avec succès ! Une invitation a été envoyée à '.$request->organizer_email.'.');
        }

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été modifié avec succès !');
    }

    /**
     * Remove the specified raid from storage.
     */
    public function destroy(Raid $raid): RedirectResponse
    {
        $clubIds = Auth::user()->ownedClubs->pluck('club_id');

        // Authorization check
        if (! $clubIds->contains($raid->club_id)) {
            abort(403, 'Vous ne pouvez supprimer que les raids de vos clubs.');
        }

        // Delete races and their dependencies
        foreach ($raid->races as $race) {
            // For each race, delete teams and their participants
            foreach ($race->teams as $team) {
                // Remove participants from the team (VIK_PARTICIPATES_IN table)
                $team->members()->detach();

                // Delete team image if it exists
                if ($team->team_image && file_exists(public_path('images/teams/'.$team->team_image))) {
                    unlink(public_path('images/teams/'.$team->team_image));
                }

                // Delete the team
                $team->delete();
            }

            // Delete price categories associated with the race
            $race->priceCategories()->delete();

            // Delete the race
            $race->delete();
        }

        // Delete the raid image if it exists
        if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
            unlink(public_path('images/raids/'.$raid->raid_image));
        }

        // Delete the raid record
        $raid->delete();

        return redirect()->route('raids.index')
            ->with('success', 'Le raid et toutes ses courses ont été supprimés avec succès.');
    }

    /**
     * Search for potential organizers (autocomplete).
     */
    public function searchOrganizers(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::query()
            ->where(function ($q) use ($query) {
                $q->where('user_firstname', 'LIKE', "%{$query}%")
                    ->orWhere('user_name', 'LIKE', "%{$query}%")
                    ->orWhere('user_email', 'LIKE', "%{$query}%");
            })
            ->select('user_id', 'user_firstname', 'user_name', 'user_email')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->user_id,
                    'name' => "{$user->user_firstname} {$user->user_name}",
                    'email' => $user->user_email,
                ];
            });

        return response()->json($users);
    }

    /**
     * Display statistics for a specific raid (Admin only).
     */
    public function stats($id)
    {
        $raid = \App\Models\Raid::with(['races.teams.user', 'races.teams.members'])->findOrFail($id);

        if (! auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('raid.stats', compact('raid'));
    }

    /**
     * Display a listing of raids for the organizer dashboard.
     */
    public function organizerIndex()
    {
        $user = Auth::user();

        if (! $user->isRaidOrganizer() && ! $user->isAdmin()) {
            abort(403, 'Accès réservé aux organisateurs de raid.');
        }

        $raids = \App\Models\Raid::where('user_id', $user->user_id)
            ->with(['club', 'races'])
            ->orderBy('raid_start', 'desc')
            ->get();

        return view('raids.organizer', compact('raids'));
    }

    // ==================== API METHODS ====================

    /**
     * List all raids (API)
     */
    #[OA\Get(
        path: '/api/v1/raids',
        summary: 'Get all raids',
        tags: ['Raids'],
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
                name: 'location',
                in: 'query',
                description: 'Filter by location',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'Paris')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of raids',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object')),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15),
                        new OA\Property(property: 'total', type: 'integer', example: 45),
                    ]
                )
            ),
        ]
    )]
    public function indexApi(Request $request): JsonResponse
    {
        // Set pagination limit
        $perPage = min($request->get('per_page', 15), 100);

        $query = Raid::with(['club', 'races'])
            ->withCount('races');

        // Filter by location
        if ($request->filled('location')) {
            $query->where('raid_address', 'like', '%'.$request->location.'%');
        }

        $raids = $query->orderBy('raid_start', 'desc')->paginate($perPage);

        return response()->json($raids);
    }

    /**
     * Get a single raid (API)
     */
    #[OA\Get(
        path: '/api/v1/raids/{id}',
        summary: 'Get a specific raid',
        tags: ['Raids'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Raid ID',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Raid details',
                content: new OA\JsonContent(type: 'object')
            ),
            new OA\Response(
                response: 404,
                description: 'Raid not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Raid not found'),
                    ]
                )
            ),
        ]
    )]
    public function showApi(int $id): JsonResponse
    {
        $raid = Raid::with(['club', 'races', 'organizer'])->find($id);

        if (! $raid) {
            return response()->json(['message' => 'Raid not found'], 404);
        }

        return response()->json($raid);
    }

    /**
     * Create a new raid (API)
     */
    #[OA\Post(
        path: '/api/v1/raids',
        summary: 'Create a new raid',
        security: [['sanctum' => []]],
        tags: ['Raids'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['raid_name', 'raid_start_insc', 'raid_end_insc', 'raid_start', 'raid_end', 'raid_contact_info'],
                properties: [
                    new OA\Property(property: 'raid_name', type: 'string', example: 'Raid Aventure 2024', maxLength: 32),
                    new OA\Property(property: 'raid_address', type: 'string', nullable: true, example: 'Paris', maxLength: 64),
                    new OA\Property(property: 'raid_start_insc', type: 'string', format: 'date-time', example: '2024-05-01 00:00:00'),
                    new OA\Property(property: 'raid_end_insc', type: 'string', format: 'date-time', example: '2024-06-10 23:59:59'),
                    new OA\Property(property: 'raid_start', type: 'string', format: 'date-time', example: '2024-06-15 08:00:00'),
                    new OA\Property(property: 'raid_end', type: 'string', format: 'date-time', example: '2024-06-15 18:00:00'),
                    new OA\Property(property: 'raid_contact_info', type: 'string', example: 'contact@raid.com', maxLength: 64),
                    new OA\Property(property: 'raid_website', type: 'string', nullable: true, example: 'https://raid.com', maxLength: 255),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Raid created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Raid created successfully'),
                        new OA\Property(property: 'raid', type: 'object'),
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Only club managers can create raids'),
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

        // Check role authorization
        if (! Auth::user()->isClubManager() && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Only club managers can create raids'], 403);
        }

        // Validate input
        $validated = $request->validate([
            'raid_name' => ['required', 'string', 'max:32'],
            'raid_start_insc' => ['required', 'date', 'before:raid_end_insc'],
            'raid_end_insc' => ['required', 'date', 'before:raid_start'],
            'raid_start' => ['required', 'date', 'before:raid_end'],
            'raid_end' => ['required', 'date', 'after:raid_start'],
            'raid_contact_info' => ['required', 'string', 'max:64'],
            'raid_website' => ['nullable', 'url', 'max:255'],
            'raid_address' => ['nullable', 'string', 'max:64'],
        ]);

        $club = Auth::user()->ownedClubs->first();

        if (! $club) {
            return response()->json(['message' => 'You must create a club first to organize a raid'], 400);
        }

        // Create raid
        $raid = Raid::create([
            'user_id' => Auth::id(),
            'club_id' => $club->club_id,
            'raid_name' => $validated['raid_name'],
            'raid_start_insc' => $validated['raid_start_insc'],
            'raid_end_insc' => $validated['raid_end_insc'],
            'raid_start' => $validated['raid_start'],
            'raid_end' => $validated['raid_end'],
            'raid_contact_info' => $validated['raid_contact_info'],
            'raid_website' => $validated['raid_website'] ?? null,
            'raid_address' => $validated['raid_address'] ?? null,
            'raid_image' => null,
        ]);

        $raid->load(['club', 'organizer']);

        return response()->json([
            'message' => 'Raid created successfully',
            'raid' => $raid,
        ], 201);
    }

    /**
     * Update a raid (API)
     */
    #[OA\Put(
        path: '/api/v1/raids/{id}',
        summary: 'Update a raid',
        security: [['sanctum' => []]],
        tags: ['Raids'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Raid ID',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'raid_name', type: 'string', example: 'Raid Aventure 2024'),
                    new OA\Property(property: 'raid_address', type: 'string', nullable: true, example: 'Paris'),
                    new OA\Property(property: 'raid_start_insc', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'raid_end_insc', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'raid_start', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'raid_end', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'raid_contact_info', type: 'string'),
                    new OA\Property(property: 'raid_website', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Raid updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Raid updated successfully'),
                        new OA\Property(property: 'raid', type: 'object'),
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'You can only modify raids from your clubs'),
                    ]
                )
            ),
        ]
    )]
    public function updateApi(Request $request, Raid $raid): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $clubIds = Auth::user()->ownedClubs->pluck('club_id');

        // Authorization check
        if (! $clubIds->contains($raid->club_id) && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'You can only modify raids from your clubs'], 403);
        }

        // Validate and update
        $validated = $request->validate([
            'raid_name' => ['sometimes', 'string', 'max:32'],
            'raid_start_insc' => ['sometimes', 'date'],
            'raid_end_insc' => ['sometimes', 'date'],
            'raid_start' => ['sometimes', 'date'],
            'raid_end' => ['sometimes', 'date'],
            'raid_contact_info' => ['sometimes', 'string', 'max:64'],
            'raid_website' => ['nullable', 'url', 'max:255'],
            'raid_address' => ['nullable', 'string', 'max:64'],
        ]);

        $raid->update($validated);

        $raid->load(['club', 'organizer']);

        return response()->json([
            'message' => 'Raid updated successfully',
            'raid' => $raid,
        ]);
    }

    /**
     * Delete a raid (API)
     */
    #[OA\Delete(
        path: '/api/v1/raids/{id}',
        summary: 'Delete a raid',
        security: [['sanctum' => []]],
        tags: ['Raids'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Raid ID',
                required: true,
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Raid deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Raid deleted successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'You can only delete raids from your clubs'),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Cannot delete this raid because it contains races'),
                    ]
                )
            ),
        ]
    )]
    public function destroyApi(Raid $raid): JsonResponse
    {
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $clubIds = Auth::user()->ownedClubs->pluck('club_id');

        // Authorization check
        if (! $clubIds->contains($raid->club_id) && ! Auth::user()->isAdmin()) {
            return response()->json(['message' => 'You can only delete raids from your clubs'], 403);
        }

        // Prevent deletion if raid has races
        if ($raid->races()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete this raid because it contains races',
            ], 422);
        }

        // Delete image if it exists
        if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
            unlink(public_path('images/raids/'.$raid->raid_image));
        }

        $raid->delete();

        return response()->json(['message' => 'Raid deleted successfully']);
    }
}
