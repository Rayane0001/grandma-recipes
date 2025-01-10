<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
        $categories = Recette::select('categorie')->distinct()->pluck('categorie');
        $niveaux = ['Facile', 'Moyen', 'Difficile']; // Exemple de niveaux prédéfinis

        $recettes = Recette::with('ingredients')
            ->when($request->input('categorie'), function ($query, $categorie) {
                $query->where('categorie', $categorie);
            })
            ->when($request->input('cout'), function ($query, $cout) {
                $query->where('cout', $cout);
            })
            ->when($request->input('temps'), function ($query, $temps) {
                $query->where('temps_preparation', '<=', $temps);
            })
            ->get();

        return view('recettes.index', compact('recettes', 'categories', 'niveaux'));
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
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id',
            'quantites' => 'required|array',
            'quantites.*' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('recettes', 'public');
        }

        $validated['user_id'] = auth()->id();

        // Créer la recette
        $recette = Recette::create($validated);

        // Associer les ingrédients avec les quantités
        $ingredients = collect($validated['ingredients'])->combine($validated['quantites']);
        $ingredients->each(function ($quantite, $ingredientId) use ($recette) {
            $recette->ingredients()->attach($ingredientId, ['quantite' => $quantite]);
        });

        return redirect()->route('recettes.index')->with('success', 'Recette créée avec succès.');
    }

    /**
     * Affiche les détails d'une recette spécifique.
     */
    public function show(Recette $recette)
    {
        $recette->load('ingredients'); // Charger les ingrédients associés
        return view('recettes.show', compact('recette'));
    }

    /**
     * Affiche le formulaire d'édition d'une recette existante.
     */
    public function edit(Recette $recette)
    {
        $this->authorize('update', $recette);

        $recette->load('ingredients'); // Charger les relations pour l'édition
        $ingredients = Ingredient::all();
        return view('recettes.edit', compact('recette', 'ingredients'));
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
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id',
            'quantites' => 'required|array',
            'quantites.*' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($recette->image) {
                \Storage::disk('public')->delete($recette->image);
            }
            $validated['image'] = $request->file('image')->store('recettes', 'public');
        }

        $recette->update($validated);

        // Mettre à jour les ingrédients
        $ingredients = collect($validated['ingredients'])->combine($validated['quantites']);
        $recette->ingredients()->sync([]);
        $ingredients->each(function ($quantite, $ingredientId) use ($recette) {
            $recette->ingredients()->attach($ingredientId, ['quantite' => $quantite]);
        });

        return redirect()->route('recettes.index')->with('success', 'Recette mise à jour avec succès.');
    }

    /**
     * Supprime une recette existante de la base de données.
     */
    public function destroy(Recette $recette)
    {
        $this->authorize('delete', $recette);

        if ($recette->image) {
            \Storage::disk('public')->delete($recette->image);
        }

        $recette->ingredients()->detach(); // Détacher les ingrédients
        $recette->delete();

        return redirect()->route('recettes.index')->with('success', 'Recette supprimée avec succès.');
    }

    /**
     * Affiche le formulaire de création d'une nouvelle recette.
     */
    public function create()
    {
        $this->authorize('create', Recette::class);

        // Récupérer tous les ingrédients disponibles pour les afficher dans le formulaire
        $ingredients = Ingredient::all();

        return view('recettes.create', compact('ingredients'));
    }

    public function showByCategory(string $categorie)
    {
        $recettes = Recette::with('ingredients')
            ->where('categorie', $categorie)
            ->get();

        return view('recettes.categorie', compact('recettes', 'categorie'));
    }

    public function showRandom()
    {
        $recettes = Recette::inRandomOrder()->take(5)->get();
        return view('recettes.random', compact('recettes'));
    }


    public function topRated()
    {
        $recettes = Recette::orderBy('rating', 'desc')->take(10)->get();
        return view('recettes.top-rated', compact('recettes'));
    }


    public function showEconomical()
    {
        $recettes = Recette::orderBy('cout', 'asc')->take(5)->get();
        return view('recettes.economiques', compact('recettes'));
    }
}
