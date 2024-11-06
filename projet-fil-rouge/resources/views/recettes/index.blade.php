<x-app :titre="'Liste des Recettes'">
    <h1>Liste des Recettes</h1>

    @if ($recettes->isEmpty())
        <p>Aucune recette disponible.</p>
    @else
        <table border="1">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Catégorie</th>
                <th>Visuel</th>
                <th>Temps de Préparation</th>
                <th>Nombre de Personnes</th>
                <th>Coût</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($recettes as $recette)
                <tr>
                    <td>{{ $recette->id }}</td>
                    <td>{{ $recette->nom }}</td>
                    <td>{{ $recette->description }}</td>
                    <td>{{ $recette->categorie }}</td>
                    <td><img src="{{ $recette->visuel }}" alt="{{ $recette->nom }}" width="50"></td>
                    <td>{{ $recette->temps_preparation }} minutes</td>
                    <td>{{ $recette->nb_personnes }}</td>
                    <td>{{ $recette->cout }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</x-app>
