<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    /**
     * Constructeur pour appliquer les middlewares.
     */
    public function __construct()
    {
        // S'assurer que tous les utilisateurs authentifiés et vérifiés peuvent accéder aux méthodes
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Affiche la liste des recettes.
     */
    public function index(Request $request)
    {
        $categorie = $request->input('categorie', 'All');
        $categories = Recette::select('categorie')->distinct()->pluck('categorie');

        $recettes = $categorie === 'All'
            ? Recette::with('user')->get()
            : Recette::with('user')->where('categorie', $categorie)->get();

        return view('recettes.index', compact('recettes', 'categories', 'categorie'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle recette.
     */
    public function create()
    {
        $this->authorize('create', Recette::class);
        return view('recettes.create');
    }

    /**
     * Enregistre une nouvelle recette dans la base de données.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Recette::class);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'required|integer|min:1',
            'nb_personnes' => 'required|integer|min:1',
            'cout' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('recettes', 'public');
        }

        $validated['user_id'] = auth()->id();

        Recette::create($validated);

        return redirect()->route('recettes.index')->with('success', 'Recette créée avec succès.');
    }

    /**
     * Affiche les détails d'une recette spécifique.
     */
    public function show(Recette $recette)
    {
        return view('recettes.show', compact('recette'));
    }

    /**
     * Affiche le formulaire d'édition d'une recette existante.
     */
    public function edit(Recette $recette)
    {
        $this->authorize('update', $recette);
        return view('recettes.edit', compact('recette'));
    }

    /**
     * Met à jour une recette existante dans la base de données.
     */
    public function update(Request $request, Recette $recette)
    {
        $this->authorize('update', $recette);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'required|integer|min:1',
            'nb_personnes' => 'required|integer|min:1',
            'cout' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($recette->image) {
                \Storage::disk('public')->delete($recette->image);
            }
            $validated['image'] = $request->file('image')->store('recettes', 'public');
        }

        $recette->update($validated);

        return redirect()->route('recettes.index')->with('success', 'Recette mise à jour avec succès.');
    }

    /**
     * Supprime une recette existante de la base de données.
     */
    public function destroy(Recette $recette)
    {
        $this->authorize('delete', $recette);

        // Supprimer l'image associée à la recette si elle existe
        if ($recette->image) {
            \Storage::disk('public')->delete($recette->image);
        }

        $recette->delete();

        return redirect()->route('recettes.index')->with('success', 'Recette supprimée avec succès.');
    }
}
