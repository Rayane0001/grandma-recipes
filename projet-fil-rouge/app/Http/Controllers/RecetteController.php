<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class RecetteController extends Controller
{
    public function index(Request $request)
    {
        // Récupération des recettes avec gestion des cookies de catégorie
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

    // Méthode pour afficher le formulaire de création de recette
    public function create()
    {
        return view('recettes.create');
    }

    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'nullable|integer|min:1',
            'nb_personnes' => 'nullable|integer|min:1',
            'cout' => 'nullable|integer|min:1|max:5',
        ]);

        // Création de la recette
        Recette::create($validated);

        // Message de succès et redirection vers la liste des recettes
        return redirect()->route('recettes.index')
            ->with('type', 'primary')
            ->with('msg', 'Recette ajoutée avec succès !');
    }

    public function show($id)
    {
        // Récupérer la recette par son ID
        $recette = Recette::findOrFail($id);

        // Retourner la vue avec les détails de la recette
        return view('recettes.show', compact('recette'));
    }

    public function edit($id)
    {
        // Récupérer la recette par son ID
        $recette = Recette::findOrFail($id);

        // Retourner la vue pour modifier la recette
        return view('recettes.edit', compact('recette'));
    }
    public function update(Request $request, $id)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'nullable|integer|min:1',
            'nb_personnes' => 'nullable|integer|min:1',
            'cout' => 'nullable|integer|min:1|max:5',
        ]);

        // Mise à jour de la recette
        $recette = Recette::findOrFail($id);
        $recette->update($validated);

        // Message de succès et redirection vers la liste des recettes
        return redirect()->route('recettes.index')
            ->with('type', 'primary')
            ->with('msg', 'Recette modifiée avec succès !');
    }
}
