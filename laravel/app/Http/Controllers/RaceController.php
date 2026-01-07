<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\Request;

class RaceController extends Controller 
{
    public function create(Request $request) 
    {
        $raidId = $request->query('raid_id');

        if (!$raidId) {
            abort(404);
        }

        $raid = Raid::findOrFail($raidId);

        if (auth()->user()->user_id !== $raid->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $membres = User::all();
        
        // CORRECTION ICI : 'race.create' (singulier)
        return view('race.create', compact('raid', 'membres'));
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'race_name' => 'required|string',
            'raid_id' => 'required|exists:vik_raid,raid_id',
            'user_id' => 'required|exists:vik_user,user_id',
            'race_difficulty' => 'required',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after:race_start',
        ]);

        $data = $request->all();

        $data['race_min_participant'] = $data['race_min_participant'] ?? 1;
        $data['race_address'] = $data['race_address'] ?? 'Non spécifiée';
        $data['race_min_age'] = $data['race_min_age'] ?? 0;
        $data['race_limit_age'] = $data['race_limit_age'] ?? 99;
        
        $data['race_puce'] = $request->has('race_puce') ? 1 : 0;

        if (!isset($data['race_id_vik_allocate'])) {
            $data['race_id_vik_allocate'] = 1; 
        }

        Race::create($data);

        return redirect()->route('raids.organizer')->with('success', 'La course a été créée avec succès !');
    }

    public function edit($id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }
        
        $raid = $race->raid;
        $membres = User::all(); 
        
        // CORRECTION ICI : 'race.edit' (singulier)
        return view('race.edit', compact('race', 'raid', 'membres'));
    }

    public function update(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'race_name' => 'required|string|max:100',
            'race_difficulty' => 'required',
            'race_address' => 'required',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after:race_start',
        ]);

        $race->update($request->all());

        $race->race_puce = $request->has('race_puce') ? 1 : 0;
        $race->save();

        return redirect()->route('raids.organizer')
            ->with('success', 'La course a été modifiée avec succès.');
    }
}