<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/**
 * Controller for race organizer's race management.
 *
 * Displays races managed by the authenticated user with statistics
 * including team counts, validation status, and bib distribution.
 * Only accessible to users with the "Responsable Course" role.
 */
class MyRacesController extends Controller
{
    /**
     * Display races managed by the authenticated user.
     *
     * Shows all races organized by the user, grouped by raid, with statistics
     * on team counts, validations, and bib number distribution.
     *
     * @return \Illuminate\View\View The races management view
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException If user is not a race organizer
     */
    public function index()
    {
        // Check if the user has the Race Organizer role
        if (! Auth::user()->isRaceOrganizer()) {
            abort(403, 'Accès refusé. Vous devez être responsable de course.');
        }

        // Retrieve all races managed by the user, including raid details and teams
        $races = Auth::user()->managedRaces()
            ->with(['raid', 'teams'])
            ->orderBy('race_start', 'desc')
            ->get();

        // Calculate statistics for each race (teams count, validation status, bib distribution)
        $racesWithStats = $races->map(function ($race) {
            return [
                'race' => $race,
                'total_teams' => $race->teams->count(),
                'validated_teams' => $race->teams->filter(fn ($team) => $team->isFullyValidated())->count(),
                'distributed_bibs' => $race->teams->filter(fn ($team) => $team->team_bib_distributed)->count(),
                'has_bibs_generated' => $race->teams->filter(fn ($team) => ! empty($team->team_bib_number))->count() > 0,
            ];
        });

        // Group the races by their parent Raid ID for display purposes
        $groupedByRaid = $racesWithStats->groupBy(function ($item) {
            return $item['race']->raid_id;
        });

        return view('race.my-races', [
            'groupedByRaid' => $groupedByRaid,
        ]);
    }
}
