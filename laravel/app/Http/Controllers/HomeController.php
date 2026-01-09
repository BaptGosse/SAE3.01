<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Raid;
use Illuminate\Http\Request;

/**
 * Controller for the home page and raid display.
 *
 * Handles the main landing page with raids and races listings,
 * filtering by location, difficulty, and age. Supports AJAX pagination
 * for infinite scroll. Also handles individual raid display and statistics.
 */
class HomeController extends Controller
{
    /**
     * Display the home page with raids and races.
     *
     * Supports filtering by location, difficulty, and minimum age.
     * Handles both regular page loads and AJAX requests for pagination.
     *
     * @param  Request  $request  The incoming HTTP request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse View for regular requests, JSON for AJAX
     */
    public function index(Request $request)
    {
        // Handle AJAX requests for pagination (infinite scroll or load more)
        if ($request->ajax()) {

            // Pagination for Raids
            if ($request->has('page_raids')) {
                $raids = Raid::orderBy('raid_start', 'asc')->paginate(3, ['*'], 'page_raids');

                $data = $raids->getCollection()->transform(function ($raid) {
                    return [
                        'id' => $raid->raid_id,
                        'name' => $raid->raid_name,
                        'address' => $raid->raid_address ?? 'Lieu à définir',
                        'date' => $raid->raid_start->format('d/m/Y'),
                        'image' => $raid->raid_image ? asset('images/raids/'.$raid->raid_image) : asset('images/default.jpg'),

                        'is_admin' => auth()->check() && auth()->user()->isAdmin(),
                    ];
                });

                // Return JSON response for frontend dynamic loading
                return response()->json([
                    'data' => $data,
                    'hasMore' => $raids->hasMorePages(),
                ]);
            }

            // Pagination for Races
            if ($request->has('page_races')) {
                $races = Race::orderBy('race_start', 'asc')->paginate(3, ['*'], 'page_races');

                $data = $races->getCollection()->transform(function ($race) {
                    return [
                        'name' => $race->race_name,
                        'difficulty' => $race->race_difficulty,
                        'participants' => $race->race_min_participant.' - '.$race->race_max_participant,
                        'time' => $race->race_start->format('H:i'),
                        'date_day' => $race->race_start->format('d M'),
                        'auth' => auth()->check(),
                    ];
                });

                return response()->json([
                    'data' => $data,
                    'hasMore' => $races->hasMorePages(),
                ]);
            }
        }

        // Initialize queries for standard page load
        $raidsQuery = Raid::query();
        $racesQuery = Race::query();

        // Filter by location (address)
        if ($request->filled('location')) {
            $search = '%'.$request->location.'%';
            $raidsQuery->where('raid_address', 'like', $search);
            $racesQuery->where('race_address', 'like', $search);
        }

        // Filter by race difficulty
        if ($request->filled('difficulty')) {
            $racesQuery->where('race_difficulty', $request->difficulty);
        }

        // Filter by minimum age
        if ($request->filled('min_age')) {
            $minAge = (int) $request->min_age;
            $racesQuery->where('race_min_age', '>=', $minAge);

            // Filtrer les raids qui ont au moins une course accessible pour cet âge
            $raidsQuery->whereHas('races', function ($query) use ($minAge) {
                $query->where('race_min_age', '>=', $minAge);
            });
        }

        // Fetch initial paginated results
        $raids = $raidsQuery->orderBy('raid_start', 'asc')->paginate(3, ['*'], 'page_raids');
        $races = $racesQuery->orderBy('race_start', 'asc')->paginate(3, ['*'], 'page_races');

        return view('home', compact('raids', 'races'));
    }

    public function show($id)
    {
        $raid = Raid::with('races', 'club')->findOrFail($id);

        // For each race, check if the authenticated user is already a participant
        $userParticipations = [];
        if (auth()->check()) {
            foreach ($raid->races as $race) {
                $userParticipations[$race->race_id] = auth()->user()->isParticipantInRace($race->race_id);
            }
        }

        return view('raid.show', compact('raid', 'userParticipations'));
    }

    public function stats($id)
    {
        $raid = \App\Models\Raid::with('races.teams.user')->findOrFail($id);

        // Authorization check: Only admins can view statistics
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Accès non autorisé');
        }

        return view('raid.stats', compact('raid'));
    }
}
