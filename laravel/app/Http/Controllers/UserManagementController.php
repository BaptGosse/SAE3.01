<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Controller for user management operations.
 *
 * Handles administrative user management including role assignments,
 * club memberships, user profile updates, and user deletion with
 * responsibility transfers.
 */
class UserManagementController extends Controller
{
    /**
     * Display the user management dashboard.
     *
     * Lists all users sorted by role hierarchy (Admin > Club Manager > Raid Organizer > Race Organizer > Runner).
     * Shows user roles, club memberships, and team information.
     *
     * @return \Illuminate\View\View The user management view
     */
    public function index()
    {
        // Role hierarchy: Admin > Club Manager > Raid Organizer > Race Organizer > Runner
        $roleHierarchy = [
            'Administrateur' => 1,
            'Responsable Club' => 2,
            'Responsable Raid' => 3,
            'Responsable Course' => 4,
            'Coureur' => 5,
        ];

        $users = User::with(['roles', 'clubs', 'captainedTeams', 'teams', 'ownedClubs'])->get();

        // Sort users by role hierarchy
        $users = $users->sort(function ($a, $b) use ($roleHierarchy) {
            // Get the highest role (lowest number) for each user
            $aHighestRole = $a->roles->min(function ($role) use ($roleHierarchy) {
                return $roleHierarchy[$role->role_name] ?? 999;
            }) ?? 999;

            $bHighestRole = $b->roles->min(function ($role) use ($roleHierarchy) {
                return $roleHierarchy[$role->role_name] ?? 999;
            }) ?? 999;

            return $aHighestRole <=> $bHighestRole;
        });

        $roles = \App\Models\Role::all();
        $clubs = Club::all();

        return view('user-management', compact('users', 'roles', 'clubs'));
    }

