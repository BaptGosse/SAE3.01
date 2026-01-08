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
            'club_name' => 'required|max:255',
            'club_address' => 'required|max:255',
            'club_postal_code' => 'required|string|max:20',
            'responsible_id' => 'required|exists:vik_user,user_id',
        ], [
            'required' => 'Ce champ est obligatoire.',
            'exists' => 'Le responsable sélectionné est invalide.',
        ]);

        // Générer un ID de club unique
        $clubCount = Club::count() + 1;
        $clubId = 'CLB'.str_pad((string) $clubCount, 3, '0', STR_PAD_LEFT);

        Club::create([
            'club_id' => $clubId,
            'user_id' => $request->responsible_id,
            'club_name' => $request->club_name,
            'club_address' => $request->club_address,
            'club_postal_code' => $request->club_postal_code,
        ]);

        $user = User::find($request->responsible_id);
        $user->roles()->attach(2);

        return redirect()->route('admin.dashboard', ['section' => 'clubs'])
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

    public function destroyClub($id) {
        $club = Club::findOrFail($id);
        $ownerId = $club->user_id;

        $club->delete();

        // Vérifier si l'utilisateur possède encore d'autres clubs
        $otherClubsCount = Club::where('user_id', $ownerId)->count();

        if ($otherClubsCount === 0) {
            $user = User::find($ownerId);
            if ($user) {
                $user->roles()->detach(2);
            }
        }

        return redirect()->route('admin.dashboard', ['section' => 'clubs'])
            ->with('status', 'Le club a été supprimé avec succès.');
    }
}
