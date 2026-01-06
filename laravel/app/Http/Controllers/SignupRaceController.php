<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Race;

class SignupRaceController extends Controller
{
    public function register($id){
        $race = Race::findOrFail($id);
        return view("race.signupRace", compact("race"));
    }
}
