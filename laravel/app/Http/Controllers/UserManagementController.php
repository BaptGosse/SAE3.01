<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        // Hiérarchie des rôles : Admin > Responsable Club > Responsable Raid > Responsable Course > Coureur
        $roleHierarchy = [
            'Administrateur' => 1,
            'Responsable Club' => 2,
            'Responsable Raid' => 3,
            'Responsable Course' => 4,
            'Coureur' => 5,
        ];

        $users = User::with(['roles', 'clubs', 'captainedTeams', 'teams', 'ownedClubs'])->get();

        // Trier les utilisateurs selon la hiérarchie des rôles
        $users = $users->sort(function ($a, $b) use ($roleHierarchy) {
            // Récupérer le rôle le plus élevé de chaque utilisateur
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

    public function updateRoles(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:vik_role,role_id',
        ]);

        $user->roles()->sync($request->input('roles', []));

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
            'user_phone' => 'nullable|string|max:20',
            'user_address' => 'nullable|string|max:255',
            'user_city' => 'nullable|string|max:100',
            'user_postal_code' => 'nullable|string|max:10',
            'user_country' => 'nullable|string|max:100',
            'user_medical_doc_path' => 'nullable|string|max:255',
            'memb_license_number' => 'nullable|integer',
        ]);

        // Mettre à jour les informations de l'utilisateur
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

        // Mettre à jour le numéro de licence du premier club si fourni
        if (isset($validated['memb_license_number'])) {
            $firstClub = $user->clubs()->first();
            if ($firstClub) {
                $user->clubs()->updateExistingPivot($firstClub->club_id, [
                    'memb_license_number' => $validated['memb_license_number'],
                ]);
            }
        }

        return redirect()->route('admin.users-management')
            ->with('success', "Les informations de {$user->user_firstname} {$user->user_name} ont été mises à jour avec succès.");
    }

    public function destroy(string $userId)
    {
        $user = User::findOrFail($userId);
        $userName = $user->user_firstname.' '.$user->user_name;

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

        // Vérifier si l'utilisateur n'est pas déjà membre de ce club
        if ($user->clubs()->where('vik_club.club_id', $validated['club_id'])->exists()) {
            return back()->with('error', "L'utilisateur est déjà membre de ce club.");
}

        // Ajouter l'utilisateur au club avec le numéro de licence
        $user->clubs()->attach($validated['club_id'], [
            'memb_license_number' => $validated['memb_license_number'],
            'validated_status' => 1,
        ]);

        return redirect()->route('admin.users-management')
            ->with('success', 'Le club a été ajouté avec succès.');
    }

    public function removeClub(string $userId, string $clubId)
    {
        $user = User::findOrFail($userId);

        if (! $user->clubs()->where('club_id', $clubId)->exists()) {
            return back()->with('error', "L'utilisateur n'est pas membre de ce club.");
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
}
