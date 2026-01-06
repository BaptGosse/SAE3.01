<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Raid;
use App\Models\Race;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            
            if ($request->has('page_raids')) {
                $raids = Raid::orderBy('raid_start', 'asc')->paginate(3, ['*'], 'page_raids');
                
                $data = $raids->getCollection()->transform(function ($raid) {
                    return [
                        'id' => $raid->raid_id, // <--- AJOUTE CETTE LIGNE (L'ID EST CRUCIAL)
                        'name' => $raid->raid_name,
                        'address' => $raid->raid_address ?? 'Lieu à définir',
                        'date' => $raid->raid_start->format('d/m/Y'),
                        'image' => $raid->raid_image ? asset('images/' . $raid->raid_image) : asset('images/default.jpg'),
                    ];
                });

                return response()->json([
                    'data' => $data,
                    'hasMore' => $raids->hasMorePages()
                ]);
            }

            if ($request->has('page_races')) {
                $races = Race::orderBy('race_start', 'asc')->paginate(3, ['*'], 'page_races');

                $data = $races->getCollection()->transform(function ($race) {
                    return [
                        'name' => $race->race_name,
                        'difficulty' => $race->race_difficulty,
                        'participants' => $race->race_min_participant . ' - ' . $race->race_max_participant,
                        'time' => $race->race_start->format('H:i'),
                        'date_day' => $race->race_start->format('d M'),
                        'auth' => auth()->check(),
                    ];
                });

                return response()->json([
                    'data' => $data,
                    'hasMore' => $races->hasMorePages()
                ]);
            }
        }

        $raidsQuery = Raid::query();
        $racesQuery = Race::query();

        if ($request->filled('location')) {
            $search = '%' . $request->location . '%';
            $raidsQuery->where('raid_address', 'like', $search);
            $racesQuery->where('race_address', 'like', $search);
        }

        if ($request->filled('difficulty')) {
            $racesQuery->where('race_difficulty', $request->difficulty);
        }

        $raids = $raidsQuery->orderBy('raid_start', 'asc')->paginate(3, ['*'], 'page_raids');
        $races = $racesQuery->orderBy('race_start', 'asc')->paginate(3, ['*'], 'page_races');

        return view('home', compact('raids', 'races'));
    }

    public function show($id)
    {
        $raid = Raid::with('races')->findOrFail($id);

        return view('raid.show', compact('raid'));
    }
}