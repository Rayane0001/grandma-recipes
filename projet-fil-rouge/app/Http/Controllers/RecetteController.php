<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class RecetteController extends Controller
{
    public function index(Request $request)
    {
        // Récupération et filtre par catégorie avec cookies
        $categorie = $request->input('categorie', Cookie::get('categorie', 'All'));

        if ($categorie === 'All') {
            $recettes = Recette::all();
            Cookie::queue(Cookie::forget('categorie'));
        } else {
            $recettes = Recette::where('categorie', $categorie)->get();
            Cookie::queue('categorie', $categorie, 10);
        }

        $categories = Recette::distinct('categorie')->pluck('categorie');

        return view('recettes.index', compact('recettes', 'categorie', 'categories'));
    }

    public function store(Request $request)
    {
        // Validation et création de la recette
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
        ]);

        $recette = Recette::create($validated);

        // Message de succès
        return redirect()->route('recettes.index')
            ->with('type', 'primary')
            ->with('msg', 'Recette ajoutée avec succès !');
    }
}
