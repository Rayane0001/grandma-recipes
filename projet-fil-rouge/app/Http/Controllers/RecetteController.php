<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    public function index()
    {
        // Récupérer toutes les recettes
        $recettes = Recette::all();

        // Retourner la vue avec les recettes
        return view('recettes.index', compact('recettes'));
    }
}
