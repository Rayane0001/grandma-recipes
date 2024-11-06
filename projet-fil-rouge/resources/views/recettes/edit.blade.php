<x-app :titre="'Modifier une Recette'">
    <h1>Modifier la Recette</h1>

    <form action="{{ route('recettes.update', $recette->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" value="{{ $recette->nom }}" required><br>

        <label for="description">Description :</label>
        <textarea name="description" id="description" required>{{ $recette->description }}</textarea><br>

        <button type="submit">Mettre à jour</button>
    </form>
</x-app>
