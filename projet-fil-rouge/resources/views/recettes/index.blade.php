<x-app :titre="'Liste des Recettes'">
    <h1>Liste des Recettes</h1>

    <!-- Debug : Affiche le rôle et les permissions -->
    @if(auth()->check())
        <p>Rôle actuel : {{ auth()->user()->role->value ?? 'Aucun' }}</p>
        <p>Test - Peut créer : {{ auth()->user()->can('create', \App\Models\Recette::class) ? 'Oui' : 'Non' }}</p>
        <p>Test - Peut modifier : {{ $recettes->isNotEmpty() && auth()->user()->can('update', $recettes->first()) ? 'Oui' : 'Non' }}</p>
        <p>Test - Peut supprimer : {{ $recettes->isNotEmpty() && auth()->user()->can('delete', $recettes->first()) ? 'Oui' : 'Non' }}</p>
    @else
        <p>Non connecté</p>
    @endif

    @can('create', App\Models\Recette::class)
        <p>Création autorisée</p>
    @else
        <p>Création refusée : rôle {{ auth()->check() ? auth()->user()->role->value : 'Aucun' }}</p>
    @endcan

    <!-- Bouton Ajouter -->
    <div style="text-align: center; margin: 20px;">
        @can('create', App\Models\Recette::class)
            <a href="{{ route('recettes.create') }}" style="background-color: #4CAF50; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Ajouter une nouvelle recette</a>
        @endcan
    </div>

    <!-- Filtrage des recettes -->
    <form method="GET" action="{{ route('recettes.index') }}" style="text-align: center; margin-bottom: 20px;">
        <label for="categorie">Filtrer par catégorie :</label>
        <select name="categorie" id="categorie" onchange="this.form.submit()">
            <option value="All" {{ $categorie === 'All' ? 'selected' : '' }}>Toutes</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" {{ $categorie === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </form>

    <!-- Liste des Recettes -->
    <div class="table-container">
        @if ($recettes->isEmpty())
            <p style="text-align: center; color: #666; padding: 20px;">Aucune recette disponible.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Catégorie</th>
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
                            <a href="{{ route('recettes.show', $recette->id) }}">Détails</a>

                            @can('update', $recette)
                                | <a href="{{ route('recettes.edit', $recette->id) }}">Modifier</a>
                            @else
                                | <span>Modifier (non autorisé)</span>
                            @endcan

                            @can('delete', $recette)
                                | <form id="delete-form-{{ $recette->id }}" action="{{ route('recettes.destroy', $recette->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete({{ $recette->id }})" style="background-color: red; color: white; border: none; padding: 5px 10px; border-radius: 5px;">Supprimer</button>
                                </form>
                            @else
                                | <span>Supprimer (non autorisé)</span>
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(recetteId) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Cette action est irréversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${recetteId}`).submit();
                }
            });
        }
    </script>
</x-app>
