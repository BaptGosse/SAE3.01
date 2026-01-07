<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Raid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RaidController extends Controller
{
    /**
     * Display a listing of the raids created by the authenticated user.
     */
    public function index()
    {
        // Vérifier que l'utilisateur est un responsable de club
        if (!Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        // Récupérer tous les raids créés par l'utilisateur connecté
        $raids = Raid::where('user_id', Auth::id())
            ->with(['club', 'races'])
            ->orderBy('raid_start', 'desc')
            ->get();

        return view('raids.index', compact('raids'));
    }

    /**
     * Show the form for creating a new raid.
     */
    public function create()
    {
        // Vérifier que l'utilisateur est un responsable de club
        if (!Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        // Récupérer les clubs gérés par l'utilisateur
        $clubs = Auth::user()->ownedClubs;

        // Si l'utilisateur ne gère aucun club
        if ($clubs->isEmpty()) {
            return redirect()->route('home')
                ->with('error', 'Vous devez d\'abord créer un club pour organiser un raid.');
        }

        return view('raids.create', compact('clubs'));
    }

    /**
     * Store a newly created raid in storage.
     */
    public function store(Request $request)
    {
        // Vérifier que l'utilisateur est un responsable de club
        if (!Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        // Validation des données
        $validated = $request->validate([
            'raid_name' => 'required|string|max:32',
            'club_id' => 'required|exists:vik_club,club_id',
            'raid_start_insc' => 'required|date|before:raid_end_insc',
            'raid_end_insc' => 'required|date|before:raid_start',
            'raid_start' => 'required|date|before:raid_end',
            'raid_end' => 'required|date|after:raid_start',
            'raid_contact_info' => 'required|string|max:64',
            'raid_website' => 'nullable|url|max:255',
            'raid_address' => 'nullable|string|max:64',
            'raid_image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ], [
            'raid_name.required' => 'Le nom du raid est obligatoire.',
            'raid_name.max' => 'Le nom du raid ne peut pas dépasser 32 caractères.',
            'club_id.required' => 'Vous devez sélectionner un club.',
            'club_id.exists' => 'Le club sélectionné n\'existe pas.',
            'raid_start_insc.required' => 'La date de début d\'inscription est obligatoire.',
            'raid_start_insc.before' => 'La date de début d\'inscription doit être avant la date de fin.',
            'raid_end_insc.required' => 'La date de fin d\'inscription est obligatoire.',
            'raid_end_insc.before' => 'La date de fin d\'inscription doit être avant le début du raid.',
            'raid_start.required' => 'La date de début du raid est obligatoire.',
            'raid_start.before' => 'La date de début doit être avant la date de fin du raid.',
            'raid_end.required' => 'La date de fin du raid est obligatoire.',
            'raid_end.after' => 'La date de fin doit être après la date de début du raid.',
            'raid_contact_info.required' => 'Les informations de contact sont obligatoires.',
            'raid_contact_info.max' => 'Les informations de contact ne peuvent pas dépasser 64 caractères.',
            'raid_website.url' => 'Le site web doit être une URL valide.',
            'raid_website.max' => 'L\'URL du site web ne peut pas dépasser 255 caractères.',
            'raid_address.max' => 'L\'adresse ne peut pas dépasser 64 caractères.',
            'raid_image.image' => 'Le fichier doit être une image.',
            'raid_image.mimes' => 'L\'image doit être au format: jpeg, jpg, png, gif ou webp.',
            'raid_image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
        ]);

        // Vérifier que le club appartient bien à l'utilisateur
        $club = Club::findOrFail($validated['club_id']);
        if ($club->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez créer un raid que pour vos propres clubs.');
        }

        // Gestion de l'upload de l'image
        $imagePath = null;
        if ($request->hasFile('raid_image')) {
            $file = $request->file('raid_image');
            // Générer un nom unique pour le fichier
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Stocker dans public/images/raids
            $file->move(public_path('images/raids'), $filename);
            $imagePath = $filename;
        }

        // Créer le raid
        $raid = Raid::create([
            'user_id' => Auth::id(),
            'club_id' => $validated['club_id'],
            'raid_name' => $validated['raid_name'],
            'raid_start_insc' => $validated['raid_start_insc'],
            'raid_end_insc' => $validated['raid_end_insc'],
            'raid_start' => $validated['raid_start'],
            'raid_end' => $validated['raid_end'],
            'raid_contact_info' => $validated['raid_contact_info'],
            'raid_website' => $validated['raid_website'],
            'raid_address' => $validated['raid_address'],
            'raid_image' => $imagePath,
        ]);

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été créé avec succès !');
    }

    /**
     * Show the form for editing the specified raid.
     */
    public function edit(Raid $raid)
    {
        // Vérifier que l'utilisateur est le créateur du raid
        if ($raid->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez modifier que vos propres raids.');
        }

        // Récupérer les clubs gérés par l'utilisateur
        $clubs = Auth::user()->ownedClubs;

        return view('raids.edit', compact('raid', 'clubs'));
    }

    /**
     * Update the specified raid in storage.
     */
    public function update(Request $request, Raid $raid)
    {
        // Vérifier que l'utilisateur est le créateur du raid
        if ($raid->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez modifier que vos propres raids.');
        }

        // Validation des données
        $validated = $request->validate([
            'raid_name' => 'required|string|max:32',
            'club_id' => 'required|exists:vik_club,club_id',
            'raid_start_insc' => 'required|date|before:raid_end_insc',
            'raid_end_insc' => 'required|date|before:raid_start',
            'raid_start' => 'required|date|before:raid_end',
            'raid_end' => 'required|date|after:raid_start',
            'raid_contact_info' => 'required|string|max:64',
            'raid_website' => 'nullable|url|max:255',
            'raid_address' => 'nullable|string|max:64',
            'raid_image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ], [
            'raid_name.required' => 'Le nom du raid est obligatoire.',
            'raid_name.max' => 'Le nom du raid ne peut pas dépasser 32 caractères.',
            'club_id.required' => 'Vous devez sélectionner un club.',
            'club_id.exists' => 'Le club sélectionné n\'existe pas.',
            'raid_start_insc.required' => 'La date de début d\'inscription est obligatoire.',
            'raid_start_insc.before' => 'La date de début d\'inscription doit être avant la date de fin.',
            'raid_end_insc.required' => 'La date de fin d\'inscription est obligatoire.',
            'raid_end_insc.before' => 'La date de fin d\'inscription doit être avant le début du raid.',
            'raid_start.required' => 'La date de début du raid est obligatoire.',
            'raid_start.before' => 'La date de début doit être avant la date de fin du raid.',
            'raid_end.required' => 'La date de fin du raid est obligatoire.',
            'raid_end.after' => 'La date de fin doit être après la date de début du raid.',
            'raid_contact_info.required' => 'Les informations de contact sont obligatoires.',
            'raid_contact_info.max' => 'Les informations de contact ne peuvent pas dépasser 64 caractères.',
            'raid_website.url' => 'Le site web doit être une URL valide.',
            'raid_website.max' => 'L\'URL du site web ne peut pas dépasser 255 caractères.',
            'raid_address.max' => 'L\'adresse ne peut pas dépasser 64 caractères.',
            'raid_image.image' => 'Le fichier doit être une image.',
            'raid_image.mimes' => 'L\'image doit être au format: jpeg, jpg, png, gif ou webp.',
            'raid_image.max' => 'L\'image ne peut pas dépasser 2 Mo.',
        ]);

        // Vérifier que le club appartient bien à l'utilisateur
        $club = Club::findOrFail($validated['club_id']);
        if ($club->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez associer un raid qu\'à vos propres clubs.');
        }

        // Gestion de la suppression de l'image
        if ($request->has('remove_image') && $request->remove_image) {
            if ($raid->raid_image && file_exists(public_path('images/raids/' . $raid->raid_image))) {
                unlink(public_path('images/raids/' . $raid->raid_image));
            }
            $validated['raid_image'] = null;
        }
        // Gestion de l'upload d'une nouvelle image
        elseif ($request->hasFile('raid_image')) {
            // Supprimer l'ancienne image si elle existe
            if ($raid->raid_image && file_exists(public_path('images/raids/' . $raid->raid_image))) {
                unlink(public_path('images/raids/' . $raid->raid_image));
            }
            
            $file = $request->file('raid_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/raids'), $filename);
            $validated['raid_image'] = $filename;
        } else {
            // Garder l'image actuelle
            unset($validated['raid_image']);
        }

        // Supprimer remove_image des données à mettre à jour
        unset($validated['remove_image']);

        // Mettre à jour le raid
        $raid->update($validated);

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été modifié avec succès !');
    }

    /**
     * Remove the specified raid from storage.
     */
    public function destroy(Raid $raid)
    {
        // Vérifier que l'utilisateur est le créateur du raid
        if ($raid->user_id !== Auth::id()) {
            abort(403, 'Vous ne pouvez supprimer que vos propres raids.');
        }

        // Vérifier si le raid a des courses associées
        if ($raid->races()->count() > 0) {
            return redirect()->route('raids.index')
                ->with('error', 'Impossible de supprimer ce raid car il contient des courses.');
        }

        // Supprimer l'image si elle existe
        if ($raid->raid_image && file_exists(public_path('images/raids/' . $raid->raid_image))) {
            unlink(public_path('images/raids/' . $raid->raid_image));
        }

        $raid->delete();

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été supprimé avec succès.');
    }

    public function stats($id)
    {
        $raid = \App\Models\Raid::with(['races.teams.user', 'races.teams.members'])->findOrFail($id);

        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('raid.stats', compact('raid'));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
}