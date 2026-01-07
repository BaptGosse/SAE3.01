<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\RaceType;
use App\Models\User;
use App\Models\Raid;
use Illuminate\Http\Request;

class RaceController extends Controller 
{
    public function create() {
        $membres = User::all();
        $types = RaceType::all();
        $raids = Raid::all();
        
        $difficulties = Race::getDifficulties();
        
        return view('races.create', compact('membres', 'types', 'raids', 'difficulties'));
    }
    public function store(Request $request)
{
    $request->validate([
        'race_name' => 'required|string',
        'raid_id' => 'required',
        'user_id' => 'required',
        'race_difficulty' => 'required',
        'race_start' => 'required|date',
        'race_end' => 'required|date|after:race_start',
    ]);

    $data = $request->all();
    
    // Correction temporaire : assigner un ID si la base ne le fait pas seule
    if (!isset($data['race_id_vik_allocate'])) {
        $data['race_id_vik_allocate'] = time(); // Utilise le timestamp comme ID unique
    }

    Race::create($data);

    // Redirection avec le message de succès
    return redirect()->route('race.create')->with('success', 'La course a été créée avec succès !');
}
}