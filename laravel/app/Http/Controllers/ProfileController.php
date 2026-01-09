<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use OpenApi\Attributes as OA;

/**
 * Controller for user profile management.
 *
 * Handles user profile display, editing, updating, and deletion.
 * Manages user information, club memberships, and race participations.
 * Provides both web and API interfaces.
 */
class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     *
     * Shows user information, club memberships, and race participations
     * grouped by raid.
     *
     * @param  Request  $request  The incoming HTTP request
     * @return View The profile view
     */
    public function show(Request $request): View
    {
        // Fetch the authenticated user with their clubs and race teams
        $user = User::with(['clubs', 'teams.race'])->find(Auth::id());

        // Retrieve user participations grouped by raid for display
        $participations = $this->getUserParticipationsGroupedByRaid(Auth::id());

        return view('profile', [
            'user' => $user,
            'participations' => $participations,
        ]);
    }

    public function edit(Request $request): View
    {
        // Reuse the profile view but enable editing mode
        $user = User::with(['clubs', 'teams.race'])->find(Auth::id());

        $participations = $this->getUserParticipationsGroupedByRaid(Auth::id());

        return view('profile', [
            'user' => $user,
            'participations' => $participations,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = User::find(Auth::id());

        // Validate the incoming profile data
        $validated = $request->validate([
            'user_firstname' => ['required', 'string', 'max:255'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'string', 'email', 'max:255', 'unique:vik_user,user_email,'.$user->user_id.',user_id'],
            'user_phone' => ['nullable', 'string', 'max:20'],
            'user_address' => ['nullable', 'string', 'max:500'],
            'user_city' => ['nullable', 'string', 'max:255'],
            'user_postal_code' => ['nullable', 'string', 'max:20'],
            'user_country' => ['nullable', 'string', 'max:100'],
            'user_birth_date' => ['required', 'date'],
            'license_number' => ['nullable', 'string', 'max:50'],
        ]);

        // Update the user's personal information
        $user->update([
            'user_firstname' => $validated['user_firstname'],
            'user_name' => $validated['user_name'],
            'user_email' => $validated['user_email'],
            'user_phone' => $validated['user_phone'],
            'user_address' => $validated['user_address'],
            'user_city' => $validated['user_city'],
            'user_postal_code' => $validated['user_postal_code'],
            'user_country' => $validated['user_country'],
            'user_birth_date' => $validated['user_birth_date'],
        ]);

        // Update the license number in the pivot table if the user belongs to a club
        $club = $user->clubs()->first();
        if ($club) {
            $user->clubs()->updateExistingPivot($club->club_id, [
                'memb_license_number' => $validated['license_number'],
            ]);
        }

        return redirect()->route('dashboard')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            return redirect('/');
        }

        // Log the user out
        Auth::logout();

        // Delete the user record from the database
        $user->delete();

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'account-deleted');
    }

    private function getUserParticipationsGroupedByRaid(string $userId)
    {
        // Fetch all teams where the user is a participant
        $participations = Team::whereHas('participants', function ($query) use ($userId) {
            $query->where('vik_participates_in.user_id', $userId);
        })->with(['race.raid'])->get();

        // Calculate the rank for each team
        foreach ($participations as $team) {
            $team->rank = $this->calculateRank($team);
        }

        // Group the results by Raid ID
        return $participations->groupBy(function ($team) {
            return $team->race->raid->raid_id ?? 'unknown';
        });
    }

    private function calculateRank($team): int
    {
        $points = $team->team_total_point ?? 0;
        $time = $team->team_total_time ?? 9999999;

        // Calculate rank based on points (descending) and time (ascending)
        return Team::where('race_id', $team->race_id)
            ->where(function ($q) use ($points, $time) {
                $q->where('team_total_point', '>', $points)
                    ->orWhere(function ($q2) use ($points, $time) {
                        $q2->where('team_total_point', $points)
                            ->where('team_total_time', '<', $time);
                    });
            })
            ->where('team_id', '!=', $team->team_id)
            ->count() + 1;
    }

    // API Methods

    // Define the API endpoint to retrieve the authenticated user's profile
    #[OA\Get(
        path: '/api/v1/user/profile',
        summary: 'Get current user profile',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User profile with participations',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'user', type: 'object'),
                        new OA\Property(property: 'participations', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function showApi(Request $request): JsonResponse
    {
        // Fetch user details
        $user = User::with(['clubs', 'teams.race'])->find(Auth::id());

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Get participations
        $participations = $this->getUserParticipationsGroupedByRaid(Auth::id());

        return response()->json([
            'user' => $user,
            'participations' => $participations,
        ]);
    }

    // Define the API endpoint to update the authenticated user's profile information
    #[OA\Put(
        path: '/api/v1/user/profile',
        summary: 'Update current user profile',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['user_firstname', 'user_name', 'user_email', 'user_birth_date'],
                properties: [
                    new OA\Property(property: 'user_firstname', type: 'string', maxLength: 255),
                    new OA\Property(property: 'user_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'user_email', type: 'string', format: 'email', maxLength: 255),
                    new OA\Property(property: 'user_phone', type: 'string', maxLength: 20, nullable: true),
                    new OA\Property(property: 'user_address', type: 'string', maxLength: 500, nullable: true, description: 'Street address (number and street name)'),
                    new OA\Property(property: 'user_city', type: 'string', maxLength: 255, nullable: true, description: 'City name'),
                    new OA\Property(property: 'user_postal_code', type: 'string', maxLength: 20, nullable: true, description: 'Postal code'),
                    new OA\Property(property: 'user_country', type: 'string', maxLength: 100, nullable: true, description: 'Country name'),
                    new OA\Property(property: 'user_birth_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'license_number', type: 'string', maxLength: 50, nullable: true),
                ]
            )
        ),
        tags: ['Profile'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profile updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Profile updated successfully'),
                        new OA\Property(property: 'user', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateApi(Request $request): JsonResponse
    {
        $user = User::find(Auth::id());

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Validate input
        $validated = $request->validate([
            'user_firstname' => ['required', 'string', 'max:255'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'string', 'email', 'max:255', 'unique:vik_user,user_email,'.$user->user_id.',user_id'],
            'user_phone' => ['nullable', 'string', 'max:20'],
            'user_address' => ['nullable', 'string', 'max:500'],
            'user_city' => ['nullable', 'string', 'max:255'],
            'user_postal_code' => ['nullable', 'string', 'max:20'],
            'user_country' => ['nullable', 'string', 'max:100'],
            'user_birth_date' => ['required', 'date'],
            'license_number' => ['nullable', 'string', 'max:50'],
        ]);

        // Update user
        $user->update([
            'user_firstname' => $validated['user_firstname'],
            'user_name' => $validated['user_name'],
            'user_email' => $validated['user_email'],
            'user_phone' => $validated['user_phone'],
            'user_address' => $validated['user_address'],
            'user_city' => $validated['user_city'],
            'user_postal_code' => $validated['user_postal_code'],
            'user_country' => $validated['user_country'],
            'user_birth_date' => $validated['user_birth_date'],
        ]);

        // Update club license if applicable
        $club = $user->clubs()->first();
        if ($club) {
            $user->clubs()->updateExistingPivot($club->club_id, [
                'memb_license_number' => $validated['license_number'],
            ]);
        }

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->fresh(['clubs', 'teams.race']),
        ]);
    }

    // Define the API endpoint to delete the authenticated user's account
    #[OA\Delete(
        path: '/api/v1/user/profile',
        summary: 'Delete current user account',
        security: [['sanctum' => []]],
        tags: ['Profile'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Account deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Account deleted successfully'),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function destroyApi(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Delete user account
        $user->delete();

        return response()->json([
            'message' => 'Account deleted successfully',
        ]);
    }
}
