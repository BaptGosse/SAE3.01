<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyRacesController extends Controller
{
    /**
     * Display a listing of races managed by the authenticated user.
     */
    public function index()
    {
        // Vérifier que l'utilisateur est un responsable de course
        if (!Auth::user()->isRaceOrganizer()) {
            abort(403, 'Accès refusé. Vous devez être responsable de course.');
        }

        // Récupérer toutes les courses de l'utilisateur avec leurs relations
        $races = Auth::user()->managedRaces()
            ->with(['raid', 'teams'])
            ->orderBy('race_start', 'desc')
            ->get();

        // Calculer des statistiques pour chaque course
        $racesWithStats = $races->map(function ($race) {
            return [
                'race' => $race,
                'total_teams' => $race->teams->count(),
                'validated_teams' => $race->teams->filter(fn($team) => $team->isFullyValidated())->count(),
                'distributed_bibs' => $race->teams->filter(fn($team) => $team->team_bib_distributed)->count(),
                'has_bibs_generated' => $race->teams->filter(fn($team) => !empty($team->team_bib_number))->count() > 0,
            ];
        });

        $groupedByRaid = $racesWithStats->groupBy(function ($item) {
            return $item['race']->raid_id;
        });

        return view('race.my-races', [
            'groupedByRaid' => $groupedByRaid,
        ]);
    }
}