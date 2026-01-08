<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\Raid;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RaidController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user->isClubManager() && !$user->isRaidOrganizer() && !$user->isAdmin()) {
            abort(403, 'Accès réservé aux responsables ou organisateurs.');
        }

        $query = \App\Models\Raid::with(['club', 'races']);

        if (!$user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                if ($user->isRaidOrganizer()) {
                    $q->orWhere('user_id', $user->user_id);
                }
                if ($user->isClubManager()) {
                    $myClubIds = $user->ownedClubs->pluck('club_id');
                    $q->orWhereIn('club_id', $myClubIds);
                }
            });
        }

        $raids = $query->orderBy('raid_start', 'desc')->get();

        return view('raids.index', compact('raids'));
    }

    public function create(): View
    {
        if (! Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        $clubs = Auth::user()->ownedClubs;

        if ($clubs->isEmpty()) {
            return redirect()->route('home')
                ->with('error', 'Vous devez d\'abord créer un club pour organiser un raid.');
        }

        return view('raids.create', compact('clubs'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Auth::user()->isClubManager()) {
            abort(403, 'Accès réservé aux responsables de club');
        }

        $validated = $request->validate([
            'raid_name' => ['required', 'string', 'max:32'],
            'organizer_id' => ['nullable', 'exists:vik_user,user_id'],
            'organizer_email' => ['nullable', 'email', 'required_without:organizer_id'],
            'organizer_firstname' => ['nullable', 'string', 'required_with:organizer_email'],
            'organizer_lastname' => ['nullable', 'string', 'required_with:organizer_email'],
            'raid_start_insc' => ['required', 'date', 'before:raid_end_insc'],
            'raid_end_insc' => ['required', 'date', 'before:raid_start'],
            'raid_start' => ['required', 'date', 'before:raid_end'],
            'raid_end' => ['required', 'date', 'after:raid_start'],
            'raid_contact_info' => ['required', 'string', 'max:64'],
            'raid_website' => ['nullable', 'url', 'max:255'],
            'raid_address' => ['nullable', 'string', 'max:64'],
            'raid_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
        ], [
            'raid_name.required' => 'Le nom du raid est obligatoire.',
            'raid_name.max' => 'Le nom du raid ne peut pas dépasser 32 caractères.',
            'organizer_id.exists' => 'Le responsable sélectionné n\'existe pas.',
            'organizer_email.email' => 'L\'email doit être valide.',
            'organizer_email.required_without' => 'Vous devez sélectionner un responsable ou entrer un email.',
            'organizer_firstname.required_with' => 'Le prénom est obligatoire si vous entrez un email.',
            'organizer_lastname.required_with' => 'Le nom est obligatoire si vous entrez un email.',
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

        $club = Auth::user()->ownedClubs->first();
        
        if (!$club) {
            return redirect()->route('raids.create')
                ->with('error', 'Vous devez d\'abord créer un club pour organiser un raid.');
        }

        $imagePath = null;
        if ($request->hasFile('raid_image')) {
            $file = $request->file('raid_image');
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/raids'), $filename);
            $imagePath = $filename;
        }

        $organizerId = $validated['organizer_id'] ?? Auth::id();

        $raid = Raid::create([
            'user_id' => $organizerId,
            'club_id' => $club->club_id,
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

        // Attribuer le rôle "Responsable de raid" (role_id = 3) au responsable
        $organizer = User::find($organizerId);
        if ($organizer && !$organizer->hasRole(3)) {
            $organizer->roles()->attach(3);
        }

        if (!$validated['organizer_id'] && $validated['organizer_email']) {
            Mail::to($validated['organizer_email'])->send(
                new \App\Mail\RaidOrganizerInvitation(
                    $raid,
                    [
                        'firstname' => $validated['organizer_firstname'],
                        'lastname' => $validated['organizer_lastname'],
                        'email' => $validated['organizer_email'],
                    ],
                    Auth::user()
                )
            );

            return redirect()->route('raids.index')
                ->with('success', 'Le raid a été créé avec succès ! Une invitation a été envoyée à '.$validated['organizer_email'].'.');
        }

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été créé avec succès !');
    }

    public function edit(Raid $raid): View
    {
        $clubIds = Auth::user()->ownedClubs->pluck('club_id');
        
        if (!$clubIds->contains($raid->club_id)) {
            abort(403, 'Vous ne pouvez modifier que les raids de vos clubs.');
        }

        $clubs = Auth::user()->ownedClubs;

        return view('raids.edit', compact('raid', 'clubs'));
    }

    public function update(Request $request, Raid $raid): RedirectResponse
    {
        $clubIds = Auth::user()->ownedClubs->pluck('club_id');
        
        if (!$clubIds->contains($raid->club_id)) {
            abort(403, 'Vous ne pouvez modifier que les raids de vos clubs.');
        }

        $validated = $request->validate([
            'raid_name' => ['required', 'string', 'max:32'],
            'organizer_id' => ['nullable', 'exists:vik_user,user_id'],
            'organizer_email' => ['nullable', 'email', 'required_without:organizer_id'],
            'organizer_firstname' => ['nullable', 'string', 'required_with:organizer_email'],
            'organizer_lastname' => ['nullable', 'string', 'required_with:organizer_email'],
            'raid_start_insc' => ['required', 'date', 'before:raid_end_insc'],
            'raid_end_insc' => ['required', 'date', 'before:raid_start'],
            'raid_start' => ['required', 'date', 'before:raid_end'],
            'raid_end' => ['required', 'date', 'after:raid_start'],
            'raid_contact_info' => ['required', 'string', 'max:64'],
            'raid_website' => ['nullable', 'url', 'max:255'],
            'raid_address' => ['nullable', 'string', 'max:64'],
            'raid_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'raid_name.required' => 'Le nom du raid est obligatoire.',
            'raid_name.max' => 'Le nom du raid ne peut pas dépasser 32 caractères.',
            'organizer_id.exists' => 'Le responsable sélectionné n\'existe pas.',
            'organizer_email.email' => 'L\'email doit être valide.',
            'organizer_email.required_without' => 'Vous devez sélectionner un responsable ou entrer un email.',
            'organizer_firstname.required_with' => 'Le prénom est obligatoire si vous entrez un email.',
            'organizer_lastname.required_with' => 'Le nom est obligatoire si vous entrez un email.',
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

        if ($request->has('remove_image') && $request->remove_image) {
            if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
                unlink(public_path('images/raids/'.$raid->raid_image));
            }
            $validated['raid_image'] = null;
        } elseif ($request->hasFile('raid_image')) {
            if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
                unlink(public_path('images/raids/'.$raid->raid_image));
            }

            $file = $request->file('raid_image');
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/raids'), $filename);
            $validated['raid_image'] = $filename;
        } else {
            unset($validated['raid_image']);
        }

        unset($validated['remove_image']);
        unset($validated['organizer_email']);
        unset($validated['organizer_firstname']);
        unset($validated['organizer_lastname']);

        if ($validated['organizer_id']) {
            $validated['user_id'] = $validated['organizer_id'];
            
            // Attribuer le rôle "Responsable de raid" (role_id = 3) au nouveau responsable
            $newOrganizer = User::find($validated['organizer_id']);
            if ($newOrganizer && !$newOrganizer->hasRole(3)) {
                $newOrganizer->roles()->attach(3);
            }
        }
        unset($validated['organizer_id']);

        $raid->update($validated);

        if (!$request->organizer_id && $request->organizer_email) {
            Mail::to($request->organizer_email)->send(
                new \App\Mail\RaidOrganizerInvitation(
                    $raid,
                    [
                        'firstname' => $request->organizer_firstname,
                        'lastname' => $request->organizer_lastname,
                        'email' => $request->organizer_email,
                    ],
                    Auth::user()
                )
            );

            return redirect()->route('raids.index')
                ->with('success', 'Le raid a été modifié avec succès ! Une invitation a été envoyée à '.$request->organizer_email.'.');
        }

        return redirect()->route('raids.index')
            ->with('success', 'Le raid a été modifié avec succès !');
    }

    public function destroy(Raid $raid): RedirectResponse
    {
        $clubIds = Auth::user()->ownedClubs->pluck('club_id');
        
        if (!$clubIds->contains($raid->club_id)) {
            abort(403, 'Vous ne pouvez supprimer que les raids de vos clubs.');
        }

        // Supprimer les courses et leurs dépendances
        foreach ($raid->races as $race) {
            // Pour chaque course, supprimer les équipes et leurs participants
            foreach ($race->teams as $team) {
                // Supprimer les participants de l'équipe (table VIK_PARTICIPATES_IN)
                $team->members()->detach();
                
                // Supprimer l'image de l'équipe si elle existe
                if ($team->team_image && file_exists(public_path('images/teams/'.$team->team_image))) {
                    unlink(public_path('images/teams/'.$team->team_image));
                }
                
                // Supprimer l'équipe
                $team->delete();
            }
            
            // Supprimer les catégories de prix de la course
            $race->priceCategories()->delete();
            
            // Supprimer la course
            $race->delete();
        }

        // Supprimer l'image du raid si elle existe
        if ($raid->raid_image && file_exists(public_path('images/raids/'.$raid->raid_image))) {
            unlink(public_path('images/raids/'.$raid->raid_image));
        }

        // Supprimer le raid
        $raid->delete();

        return redirect()->route('raids.index')
            ->with('success', 'Le raid et toutes ses courses ont été supprimés avec succès.');
    }

    public function searchOrganizers(Request $request): JsonResponse
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::query()
            ->where(function ($q) use ($query) {
                $q->where('user_firstname', 'LIKE', "%{$query}%")
                    ->orWhere('user_name', 'LIKE', "%{$query}%")
                    ->orWhere('user_email', 'LIKE', "%{$query}%");
            })
            ->select('user_id', 'user_firstname', 'user_name', 'user_email')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->user_id,
                    'name' => "{$user->user_firstname} {$user->user_name}",
                    'email' => $user->user_email,
                ];
            });

        return response()->json($users);
    }

    public function stats($id)
    {
        $raid = \App\Models\Raid::with(['races.teams.user', 'races.teams.members'])->findOrFail($id);

        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('raid.stats', compact('raid'));
    }

    public function organizerIndex()
    {
        $user = Auth::user();

        if (!$user->isRaidOrganizer() && !$user->isAdmin()) {
            abort(403, 'Accès réservé aux organisateurs de raid.');
        }

        $raids = \App\Models\Raid::where('user_id', $user->user_id)
            ->with(['club', 'races'])
            ->orderBy('raid_start', 'desc')
            ->get();

        return view('raids.organizer', compact('raids'));
    }
}