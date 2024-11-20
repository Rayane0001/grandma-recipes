<x-app :titre="'Détails de la Recette'">
    <h1>Détails de la Recette</h1>

    <p><strong>Nom :</strong> {{ $recette->nom }}</p>
    <p><strong>Description :</strong> {{ $recette->description }}</p>
    <p><strong>Catégorie :</strong> {{ $recette->categorie }}</p>
    <p><strong>Temps de préparation :</strong> {{ $recette->temps_preparation ?? 'Non spécifié' }}</p>
    <p><strong>Nombre de personnes :</strong> {{ $recette->nb_personnes ?? 'Non spécifié' }}</p>
    <p><strong>Coût :</strong> {{ $recette->cout ?? 'Non spécifié' }}</p>

    <a href="{{ route('recettes.index') }}">Retour à la liste des recettes</a>
</x-app>
