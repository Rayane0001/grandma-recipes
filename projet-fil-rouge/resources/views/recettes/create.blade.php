<x-app :titre="'Ajouter une Recette'">
    <h1>Ajouter une Nouvelle Recette</h1>

    @auth
        <!-- Formulaire d'ajout de recette uniquement pour les utilisateurs connectés -->
        @can('create', \App\Models\Recette::class)
            <form action="{{ route('recettes.store') }}" method="POST">
                @csrf

                <div>
                    <label for="nom">Nom de la recette</label>
                    <input type="text" id="nom" name="nom" required>
                </div>

                <div>
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                </div>

                <div>
                    <label for="categorie">Catégorie</label>
                    <input type="text" id="categorie" name="categorie" required>
                </div>

                <div>
                    <label for="temps_preparation">Temps de préparation (en minutes)</label>
                    <input type="number" id="temps_preparation" name="temps_preparation" min="1">
                </div>

                <div>
                    <label for="nb_personnes">Nombre de personnes</label>
                    <input type="number" id="nb_personnes" name="nb_personnes" min="1">
                </div>

                <div>
                    <label for="cout">Coût (1 à 5)</label>
                    <input type="number" id="cout" name="cout" min="1" max="5">
                </div>

                <button type="submit">Enregistrer</button>
            </form>
        @else
            <p>Vous n'êtes pas autorisé à ajouter une recette.</p>
        @endcan
    @endauth

    @guest
        <!-- Message si l'utilisateur n'est pas connecté -->
        <p>Vous devez être connecté pour ajouter une recette.</p>
        <a href="{{ route('login') }}">Se connecter</a> ou
        <a href="{{ route('register') }}">S'enregistrer</a>
    @endguest
</x-app>
