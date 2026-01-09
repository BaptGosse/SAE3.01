<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for administrative operations.
 *
 * Handles admin dashboard display, club creation, user search functionality,
 * and club deletion operations. Only accessible to users with admin role.
 */
class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * Shows either clubs or users section based on query parameter.
     * Requires user to have admin privileges.
     *
     * @param  Request  $request  The incoming HTTP request
     * @return \Illuminate\View\View The admin dashboard view
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException If user is not admin
     */
    public function index(Request $request)
    {
        // Check if the authenticated user has admin privileges
        if (! $request->user()->isAdmin()) {
            abort(403, 'Accès interdit.');
        }

        // Determine which section to display (default is 'clubs')
        $section = $request->query('section', 'clubs');

        $data = [
            'section' => $section,
            'clubs' => [],
            'users' => [],
        ];

        // Fetch data based on the selected section
        if ($section === 'clubs') {
            $data['clubs'] = Club::with('owner')->get();
        } elseif ($section === 'users') {
            $data['users'] = User::all();
        }

        return view('admin.dashboard', $data);
    }

    /**
     * Store a newly created club.
     *
     * Creates a new club and assigns the "Responsable Club" role to the designated user.
     *
     * @param  Request  $request  The incoming HTTP request
     * @return \Illuminate\Http\RedirectResponse Redirects to admin dashboard with success message
     *
     * @warning The club ID generation using Club::count() may have concurrency issues in high-load environments.
     * Consider using a database sequence or UUID instead.
     */
    public function storeClub(Request $request)
    {
        // Validate the incoming request data for club creation
        $request->validate([
            'club_name' => 'required|max:255',
            'club_address' => 'required|max:255',
            'club_postal_code' => 'required|string|max:20',
            'responsible_id' => 'required|exists:vik_user,user_id',
        ], [
            'required' => 'Ce champ est obligatoire.',
            'exists' => 'Le responsable sélectionné est invalide.',
        ]);

        // Generate a unique club ID (e.g., CLB001)
        // Note: This simple count approach might have concurrency issues
        $clubCount = Club::count() + 1;
        $clubId = 'CLB'.str_pad((string) $clubCount, 3, '0', STR_PAD_LEFT);

        // Create the new club record
        Club::create([
            'club_id' => $clubId,
            'user_id' => $request->responsible_id,
            'club_name' => $request->club_name,
            'club_address' => $request->club_address,
            'club_postal_code' => $request->club_postal_code,
        ]);

        // Assign the "Responsable Club" role (ID 2) to the designated user
        $user = User::find($request->responsible_id);
        $user->roles()->attach(2);

        return redirect()->route('admin.dashboard', ['section' => 'clubs'])
            ->with('status', 'Le club a été ajouté avec succès !');
    }

    /**
     * Search for users by name or email.
     *
     * Provides autocomplete functionality for user search fields.
     * Returns up to 5 matching users in JSON format.
     *
     * @param  Request  $request  The incoming HTTP request with 'q' query parameter
     * @return JsonResponse JSON array of matching users with id, name, and email
     */
    public function searchUsers(Request $request): JsonResponse
    {
        // Search for users by name or email (autocomplete functionality)
        $query = $request->input('q', '');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::where('user_firstname', 'LIKE', "%{$query}%")
            ->orWhere('user_name', 'LIKE', "%{$query}%")
            ->orWhere('user_email', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(fn ($u) => [
                'id' => $u->user_id,
                'name' => "{$u->user_firstname} {$u->user_name}",
                'email' => $u->user_email,
            ]);

        return response()->json($users);
    }

    /**
     * Delete a club and manage role changes for its owner.
     *
     * Removes a club from the system. If the owner has no other clubs,
     * their "Responsable Club" role is also removed.
     *
     * @param  string  $id  The club ID to delete
     * @return \Illuminate\Http\RedirectResponse Redirects to admin dashboard with success message
     */
    public function destroyClub($id)
    {
        // Find the club to be deleted
        $club = Club::findOrFail($id);
        $ownerId = $club->user_id;

        $club->delete();

        // Check if the user manages any other clubs
        $otherClubsCount = Club::where('user_id', $ownerId)->count();

        // If not, remove the "Responsable Club" role (ID 2)
        if ($otherClubsCount === 0) {
            $user = User::find($ownerId);
            if ($user) {
                $user->roles()->detach(2);
            }
        }

        return redirect()->route('admin.dashboard', ['section' => 'clubs'])
            ->with('status', 'Le club a été supprimé avec succès.');
    }
}