    /**
     * Update user roles and handle club ownership transfers.
     *
     * Manages complex role changes including transferring club ownership
     * when assigning or removing the "Responsable Club" role.
     *
     * @param  Request  $request  The incoming HTTP request
     * @param  string  $userId  The ID of the user to update
     * @return \Illuminate\Http\RedirectResponse Redirects to user management with success message
     */
    public function updateRoles(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:vik_role,role_id',
            'club_id' => 'nullable|exists:vik_club,club_id',
            'club_replacements' => 'nullable|json',
        ]);

        $roles = $request->input('roles', []);

        // If the Club Manager role (2) is assigned with a specified club
        if (in_array(2, $roles) && $request->has('club_id') && $request->input('club_id')) {
            $club = Club::findOrFail($request->input('club_id'));
            $oldOwnerId = $club->user_id;

            // Transfer club ownership
            $club->user_id = $userId;
            $club->save();

            // Add the new manager to the club if not already a member
            if (! $user->clubs()->where('vik_club.club_id', $club->club_id)->exists()) {
                $user->clubs()->attach($club->club_id, [
                    'memb_license_number' => null,
                    'validated_status' => 1,
                ]);
            }

            // Handle the previous owner
            if ($oldOwnerId && $oldOwnerId != $userId) {
                $oldOwner = User::find($oldOwnerId);
                if ($oldOwner) {
                    // Remove the Club Manager role if this was their only club
                    $otherOwnedClubs = $oldOwner->ownedClubs()->where('club_id', '!=', $club->club_id)->count();
                    if ($otherOwnedClubs === 0) {
                        $oldOwner->roles()->detach(2);
                    }

                    // Add the former owner as a club member if not already one
                    if (! $oldOwner->clubs()->where('vik_club.club_id', $club->club_id)->exists()) {
                        $oldOwner->clubs()->attach($club->club_id, [
                            'memb_license_number' => null,
                            'validated_status' => 1,
                        ]);
                    }
                }
            }
        }

        // Handle club replacements if the manager role is removed
        if ($request->has('club_replacements')) {
            $clubReplacements = json_decode($request->input('club_replacements'), true);
            foreach ($clubReplacements as $replacement) {
                $club = Club::findOrFail($replacement['club_id']);
                $club->user_id = $replacement['replacement_user_id'];
                $club->save();

                $replacementUser = User::findOrFail($replacement['replacement_user_id']);
                if (! $replacementUser->hasRole(2)) {
                    $replacementUser->roles()->attach(2);
                }

                // Add or update the replacement user's license number
                $license = $replacement['license'] ?? null;
                if ($replacementUser->clubs()->where('vik_club.club_id', $club->club_id)->exists()) {
                    // Update the license number
                    $replacementUser->clubs()->updateExistingPivot($club->club_id, [
                        'memb_license_number' => $license,
                        'validated_status' => 1,
                    ]);
                } else {
                    // Add as member with license number
                    $replacementUser->clubs()->attach($club->club_id, [
                        'memb_license_number' => $license,
                        'validated_status' => 1,
                    ]);
                }
            }
        }

        $user->roles()->sync($roles);

        return redirect()->route('admin.users-management')
            ->with('success', "Les rôles de {$user->user_firstname} {$user->user_name} ont été mis à jour avec succès.");
    }

    public function edit(string $userId)
    {
        $user = User::with(['roles', 'clubs'])->findOrFail($userId);
        $clubs = Club::all();

        return response()->json([
            'user' => $user,
            'clubs' => $clubs,
        ]);
    }

    public function update(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'user_firstname' => 'required|string|max:255',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:vik_user,user_email,'.$userId.',user_id',
            'user_phone' => 'nullable|regex:/^0[0-9]{9}$/|max:10',
            'user_address' => 'nullable|string|max:255',
            'user_city' => 'nullable|string|max:100',
            'user_postal_code' => 'nullable|string|max:10',
            'user_country' => 'nullable|string|max:100',
            'user_medical_doc_path' => 'nullable|string|max:255',
        ], [
            'user_phone.regex' => 'Le numéro de téléphone doit contenir exactement 10 chiffres et commencer par 0.',
        ]);

        // Update user information
        $user->update([
            'user_firstname' => $validated['user_firstname'],
            'user_name' => $validated['user_name'],
            'user_email' => $validated['user_email'],
            'user_phone' => $validated['user_phone'],
            'user_address' => $validated['user_address'],
            'user_city' => $validated['user_city'],
            'user_postal_code' => $validated['user_postal_code'],
            'user_country' => $validated['user_country'],
            'user_medical_doc_path' => $validated['user_medical_doc_path'],
        ]);

        return redirect()->route('admin.users-management')
            ->with('success', "Les informations de {$user->user_firstname} {$user->user_name} ont été mises à jour avec succès.");
    }

    public function checkResponsibilities(string $userId)
    {
        $user = User::with(['ownedClubs', 'organizedRaids', 'managedRaces'])->findOrFail($userId);

        $responsibilities = [];
        $usersByResponsibility = [];

        // Check clubs
        foreach ($user->ownedClubs as $club) {
            $responsibilities[] = [
                'type' => 'club',
                'id' => $club->club_id,
                'name' => $club->club_name,
            ];

            // Retrieve only validated members of this club
            $clubMembers = User::whereHas('clubs', function ($query) use ($club) {
                $query->where('vik_club.club_id', $club->club_id)
                    ->where('vik_member.validated_status', 1);
            })
                ->where('user_id', '!=', $userId)
                ->select('user_id', 'user_firstname', 'user_name')
                ->orderBy('user_firstname')
                ->get()
                ->map(function ($member) use ($club) {
                    // Retrieve the license number for this club
                    $pivot = $member->clubs()->where('vik_club.club_id', $club->club_id)->first()?->pivot;

                    return [
                        'user_id' => $member->user_id,
                        'user_firstname' => $member->user_firstname,
                        'user_name' => $member->user_name,
                        'memb_license_number' => $pivot?->memb_license_number,
                    ];
                });

            $usersByResponsibility['club_'.$club->club_id] = $clubMembers;
        }

        // Check raids
        foreach ($user->organizedRaids as $raid) {
            $responsibilities[] = [
                'type' => 'raid',
                'id' => $raid->raid_id,
                'name' => $raid->raid_name,
            ];

            // For raids, all users except the one to be deleted
            $allUsers = User::where('user_id', '!=', $userId)
                ->select('user_id', 'user_firstname', 'user_name')
                ->orderBy('user_firstname')
                ->get();

            $usersByResponsibility['raid_'.$raid->raid_id] = $allUsers;
        }

        // Check races
        foreach ($user->managedRaces as $race) {
            $responsibilities[] = [
                'type' => 'race',
                'id' => $race->race_id,
                'name' => $race->race_name,
            ];

            // For races, all users except the one to be deleted
            $allUsers = User::where('user_id', '!=', $userId)
                ->select('user_id', 'user_firstname', 'user_name')
                ->orderBy('user_firstname')
                ->get();

            $usersByResponsibility['race_'.$race->race_id] = $allUsers;
        }

        return response()->json([
            'hasResponsibilities' => count($responsibilities) > 0,
            'responsibilities' => $responsibilities,
            'usersByResponsibility' => $usersByResponsibility,
        ]);
    }

    public function destroy(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);
        $userName = $user->user_firstname.' '.$user->user_name;

        // Check if replacements are provided
        if ($request->has('replacements')) {
            $replacements = json_decode($request->input('replacements'), true);

            foreach ($replacements as $replacement) {
                $replacementUser = User::findOrFail($replacement['replacement_user_id']);

                if ($replacement['type'] === 'club') {
                    // Transfer club ownership
                    $club = Club::findOrFail($replacement['id']);
                    $club->user_id = $replacement['replacement_user_id'];
                    $club->save();

                    // Assign the Club Manager role if necessary
                    if (! $replacementUser->hasRole(2)) {
                        $replacementUser->roles()->attach(2);
                    }

                    // Add or update the replacement user's license number
                    $license = $replacement['license'] ?? null;
                    if ($replacementUser->clubs()->where('vik_club.club_id', $club->club_id)->exists()) {
                        // Update the license number
                        $replacementUser->clubs()->updateExistingPivot($club->club_id, [
                            'memb_license_number' => $license,
                            'validated_status' => 1,
                        ]);
                    } else {
                        // Add as member with license number
                        $replacementUser->clubs()->attach($club->club_id, [
                            'memb_license_number' => $license,
                            'validated_status' => 1,
                        ]);
                    }
                } elseif ($replacement['type'] === 'raid') {
                    // Transfer raid organization
                    $raid = \App\Models\Raid::findOrFail($replacement['id']);
                    $raid->user_id = $replacement['replacement_user_id'];
                    $raid->save();

                    // Assign the Raid Organizer role if necessary
                    if (! $replacementUser->hasRole(3)) {
                        $replacementUser->roles()->attach(3);
                    }
                } elseif ($replacement['type'] === 'race') {
                    // Transfer race management
                    $race = \App\Models\Race::findOrFail($replacement['id']);
                    $race->user_id = $replacement['replacement_user_id'];
                    $race->save();

                    // Assign the Race Organizer role if necessary
                    if (! $replacementUser->hasRole(4)) {
                        $replacementUser->roles()->attach(4);
                    }
                }
            }
        }

        $user->delete();

        return redirect()->route('admin.users-management')
            ->with('success', "Le compte de {$userName} a été supprimé avec succès.");
    }

    public function addClub(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'club_id' => 'required|exists:vik_club,club_id',
            'memb_license_number' => 'required|integer',
        ]);

        // Check if the user is not already a member of this club
        if ($user->clubs()->where('vik_club.club_id', $validated['club_id'])->exists()) {
            return back()->with('error', "L'utilisateur est déjà membre de ce club.");
        }

        // Add the user to the club with license number
        $user->clubs()->attach($validated['club_id'], [
            'memb_license_number' => $validated['memb_license_number'],
            'validated_status' => 0,
        ]);

        return redirect()->route('admin.users-management')
            ->with('success', 'Le club a été ajouté avec succès. En attente de validation par le responsable du club.');
    }

    public function checkClubOwnership(string $userId, string $clubId)
    {
        $user = User::findOrFail($userId);
        $club = Club::findOrFail($clubId);

        $isOwner = $club->user_id == $userId;

        if ($isOwner) {
            // Retrieve only validated members of this club
            $clubMembers = User::whereHas('clubs', function ($query) use ($club) {
                $query->where('vik_club.club_id', $club->club_id)
                    ->where('vik_member.validated_status', 1);
            })
                ->where('user_id', '!=', $userId)
                ->select('user_id', 'user_firstname', 'user_name')
                ->get()
                ->map(function ($member) use ($club) {
                    // Retrieve the license number for this club
                    $pivot = $member->clubs()->where('vik_club.club_id', $club->club_id)->first()?->pivot;

                    return [
                        'user_id' => $member->user_id,
                        'user_firstname' => $member->user_firstname,
                        'user_name' => $member->user_name,
                        'memb_license_number' => $pivot?->memb_license_number,
                    ];
                });

            return response()->json([
                'isOwner' => true,
                'club' => $club,
                'members' => $clubMembers,
            ]);
        }

        return response()->json([
            'isOwner' => false,
        ]);
    }

    public function removeClub(Request $request, string $userId, string $clubId)
    {
        $user = User::findOrFail($userId);
        $club = Club::findOrFail($clubId);

        if (! $user->clubs()->where('vik_club.club_id', $clubId)->exists()) {
            return back()->with('error', "L'utilisateur n'est pas membre de ce club.");
        }

        // If the user is the club manager, handle the replacement
        if ($club->user_id == $userId && $request->has('replacement_user_id')) {
            $replacementUserId = $request->input('replacement_user_id');
            $replacementLicense = $request->input('replacement_license');

            // Transfer club ownership
            $club->user_id = $replacementUserId;
            $club->save();

            $replacementUser = User::findOrFail($replacementUserId);

            // Attribuer le rôle de responsable de club si nécessaire
            if (! $replacementUser->hasRole(2)) {
                $replacementUser->roles()->attach(2);
            }

            // Ajouter ou mettre à jour le numéro de licence du remplaçant
            if ($replacementUser->clubs()->where('vik_club.club_id', $clubId)->exists()) {
                // Mettre à jour le numéro de licence
                $replacementUser->clubs()->updateExistingPivot($clubId, [
                    'memb_license_number' => $replacementLicense,
                    'validated_status' => 1,
                ]);
            } else {
                // Ajouter comme membre avec le numéro de licence
                $replacementUser->clubs()->attach($clubId, [
                    'memb_license_number' => $replacementLicense,
                    'validated_status' => 1,
                ]);
            }

            // Remove Club Manager role from former manager if this was their only club
            $otherOwnedClubs = $user->ownedClubs()->where('club_id', '!=', $clubId)->count();
            if ($otherOwnedClubs === 0) {
                $user->roles()->detach(2);
            }
        }

        $user->clubs()->detach($clubId);

        return redirect()->route('admin.users-management')
            ->with('success', 'Le club a été supprimé avec succès.');
    }

    public function updateClubLicense(Request $request, string $userId, string $clubId)
    {
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'memb_license_number' => 'required|integer',
        ]);

        if (! $user->clubs()->where('club_id', $clubId)->exists()) {
            return back()->with('error', "L'utilisateur n'est pas membre de ce club.");
        }

        $user->clubs()->updateExistingPivot($clubId, [
            'memb_license_number' => $validated['memb_license_number'],
        ]);

        return redirect()->route('admin.users-management')
            ->with('success', 'Le numéro de licence a été mis à jour avec succès.');
    }

    public function getOwnedClubs(string $userId)
    {
        $user = User::with('ownedClubs')->findOrFail($userId);
        $ownedClubs = $user->ownedClubs;

        $validatedMembersByClub = [];

        foreach ($ownedClubs as $club) {
            // Retrieve only validated members of this club
            $clubMembers = User::whereHas('clubs', function ($query) use ($club) {
                $query->where('vik_club.club_id', $club->club_id)
                    ->where('vik_member.validated_status', 1);
            })
                ->where('user_id', '!=', $userId)
                ->select('user_id', 'user_firstname', 'user_name')
                ->orderBy('user_firstname')
                ->get();

            $validatedMembersByClub['club_'.$club->club_id] = $clubMembers;
        }

        return response()->json([
            'ownedClubs' => $ownedClubs,
            'validatedMembers' => $validatedMembersByClub,
        ]);
    }
}
