<?php

namespace App\Http\Controllers;

use App\Models\Race;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RaceController extends Controller 
{
    /**
     * Affiche le formulaire de création
     */
    public function create(Request $request) 
    {
        $raidId = $request->query('raid_id');

        if (!$raidId) {
            abort(404, "Aucun raid sélectionné.");
        }

        $raid = Raid::findOrFail($raidId);

        // Sécurité : Seul le responsable du raid ou un admin peut créer une course
        if (auth()->user()->user_id !== $raid->user_id && !auth()->user()->isAdmin()) {
            abort(403, "Vous n'êtes pas autorisé à gérer ce raid.");
        }

        $membres = User::orderBy('user_name')->get();
        
        return view('race.create', compact('raid', 'membres'));
    }

    /**
     * Enregistre la nouvelle course dans la BDD
     */
    public function store(Request $request) 
    {
        // 1. Validation des données
        $request->validate([
            'race_name' => 'required|string|max:100',
            'raid_id' => 'required|exists:vik_raid,raid_id',
            'user_id' => 'required|exists:vik_user,user_id', // Le responsable
            'race_type' => 'required',
            'race_difficulty' => 'required',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after_or_equal:race_start',
            'race_min_age' => 'required|integer|min:0',
            'race_limit_age' => 'required|integer|gte:race_min_age',
        ]);

        $data = $request->all();

        // 2. Formatage des données spécifiques
        // Checkbox : si cochée = 1, sinon = 0
        $data['race_puce'] = $request->has('race_puce') ? 1 : 0;

        // Gestion des valeurs par défaut si vides
        $data['race_address'] = $data['race_address'] ?? 'Non spécifiée';
        $data['race_min_participant'] = $data['race_min_participant'] ?? 1;
        
        // IMPORTANT : Pour satisfaire la contrainte de clé étrangère existante dans ta BDD
        if (!isset($data['race_id_vik_allocate'])) {
            $data['race_id_vik_allocate'] = 1; 
        }

        // 3. Création de la course
        Race::create($data);

        // 4. Attribution du rôle "Organisateur de course"
        $this->assignOrganizerRole($data['user_id']);

        return redirect()->route('raids.organizer')
            ->with('success', 'La course a été créée et le responsable a reçu ses droits !');
    }

    /**
     * Affiche le formulaire de modification
     */
    public function edit($id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && !auth()->user()->isAdmin()) {
            abort(403, "Accès interdit.");
        }
        
        $raid = $race->raid;
        $membres = User::orderBy('user_name')->get(); 
        
        return view('race.edit', compact('race', 'raid', 'membres'));
    }

    /**
     * Met à jour la course existante
     */
    public function update(Request $request, $id)
    {
        $race = Race::findOrFail($id);

        if (auth()->user()->user_id !== $race->raid->user_id && !auth()->user()->isAdmin()) {
            abort(403, "Accès interdit.");
        }

        // 1. Validation
        $request->validate([
            'race_name' => 'required|string|max:100',
            'user_id' => 'required|exists:vik_user,user_id',
            'race_start' => 'required|date',
            'race_end' => 'required|date|after_or_equal:race_start',
        ]);

        $data = $request->all();

        // 2. Gestion de la case à cocher (obligatoire en update sinon ça repasse à 0)
        $data['race_puce'] = $request->has('race_puce') ? 1 : 0;

        // 3. Mise à jour
        $race->update($data);

        // 4. Attribution du rôle si le responsable change ou si on force la mise à jour
        if ($request->has('user_id')) {
            $this->assignOrganizerRole($request->user_id);
        }

        return redirect()->route('raids.organizer')
            ->with('success', 'La course a été modifiée avec succès.');
    }


    private function assignOrganizerRole($userId)
    {
        $role = DB::table('vik_role')
            ->where('role_name', 'Responsable Course')
            ->first();

        if (!$role) {
            return;
        }

        $exists = DB::table('vik_has')
            ->where('role_id', $role->role_id)
            ->where('user_id', $userId)
            ->exists();

        if (!$exists) {
            DB::table('vik_has')->insert([
                'role_id' => $role->role_id,
                'user_id' => $userId
            ]);
        }
    }
}