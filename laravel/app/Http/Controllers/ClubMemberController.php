<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClubMemberController extends Controller
{
    /**
     * Display a listing of pending club members for the authenticated club manager.
     */
    public function index(): View|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Manual authorization check
        if (! $user->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club.');
        }

        $club = $user->ownedClubs()->first();

        if (! $club) {
            return redirect()->route('dashboard')->with('error', 'Vous ne gérez aucun club.');
        }

        $pendingMembers = Member::where('club_id', $club->club_id)
            ->where('validated_status', 0)
            ->with('user')
            ->get();

        $validatedMembers = Member::where('club_id', $club->club_id)
            ->where('validated_status', 1)
            ->with('user')
            ->get();

        return view('club.member_management', compact('pendingMembers', 'validatedMembers', 'club'));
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
