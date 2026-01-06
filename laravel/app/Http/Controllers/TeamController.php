<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTeamRequest;
use App\Models\Race;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Show the team creation form.
     */
    public function create(Request $request): View
    {
        $raceId = $request->query('race_id');
        $race = Race::with(['raid', 'raceType'])->findOrFail($raceId);

        return view('team.create', compact('race'));
    }

    /**
     * Store a new team.
     */
    public function store(CreateTeamRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            // Générer un team_id unique
            $teamId = Team::max('team_id') + 1;

            // Créer l'équipe avec le user connecté comme capitaine
            $team = Team::create([
                'team_id' => $teamId,
                'race_id' => $request->race_id,
                'user_id' => Auth::id(),
                'team_name' => $request->team_name,
                'team_image' => null,
                'team_bib_number' => $teamId, // On pourrait générer un dossard unique
                'team_is_paid' => 0.00,
                'team_total_time' => null,
                'team_total_point' => null,
            ]);

            // Ajouter tous les participants
            $participants = $request->input('participants', []);

            foreach ($participants as $userId) {
                DB::table('vik_participates_in')->insert([
                    'team_id' => $team->team_id,
                    'user_id' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Gérer les invitations pour les utilisateurs non inscrits
            $invitations = $request->input('invitations', []);
            foreach ($invitations as $invitation) {
                \Mail::to($invitation['email'])->send(new \App\Mail\TeamInvitation($team, $invitation));
            }

            DB::commit();

            return redirect()->route('teams.show', $team->team_id)
                ->with('success', 'Équipe créée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Search for users (autocomplete API).
     */
    public function searchUsers(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::query()
            ->where(function ($q) use ($query) {
                $q->where('user_firstname', 'LIKE', "%{$query}%")
                    ->orWhere('user_name', 'LIKE', "%{$query}%")
                    ->orWhere('user_email', 'LIKE', "%{$query}%");
            })
            ->select('user_id', 'user_firstname', 'user_name', 'user_email')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->user_id,
                    'name' => "{$user->user_firstname} {$user->user_name}",
                    'email' => $user->user_email,
                ];
            });

        return response()->json($users);
    }

    /**
     * Show a team.
     */
    public function show(string $id): View
    {
        $team = Team::with(['race.raid', 'captain', 'participants'])->findOrFail($id);

        return view('team.show', compact('team'));
    }
}
