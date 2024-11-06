<x-app :titre="'Ajouter une Recette'">
    <h1>Ajouter une Nouvelle Recette</h1>

    <form action="{{ route('recettes.store') }}" method="POST">
        @csrf
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" required><br>

        <label for="description">Description :</label>
        <textarea name="description" id="description" required></textarea><br>

        <button type="submit">Enregistrer</button>
    </form>
</x-app>
