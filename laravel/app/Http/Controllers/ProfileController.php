<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Team;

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

        return view('profile', [
            'user' => $user,
            'participations' => $participations,
            'isEditing' => true
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = User::find(Auth::id());

        $validated = $request->validate([
            'user_firstname'  => ['required', 'string', 'max:255'],
            'user_name'       => ['required', 'string', 'max:255'],
            'user_email'      => ['required', 'string', 'email', 'max:255', 'unique:vik_user,user_email,'.$user->user_id.',user_id'],
            'user_phone'      => ['nullable', 'string', 'max:20'],
            'user_address'    => ['nullable', 'string', 'max:500'],
            'user_birth_date' => ['required', 'date'],
            'license_number'  => ['nullable', 'string', 'max:50'],
        ]);

        $user->update([
            'user_firstname'  => $validated['user_firstname'],
            'user_name'       => $validated['user_name'],
            'user_email'      => $validated['user_email'],
            'user_phone'      => $validated['user_phone'],
            'user_address'    => $validated['user_address'],
            'user_birth_date' => $validated['user_birth_date'],
        ]);

        $club = $user->clubs()->first();
        if ($club) {
            $user->clubs()->updateExistingPivot($club->club_id, [
                'memb_license_number' => $validated['license_number']
            ]);
        }

        return redirect()->route('dashboard')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'account-deleted');
    }

    private function getUserParticipationsGroupedByRaid(string $userId)
    {
        $participations = Team::whereHas('participants', function($query) use ($userId) {
            $query->where('vik_participates_in.user_id', $userId);
        })->with(['race.raid'])->get();

        foreach ($participations as $team) {
            $team->rank = $this->calculateRank($team);
        }

        return $participations->groupBy(function($team) {
            return $team->race->raid->raid_id ?? 'unknown';
        });
    }

    private function calculateRank($team): int
    {
        $points = $team->team_total_point ?? 0;
        $time = $team->team_total_time ?? 9999999;

        return Team::where('race_id', $team->race_id)
            ->where(function($q) use ($points, $time) {
                $q->where('team_total_point', '>', $points)
                  ->orWhere(function($q2) use ($points, $time) {
                      $q2->where('team_total_point', $points)
                         ->where('team_total_time', '<', $time);
                  });
            })
            ->where('team_id', '!=', $team->team_id)
            ->count() + 1;
    }
}