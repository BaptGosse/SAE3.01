<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Raid; // Import du modèle Raid
use App\Models\Race; // Import du modèle Race (Course)

class HomeController extends Controller
{
    public function index()
{
    $raids = Raid::all(); // ou ta requête personnalisée
    $races = Race::all();

    // La méthode compact() crée le paquet cadeau pour la vue
    return view('home', compact('raids', 'races'));
}
}