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
    public function store(Request $request) {
    // Validation des champs essentiels
    $validated = $request->validate([
        'race_name' => 'required|string',
        'raid_id' => 'required|exists:vik_raid,raid_id',
        'user_id' => 'required|exists:vik_user,user_id',
        'race_difficulty' => 'required',
        'race_start' => 'required|date',
        'race_end' => 'required|date|after:race_start',
    ]);

    $data = $request->all();

    // Corrections pour les erreurs NOT NULL détectées
    $data['race_min_participant'] = $data['race_min_participant'] ?? 1; //
    $data['race_address'] = $data['race_address'] ?? 'Non spécifiée';   //
    $data['race_min_age'] = $data['race_min_age'] ?? 0;               //
    $data['race_limit_age'] = $data['race_limit_age'] ?? 99;
    
    // Conversion de la checkbox puce pour SQLite
    $data['race_puce'] = $request->has('race_puce') ? 1 : 0;

    // Correction pour l'ID de liaison RaceType (Compétitif/Loisir)
    if (!isset($data['race_id_vik_allocate'])) {
        $data['race_id_vik_allocate'] = 1; 
    }

    Race::create($data);

    return redirect()->route('race.create')->with('success', 'La course a été créée avec succès !');
}
}