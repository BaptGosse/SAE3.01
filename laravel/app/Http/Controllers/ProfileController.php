<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use OpenApi\Attributes as OA;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = User::with(['clubs', 'teams.race'])->find(Auth::id());

        $participations = $this->getUserParticipationsGroupedByRaid(Auth::id());

        return view('profile', [
            'user' => $user,
            'participations' => $participations,
        ]);
    }

    public function edit(Request $request): View
    {
        $user = User::with(['clubs', 'teams.race'])->find(Auth::id());

        $participations = $this->getUserParticipationsGroupedByRaid(Auth::id());

        // Fetch all clubs for the selection dropdown
        $allClubs = Club::orderBy('club_name')->get();

        return view('profile', [
            'user' => $user,
            'participations' => $participations,
            'isEditing' => true,
            'allClubs' => $allClubs, // Pass clubs to the view
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = User::find(Auth::id());

        $validated = $request->validate([
            'user_firstname' => ['required', 'string', 'max:255'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'string', 'email', 'max:255', 'unique:vik_user,user_email,'.$user->user_id.',user_id'],
            // Validate exactly 10 digits for phone
            'user_phone' => ['nullable', 'string', 'regex:/^[0-9]{10}$/'],
            'user_address' => ['nullable', 'string', 'max:500'],
            'user_city' => ['nullable', 'string', 'max:255'],
            'user_postal_code' => ['nullable', 'string', 'max:20'],
            'user_country' => ['nullable', 'string', 'max:100'],
            'user_birth_date' => ['required', 'date'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'club_id' => ['nullable', 'exists:vik_club,club_id'], // Validate selected club exists
        ]);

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

        // Handle Club Association
        // If a club is selected and it's different from the current one (or user has no club)
        if ($request->has('club_id')) {
            $currentClub = $user->clubs()->first();
            $newClubId = $request->input('club_id');

            if ($newClubId) {
                if (!$currentClub || $currentClub->club_id != $newClubId) {
                    // Detach current club if exists
                    if ($currentClub) {
                        $user->clubs()->detach($currentClub->club_id);
                    }
                    // Attach new club with pending status (0)
                    $user->clubs()->attach($newClubId, [
                        'memb_license_number' => $validated['license_number'],
                        'validated_status' => 0 // Default to pending when joining a new club
                    ]);
                } else {
                     // Just update license if same club
                    $user->clubs()->updateExistingPivot($newClubId, [
                        'memb_license_number' => $validated['license_number'],
                    ]);
                }
            } elseif ($currentClub) {
                 // If "No Club" (empty value) was selected, detach current
                 $user->clubs()->detach($currentClub->club_id);
            }
        } elseif ($user->clubs()->exists()) {
             // If club_id wasn't in request (e.g., specific update form) but license changed
             $club = $user->clubs()->first();
             $user->clubs()->updateExistingPivot($club->club_id, [
                'memb_license_number' => $validated['license_number'],
            ]);
        }

        return redirect()->route('dashboard')->with('status', 'profile-updated');
    }
    
    // ... rest of your controller methods (destroy, getUserParticipationsGroupedByRaid, API methods) ...
    // Note: Be sure to keep existing methods like calculateRank, destroy, and API methods.
    
    // Helper function used in show/edit
    private function getUserParticipationsGroupedByRaid(string $userId)
    {
        $participations = Team::whereHas('participants', function ($query) use ($userId) {
            $query->where('vik_participates_in.user_id', $userId);
        })->with(['race.raid'])->get();

        foreach ($participations as $team) {
            $team->rank = $this->calculateRank($team);
        }

        return $participations->groupBy(function ($team) {
            return $team->race->raid->raid_id ?? 'unknown';
        });
    }

    private function calculateRank($team): int
    {
        $points = $team->team_total_point ?? 0;
        $time = $team->team_total_time ?? 9999999;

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

    // Keep your API methods (showApi, updateApi, destroyApi) as they were in your provided code
    // ...
    // Include destroy() method from original code
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            return redirect('/');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'account-deleted');
    }
}