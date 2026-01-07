<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateClubRequest;
use App\Models\Club;
use App\Models\Member;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClubMemberController extends Controller
{
    /**
     * Display a listing of pending club members for the authenticated club manager.
     */
    public function index(Club $club = null, bool $isEditing = false): View|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club.');
        }

        // If no specific club is passed, get the user's first owned club.
        $managedClub = $club ?? $user->ownedClubs()->first();

        if (! $managedClub) {
            return redirect()->route('dashboard')->with('error', 'Vous ne gérez aucun club.');
        }

        // Security check: ensure the user manages the requested club
        if (! $user->ownsClub($managedClub)) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer ce club.');
        }

        $pendingMembers = Member::where('club_id', $managedClub->club_id)
            ->where('validated_status', 0)
            ->with('user')
            ->get();

        $validatedMembers = Member::where('club_id', $managedClub->club_id)
            ->where('validated_status', 1)
            ->with('user')
            ->get();

        // --- Logic for raid statistics ---
        $clubRaids = Raid::where('club_id', $managedClub->club_id)
            ->with(['races.teams' => function ($query) {
                $query->withCount('participants');
            }])
            ->latest('raid_start') // Order by most recent
            ->get();

        $raidCount = $clubRaids->count();
        $totalParticipants = 0;

        foreach ($clubRaids as $raid) {
            foreach ($raid->races as $race) {
                $totalParticipants += $race->teams->sum('participants_count');
            }
        }

        $averageParticipants = ($raidCount > 0) ? round($totalParticipants / $raidCount, 2) : 0;
        // --- End of logic ---

        return view('club.member_management', [
            'pendingMembers' => $pendingMembers,
            'validatedMembers' => $validatedMembers,
            'club' => $managedClub,
            'clubRaids' => $clubRaids,
            'raidCount' => $raidCount,
            'averageParticipants' => $averageParticipants,
            'isEditing' => $isEditing,
        ]);
    }

    /**
     * Show the form for editing the specified club.
     */
    public function edit(Club $club): View|RedirectResponse
    {
        return $this->index($club, true);
    }

    /**
     * Update the specified club in storage.
     */
    public function updateClub(UpdateClubRequest $request, Club $club): RedirectResponse
    {
        $club->update($request->validated());

        return redirect()->route('club.members.index')->with('success', 'Les informations du club ont été mises à jour avec succès.');
    }

    /**
     * Approve a pending club member.
     */
    public function approve(User $user): RedirectResponse
    {
        /** @var \App\Models\User $manager */
        $manager = Auth::user();

        if (! $manager->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club.');
        }

        $club = $manager->ownedClubs()->first();
        if (! $club) {
            return back()->with('error', 'Vous ne gérez aucun club.');
        }

        // Use a direct query builder update to bypass the composite key issue.
        $affectedRows = Member::where('user_id', $user->user_id)
            ->where('club_id', $club->club_id)
            ->where('validated_status', 0)
            ->limit(1) // Ensure we only update one record
            ->update(['validated_status' => 1]);

        if ($affectedRows > 0) {
            return back()->with('success', 'Membre approuvé avec succès.');
        }

        return back()->with('error', 'Le membre n\'a pas pu être approuvé (il est peut-être déjà approuvé ou n\'existe plus).');
    }

    /**
     * Reject and remove a club member.
     */
    public function reject(User $user): RedirectResponse
    {
        /** @var \App\Models\User $manager */
        $manager = Auth::user();

        if (! $manager->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club.');
        }

        $club = $manager->ownedClubs()->first();
        if (! $club) {
            return back()->with('error', 'Vous ne gérez aucun club.');
        }

        // Use a direct query builder delete, which is safest with composite keys.
        $affectedRows = Member::where('user_id', $user->user_id)
            ->where('club_id', $club->club_id)
            ->delete();

        if ($affectedRows > 0) {
            return back()->with('success', 'Membre rejeté et supprimé avec succès.');
        }

        return back()->with('error', 'Le membre n\'a pas pu être trouvé ou a déjà été traité.');
    }
}
