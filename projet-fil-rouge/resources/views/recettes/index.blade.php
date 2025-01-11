<x-app :titre="'Liste des Recettes'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">Liste des Recettes</h1>

        <!-- Informations de débogage -->
        @if(auth()->check())
            <div class="mb-4 text-center">
                <p class="text-gray-700">Rôle actuel : <span class="font-semibold">{{ auth()->user()->role->value ?? 'Aucun' }}</span></p>
                <p class="text-gray-700">Peut créer : <span class="font-semibold">{{ auth()->user()->can('create', \App\Models\Recette::class) ? 'Oui' : 'Non' }}</span></p>
                <p class="text-gray-700">Peut modifier : <span class="font-semibold">{{ $recettes->isNotEmpty() && auth()->user()->can('update', $recettes->first()) ? 'Oui' : 'Non' }}</span></p>
                <p class="text-gray-700">Peut supprimer : <span class="font-semibold">{{ $recettes->isNotEmpty() && auth()->user()->can('delete', $recettes->first()) ? 'Oui' : 'Non' }}</span></p>
            </div>
        @else
            <p class="text-center text-gray-700 mb-4">Non connecté</p>
        @endif

        @can('create', App\Models\Recette::class)
            <div class="flex justify-center mb-6">
                <a href="{{ route('recettes.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded">
                    Ajouter une nouvelle recette
                </a>
            </div>
        @else
            <p class="text-center text-red-500 mb-6">Création refusée : rôle {{ auth()->check() ? auth()->user()->role->value : 'Aucun' }}</p>
        @endcan

        <!-- Filtrage des recettes -->
        <div class="flex justify-center mb-8">
            <form method="GET" action="{{ route('recettes.index') }}" class="flex items-center space-x-4">
                <label for="categorie" class="text-gray-700 font-medium">Filtrer par catégorie :</label>
                <select name="categorie" id="categorie" onchange="this.form.submit()" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="All" {{ $categorie === 'All' ? 'selected' : '' }}>Toutes</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ $categorie === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Liste des Recettes -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($recettes as $recette)
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    @if($recette->image)
                        <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}" class="w-full h-48 object-cover">
                    @else
                        <img src="{{ asset('images/default.png') }}" alt="Image par défaut" class="w-full h-48 object-cover">
                    @endif

                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2">{{ $recette->nom }}</h2>
                        <p class="text-gray-600 mb-2">{{ Str::limit($recette->description, 100, '...') }}</p>
                        <p class="text-blue-500 font-medium mb-4">{{ ucfirst($recette->categorie) }}</p>
                        <div class="flex justify-between items-center">
                            <a href="{{ route('recettes.show', $recette->id) }}" class="text-blue-500 hover:underline">Détails</a>
                            <div class="flex space-x-2">
                                @can('update', $recette)
                                    <a href="{{ route('recettes.edit', $recette->id) }}" class="text-yellow-500 hover:underline">Modifier</a>
                                @else
                                    <span class="text-gray-400">Modifier</span>
                                @endcan

                                @can('delete', $recette)
                                    <form id="delete-form-{{ $recette->id }}" action="{{ route('recettes.destroy', $recette->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $recette->id }})" class="text-red-500 hover:underline">
                                            Supprimer
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400">Supprimer</span>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-700 col-span-full">Aucune recette disponible.</p>
            @endforelse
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
