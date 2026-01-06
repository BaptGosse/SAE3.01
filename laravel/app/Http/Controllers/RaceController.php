<?php

namespace App\Http\Controllers;

use App\Models\CreateRace;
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
        $difficulties = CreateRace::getDifficulties();
        
        return view('races.create', compact('membres', 'types', 'raids', 'difficulties'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'race_name' => 'required|string',
            'raid_id' => 'required|exists:vik_raid,raid_id',
            'user_id' => 'required|exists:vik_user,user_id',
            'race_difficulty' => 'required',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after:race_start',
            'pricing' => 'required|array',
        ]);

        $race = CreateRace::create($request->except('pricing'));

        foreach ($request->pricing as $price) {
            $race->pricings()->create($price);
        }

        return redirect()->back()->with('success', 'Course créée et associée au raid avec succès !');
    }
}