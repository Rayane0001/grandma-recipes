<x-app :titre="'Liste des Recettes'">
    <h1>Liste des Recettes</h1>
    <a href="{{ route('recettes.create') }}">Ajouter une nouvelle recette</a>

    @if ($recettes->isEmpty())
        <p>Aucune recette disponible.</p>
    @else
        <table border="1">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($recettes as $recette)
                <tr>
                    <td>{{ $recette->id }}</td>
                    <td>{{ $recette->nom }}</td>
                    <td>{{ $recette->description }}</td>
                    <td>{{ $recette->categorie }}</td>
                    <td>
                        <a href="{{ route('recettes.show', $recette->id) }}">Détails</a> |
                        <a href="{{ route('recettes.edit', $recette->id) }}">Modifier</a> |
                        <form action="{{ route('recettes.destroy', $recette->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</x-app>
