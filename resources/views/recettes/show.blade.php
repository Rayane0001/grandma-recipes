<x-app :titre="'Détails de la Recette'">
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-4xl font-extrabold text-center mb-12 text-gray-800">Détails de la Recette</h1>

        <div class="bg-white shadow-lg rounded-lg p-8 max-w-4xl mx-auto">
            <!-- Titre de la recette -->
            <h3 class="text-3xl font-bold text-gray-800 mb-6">{{ $recette->nom }}</h3>

            <!-- Informations principales -->
            <div class="space-y-4 text-gray-700">
                <p><strong class="font-semibold">Description :</strong> {{ $recette->description }}</p>
                <p><strong class="font-semibold">Catégorie :</strong> {{ $recette->categorie }}</p>
                <p><strong class="font-semibold">Temps de préparation :</strong> {{ $recette->temps_preparation ?? 'Non spécifié' }} minutes</p>
                <p><strong class="font-semibold">Nombre de personnes :</strong> {{ $recette->nb_personnes ?? 'Non spécifié' }}</p>
                <p><strong class="font-semibold">Coût :</strong> {{ $recette->cout ?? 'Non spécifié' }}</p>
                <p><strong class="font-semibold">Créée par :</strong> {{ $recette->user->name }}</p>
                <p><strong class="font-semibold">ID :</strong> {{ $recette->id }}</p>
            </div>

            <!-- Liste des ingrédients -->
            <div class="mt-8">
                <h4 class="text-2xl font-bold text-gray-800 mb-4">Ingrédients :</h4>
                <ul class="list-disc pl-8 space-y-2">
                    @foreach($recette->ingredients as $ingredient)
                        <li class="text-gray-600">
                            <span class="font-semibold">{{ $ingredient->nom }}</span> - {{ $ingredient->pivot->quantite }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Image de la recette -->
            @if($recette->image)
                <div class="mt-10">
                    <h4 class="text-2xl font-bold text-gray-800 mb-4">Image de la Recette :</h4>
                    <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}"
                         class="rounded-lg shadow-lg w-full max-w-lg mx-auto">
                </div>
            @endif
        </div>

        <!-- Boutons d'action -->
        <div class="mt-10 flex justify-center space-x-4">
            <a href="{{ route('recettes.index') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
                Retour à la liste des recettes
            </a>
            @can('update', $recette)
                <a href="{{ route('recettes.edit', $recette->id) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
                    Modifier
                </a>
            @endcan
            @can('delete', $recette)
                <form id="delete-form-{{ $recette->id }}" action="{{ route('recettes.destroy', $recette->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete({{ $recette->id }})"
                            class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
                        Supprimer
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <!-- Script de confirmation pour la suppression -->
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
