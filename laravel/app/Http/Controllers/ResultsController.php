<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class ResultsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();



$participations = Team::whereHas('participants', function($query) use ($userId) {
    $query->where('vik_participates_in.user_id', $userId); 
})->with('race')->get();

        foreach ($participations as $team) {
            $team->rank = $this->calculateRank($team);
        }

        return view('results', compact('participations')); 
    }

    private function calculateRank($team): int
        {
            $points = $team->team_total_point ?? 0;
            $time = $team->team_total_time ?? 9999999;

            return Team::where('race_id', $team->race_id)
                ->where(function($q) use ($points, $time) {
                    $q->where('team_total_point', '>', $points)
                    ->orWhere(function($q2) use ($points, $time) {
                        $q2->where('team_total_point', $points)
                            ->where('team_total_time', '<', $time);
                    });
                })
                ->where('team_id', '!=', $team->team_id) // ← minuscules !
                ->count() + 1;
        }
}