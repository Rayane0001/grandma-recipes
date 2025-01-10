<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class RecetteController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer la catégorie sélectionnée depuis l'input ou le cookie
        $categorie = $request->input('categorie', Cookie::get('categorie', 'All'));

        // Si "All" est sélectionné, afficher toutes les recettes et oublier le cookie
        if ($categorie === 'All') {
            $recettes = Recette::all();
            Cookie::queue(Cookie::forget('categorie'));
        } else {
            // Sinon, filtrer les recettes par catégorie et sauvegarder le cookie
            $recettes = Recette::where('categorie', $categorie)->get();
            Cookie::queue('categorie', $categorie, 10); // Durée en minutes
        }

        // Récupérer toutes les catégories pour le filtre
        $categories = Recette::select('categorie')->distinct()->pluck('categorie');

        // Retourner la vue avec les recettes, catégories et le critère sélectionné
        return view('recettes.index', compact('recettes', 'categories', 'categorie'));
    }

    // Méthode pour afficher le formulaire de création de recette
    public function create()
    {
        return view('recettes.create');
    }

    public function store(Request $request)
    {
        // Vérifie si l'utilisateur peut créer une recette
        $this->authorize('create', Recette::class);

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

    public function update(Request $request, Recette $recette)
    {
        // Vérifie si l'utilisateur peut modifier la recette
        if (Gate::denies('update-recette', $recette)) {
            return redirect()->route('recettes.show', ['recette' => $recette->id])
                ->with('error', 'Vous n\'êtes pas autorisé à modifier cette recette.');
        }

        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'visuel' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Suppression de l'ancien visuel s'il existe et s'il est remplacé
        if ($request->hasFile('visuel') && $request->file('visuel')->isValid()) {
            // Suppression de l'ancien visuel si nécessaire
            if ($recette->visuel) {
                Storage::delete($recette->visuel);
            }

            // Téléchargement du nouveau visuel
            $path = $request->file('visuel')->store('images');
            $validated['visuel'] = $path;
        }

        // Mise à jour de la recette
        $recette->update($validated);

        // Message de succès et redirection vers la liste des recettes
        return redirect()->route('recettes.index')
            ->with('type', 'primary')
            ->with('msg', 'Recette mise à jour avec succès !');
    }

    // Méthode pour supprimer une recette
    public function destroy(Request $request, int $recetteId)
    {
        // Récupérer la recette par son ID
        $recette = Recette::findOrFail($recetteId);

        // Vérifie si l'utilisateur peut supprimer la recette
        if (Gate::denies('delete-recette', $recette)) {
            return redirect()->route('recettes.show', $recette->id)
                ->with('error', 'Impossible de supprimer cette recette');
        }

        // Suppression de la recette
        $recette->delete();

        // Message de succès et redirection vers la liste des recettes
        return redirect()->route('recettes.index')
            ->with('success', 'Recette supprimée avec succès');
    }
}
