<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Accès interdit.');
        }

        $section = $request->query('section', 'clubs');

        $data = [
            'section' => $section,
            'clubs' => [],
            'users' => [],
        ];

        if ($section === 'clubs') {
            $data['clubs'] = Club::with('owner')->get();
        } elseif ($section === 'users') {
            $data['users'] = User::all();
        }

        return view('admin.dashboard', $data);
    }

    public function storeClub(Request $request)
    {

        $request->validate([
            'club_name' => 'required|max:32',
            'club_address' => 'required|max:64',
            'club_postal_code' => 'required|numeric|digits:5',
            'responsible_id' => 'required|exists:vik_user,user_id',
        ], [
            'required' => 'Ce champ est obligatoire.',
            'exists' => 'Le responsable sélectionné est invalide.',
            'digits' => 'Le code postal doit faire 5 chiffres.',
        ]);

        Club::create([
            'CLUB_ID' => rand(1000, 9999),
            'USER_ID' => $request->responsible_id,
            'CLUB_NAME' => $request->club_name,
            'CLUB_ADDRESS' => $request->club_address,
            'CLUB_POSTAL_CODE' => $request->club_postal_code,
        ]);

        return redirect()->route('race.admin.dashboard', ['section' => 'clubs'])
            ->with('status', 'Le club a été ajouté avec succès !');
    }

    public function searchUsers(Request $request): JsonResponse
    {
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
}
