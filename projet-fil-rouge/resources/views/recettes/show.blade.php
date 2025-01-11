<!-- resources/views/recettes/show.blade.php -->

<x-app :titre="'Détails de la Recette'">
    <div class="container mt-4">
        <h1 class="mb-4">Détails de la Recette</h1>

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $recette->nom }}</h3>
                <p class="card-text"><strong>Description :</strong> {{ $recette->description }}</p>
                <p class="card-text"><strong>Catégorie :</strong> {{ $recette->categorie }}</p>
                <p class="card-text"><strong>Temps de préparation :</strong> {{ $recette->temps_preparation ?? 'Non spécifié' }}</p>
                <p class="card-text"><strong>Nombre de personnes :</strong> {{ $recette->nb_personnes ?? 'Non spécifié' }}</p>
                <p class="card-text"><strong>Coût :</strong> {{ $recette->cout ?? 'Non spécifié' }}</p>
                <p class="card-text"><strong>Créée par :</strong> {{ $recette->user->name }}</p>
                <p class="card-text"><strong>ID :</strong> {{ $recette->id }}</p>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('recettes.index') }}" class="btn btn-secondary">Retour à la liste des recettes</a>

            @can('update', $recette)
                <a href="{{ route('recettes.edit', $recette->id) }}" class="btn btn-primary">Modifier</a>
            @endcan

            @can('delete', $recette)
                <form id="delete-form-{{ $recette->id }}" action="{{ route('recettes.destroy', $recette->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete({{ $recette->id }})" class="btn btn-danger">Supprimer</button>
                </form>
            @endcan
        </div>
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
