<x-app :titre="'Détails de la Recette'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-extrabold text-center mb-8 text-gray-800">Détails de la Recette</h1>

        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ $recette->nom }}</h3>
            <p class="mb-2"><strong>Description :</strong> {{ $recette->description }}</p>
            <p class="mb-2"><strong>Catégorie :</strong> {{ $recette->categorie }}</p>
            <p class="mb-2"><strong>Temps de préparation :</strong> {{ $recette->temps_preparation ?? 'Non spécifié' }} minutes</p>
            <p class="mb-2"><strong>Nombre de personnes :</strong> {{ $recette->nb_personnes ?? 'Non spécifié' }}</p>
            <p class="mb-2"><strong>Coût :</strong> {{ $recette->cout ?? 'Non spécifié' }}</p>
            <p class="mb-2"><strong>Créée par :</strong> {{ $recette->user->name }}</p>
            <p class="mb-2"><strong>ID :</strong> {{ $recette->id }}</p>

            <div class="mt-4">
                <h4 class="text-lg font-bold text-gray-700 mb-2">Ingrédients :</h4>
                <ul class="list-disc pl-6">
                    @foreach($recette->ingredients as $ingredient)
                        <li class="text-gray-600">
                            {{ $ingredient->nom }} - {{ $ingredient->pivot->quantite }}
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($recette->image)
                <div class="mt-6">
                    <h4 class="text-lg font-bold text-gray-700 mb-2">Image de la Recette :</h4>
                    <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}" class="rounded-lg shadow-md w-full max-w-sm">
                </div>
            @endif
        </div>

        <div class="mt-6 flex space-x-4">
            <a href="{{ route('recettes.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Retour à la liste des recettes</a>
            @can('update', $recette)
                <a href="{{ route('recettes.edit', $recette->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">Modifier</a>
            @endcan
            @can('delete', $recette)
                <form id="delete-form-{{ $recette->id }}" action="{{ route('recettes.destroy', $recette->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete({{ $recette->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                        Supprimer
                    </button>
                </form>
            @endcan
        </div>
    </div>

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
