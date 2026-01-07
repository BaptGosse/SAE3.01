<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RoleManagementController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'clubs', 'captainedTeams', 'teams', 'ownedClubs'])->get();
        $roles = \App\Models\Role::all();

        return view('role-management', compact('users', 'roles'));
    }

    public function updateRoles(Request $request, string $userId)
    {
        $user = User::findOrFail($userId);

        $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:vik_role,role_id',
        ]);

        $user->roles()->sync($request->input('roles', []));

        return redirect()->route('admin.roles-management')
            ->with('success', "Les rôles de {$user->user_firstname} {$user->user_name} ont été mis à jour avec succès.");
    }
}
