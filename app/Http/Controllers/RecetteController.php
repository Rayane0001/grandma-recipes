<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RecetteController extends Controller
{
    /**
     * Constructeur pour appliquer les middlewares.
     */
    public function __construct()
    {
        // Restreindre l'accès aux utilisateurs authentifiés et vérifiés
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Affiche la liste des recettes avec filtres.
     */
    public function index(Request $request)
    {
        $categories = Recette::distinct('categorie')->pluck('categorie'); // Récupère les catégories uniques
        $niveaux = ['Facile', 'Moyen', 'Difficile']; // Exemple de niveaux prédéfinis

        $recettes = Recette::with('ingredients')
            ->when($request->input('categorie'), fn($query, $categorie) => $query->where('categorie', $categorie))
            ->when($request->input('cout'), fn($query, $cout) => $query->where('cout', $cout))
            ->when($request->input('temps'), fn($query, $temps) => $query->where('temps_preparation', '<=', $temps))
            ->get();

        return view('recettes.index', compact('recettes', 'categories', 'niveaux'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle recette.
     */
    public function create()
    {
        $this->authorize('create', Recette::class);

        $ingredients = Ingredient::all(); // Récupère tous les ingrédients disponibles
        return view('recettes.create', compact('ingredients'));
    }

    /**
     * Enregistre une nouvelle recette dans la base de données.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Recette::class);

        $validated = $this->validateRecette($request);

        // Gère le téléchargement de l'image
        if ($request->hasFile('image')) {
            $validated['image'] = $this->handleImageUpload($request->file('image'));
        }

        $validated['user_id'] = auth()->id();

        try {
            // Crée la recette et associe les ingrédients
            $recette = Recette::create($validated);
            $this->syncIngredients($recette, $validated['ingredients'], $validated['quantites']);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création d\'une recette : ' . $e->getMessage());
            return back()->withErrors('Une erreur est survenue lors de la création de la recette.');
        }

        return redirect()->route('recettes.index')->with('success', 'Recette créée avec succès.');
    }

    /**
     * Affiche les détails d'une recette spécifique.
     */
    public function show(Recette $recette)
    {
        $recette->load('ingredients'); // Charge les ingrédients associés
        return view('recettes.show', compact('recette'));
    }

    /**
     * Affiche le formulaire d'édition d'une recette existante.
     */
    public function edit(Recette $recette)
    {
        $this->authorize('update', $recette);

        $ingredients = Ingredient::all(); // Charge tous les ingrédients pour le formulaire
        return view('recettes.edit', compact('recette', 'ingredients'));
    }

    /**
     * Met à jour une recette existante dans la base de données.
     */
    public function update(Request $request, Recette $recette)
    {
        $this->authorize('update', $recette);

        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie' => 'required|string|max:255',
            'temps_preparation' => 'required|integer|min:1',
            'nb_personnes' => 'required|integer|min:1',
            'cout' => 'required|numeric|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id',
            'quantites' => 'required|array',
            'quantites.*' => 'required|string',
        ]);

        // Gérer l'upload de la nouvelle image
        if ($request->hasFile('image')) {
            // Supprime l'ancienne image si elle existe
            if ($recette->image) {
                \Storage::disk('public')->delete($recette->image);
            }

            // Stocke la nouvelle image
            $validated['image'] = $request->file('image')->store('recettes', 'public');
        }

        // Mise à jour de la recette
        $recette->update($validated);

        // Synchronise les ingrédients
        $ingredients = collect($validated['ingredients'])->combine($validated['quantites']);
        $recette->ingredients()->sync([]);
        $ingredients->each(function ($quantite, $ingredientId) use ($recette) {
            $recette->ingredients()->attach($ingredientId, ['quantite' => $quantite]);
        });

        return redirect()->route('recettes.index')->with('success', 'Recette mise à jour avec succès.');
    }

    /**
     * Supprime une recette existante.
     */
    public function destroy(Recette $recette)
    {
        $this->authorize('delete', $recette);

        try {
            $this->deleteImage($recette->image); // Supprime l'image associée
            $recette->ingredients()->detach(); // Détache les relations avec les ingrédients
            $recette->delete();
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression d\'une recette : ' . $e->getMessage());
            return back()->withErrors('Une erreur est survenue lors de la suppression de la recette.');
        }

        return redirect()->route('recettes.index')->with('success', 'Recette supprimée avec succès.');
    }

    /**
     * Affiche les recettes aléatoires.
     */
    public function showRandom()
    {
        $recettes = Recette::inRandomOrder()->take(5)->get();
        $categories = Recette::distinct()->pluck('categorie'); // Récupère les catégories uniques
        return view('recettes.random', compact('recettes', 'categories'));
    }

    /**
     * Affiche les recettes les mieux notées.
     */
    public function topRated()
    {
        $recettes = Recette::orderBy('rating', 'desc')->take(10)->get();
        return view('recettes.top-rated', compact('recettes'));
    }

    /**
     * Affiche les recettes économiques.
     */
    public function showEconomical()
    {
        $recettes = Recette::orderBy('cout', 'asc')->take(5)->get();
        return view('recettes.economiques', compact('recettes'));
    }

    /**
     * Valide les données d'une recette.
     */
    private function validateRecette(Request $request): array
    {
        return $request->validate([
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
    }

    /**
     * Synchronise les ingrédients associés à une recette.
     */
    protected function syncIngredients(Recette $recette, array $ingredients, array $quantites): void
    {
        // Supprime toutes les relations existantes
        $recette->ingredients()->sync([]);

        // Associe les nouveaux ingrédients avec leurs quantités
        $ingredients = collect($ingredients)->combine($quantites);

        $ingredients->each(function ($quantite, $ingredientId) use ($recette) {
            $recette->ingredients()->attach($ingredientId, ['quantite' => $quantite]);
        });
    }

    /**
     * Gère le téléchargement d'une image.
     */
    protected function handleImageUpload($image): string
    {
        return $image->store('recettes', 'public');
    }

    /**
     * Supprime une image existante.
     */
    protected function deleteImage(?string $imagePath): void
    {
        if ($imagePath && \Storage::disk('public')->exists($imagePath)) {
            \Storage::disk('public')->delete($imagePath);
        }
    }

    public function addRating(Request $request, Recette $recette)
    {
        // Valider la note envoyée par l'utilisateur
        $validated = $request->validate([
            'note' => 'required|numeric|min:0|max:5', // La note doit être entre 0 et 5
        ]);

        // Ajouter ou mettre à jour l'avis de l'utilisateur pour cette recette
        $recette->ratings()->updateOrCreate(
            ['user_id' => auth()->id()], // Vérifie si l'utilisateur a déjà noté cette recette
            ['note' => $validated['note']] // Met à jour ou crée une nouvelle note
        );

        // Met à jour la moyenne des notes de la recette
        $recette->updateAverageRating();

        return back()->with('success', 'Votre avis a été enregistré avec succès !');
    }

}
