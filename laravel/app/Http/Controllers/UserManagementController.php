<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Club;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'clubs', 'captainedTeams', 'teams', 'ownedClubs'])->get();
        $roles = \App\Models\Role::all();
        $clubs = Club::all();

        return view('user-management', compact('users', 'roles', 'clubs'));
    }

    public function updateRoles(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);

        $request->validate([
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
            'user_email' => 'required|email|unique:vik_user,user_email,' . $userId . ',user_id',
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
        $userName = $user->user_firstname . ' ' . $user->user_name;

        $user->delete();

        return redirect()->route('admin.users-management')
            ->with('success', "Le compte de {$userName} a été supprimé avec succès.");
    }
}
