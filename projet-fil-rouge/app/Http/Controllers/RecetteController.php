<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    /**
     * Affiche la liste des recettes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $categorie = $request->input('categorie', 'All');
        $categories = Recette::select('categorie')->distinct()->pluck('categorie');

        $recettes = $categorie === 'All'
            ? Recette::all()
            : Recette::where('categorie', $categorie)->get();

        return view('recettes.index', compact('recettes', 'categories', 'categorie'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle recette.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $this->authorize('create', Recette::class);
        return view('recettes.create');
    }

    /**
     * Enregistre une nouvelle recette dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->authorize('create', Recette::class);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'nullable|integer',
            'nb_personnes' => 'nullable|integer',
            'cout' => 'nullable|numeric',
        ]);

        $recette = new Recette($validated);
        $recette->user_id = auth()->id();
        $recette->save();

        return redirect()->route('recettes.index')->with('success', 'Recette créée avec succès.');
    }

    /**
     * Affiche les détails d'une recette spécifique.
     *
     * @param  \App\Models\Recette  $recette
     * @return \Illuminate\View\View
     */
    public function show(Recette $recette)
    {
        return view('recettes.show', compact('recette'));
    }

    /**
     * Affiche le formulaire d'édition d'une recette existante.
     *
     * @param  \App\Models\Recette  $recette
     * @return \Illuminate\View\View
     */
    public function edit(Recette $recette)
    {
        $this->authorize('update', $recette);
        return view('recettes.edit', compact('recette'));
    }

    /**
     * Met à jour une recette existante dans la base de données.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Recette  $recette
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Recette $recette)
    {
        $this->authorize('update', $recette);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'nullable|integer',
            'nb_personnes' => 'nullable|integer',
            'cout' => 'nullable|numeric',
        ]);

        $recette->update($validated);

        return redirect()->route('recettes.index')->with('success', 'Recette mise à jour avec succès.');
    }

    /**
     * Supprime une recette existante de la base de données.
     *
     * @param  \App\Models\Recette  $recette
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Recette $recette)
    {
        $this->authorize('delete', $recette);
        $recette->delete();

        return redirect()->route('recettes.index')->with('success', 'Recette supprimée avec succès.');
    }
}
