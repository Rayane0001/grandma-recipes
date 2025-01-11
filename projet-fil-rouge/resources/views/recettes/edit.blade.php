<x-app :titre="'Modifier une Recette'">
    <h1>Modifier une Recette</h1>

    @can('update', $recette)
        <form action="{{ route('recettes.update', $recette->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label for="nom">Nom de la recette</label>
                <input type="text" id="nom" name="nom" value="{{ $recette->nom }}" required>
            </div>

            <div>
                <label for="description">Description</label>
                <textarea id="description" name="description" required>{{ $recette->description }}</textarea>
            </div>

            <div>
                <label for="categorie">Catégorie</label>
                <input type="text" id="categorie" name="categorie" value="{{ $recette->categorie }}" required>
            </div>

            <div>
                <label for="temps_preparation">Temps de préparation (en minutes)</label>
                <input type="number" id="temps_preparation" name="temps_preparation" value="{{ $recette->temps_preparation }}">
            </div>

            <div>
                <label for="nb_personnes">Nombre de personnes</label>
                <input type="number" id="nb_personnes" name="nb_personnes" value="{{ $recette->nb_personnes }}">
            </div>

            <div>
                <label for="cout">Coût (1 à 5)</label>
                <input type="number" id="cout" name="cout" value="{{ $recette->cout }}">
            </div>

            <div>
                <label for="visuel">Changer le visuel :</label>
                <input type="file" name="visuel" id="visuel">
            </div>

            <button type="submit">Enregistrer</button>
        </form>
    @endcan

    @cannot('update', $recette)
        <p>Vous n'êtes pas autorisé à modifier cette recette.</p>
    @endcannot
</x-app>
