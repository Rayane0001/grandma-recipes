<x-app :titre="'Détails de la Recette'">
    <h1>Détails de la Recette</h1>

    <p><strong>Nom :</strong> {{ $recette->nom }}</p>
    <p><strong>Description :</strong> {{ $recette->description }}</p>

    <a href="{{ route('recettes.index') }}">Retour à la liste des recettes</a>
</x-app>
