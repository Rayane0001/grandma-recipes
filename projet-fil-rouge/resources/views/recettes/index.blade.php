<x-app :titre="'Liste des Recettes'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-extrabold text-center mb-12 text-gray-800">Liste des Recettes</h1>

        <!-- Affichage du rôle de l'utilisateur -->
        @if(auth()->check())
            <div class="mb-6 text-center">
                <p class="text-gray-700">Rôle actuel : <span
                            class="font-semibold">{{ auth()->user()->role->value ?? 'Aucun' }}</span></p>
            </div>
        @else
            <p class="text-center text-gray-700 mb-6">Non connecté</p>
        @endif

        <!-- Liens vers les nouvelles fonctionnalités -->
        <div class="mb-8 flex flex-wrap justify-center space-x-4">
            <a href="{{ route('recettes.random') }}"
               class="bg-purple-500 hover:bg-purple-600 text-white font-semibold py-2 px-4 rounded-lg">
                Recettes aléatoires
            </a>
            <a href="{{ route('recettes.top-rated') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg">
                Recettes mieux notées
            </a>
            <a href="{{ route('recettes.economiques') }}"
               class="bg-teal-500 hover:bg-teal-600 text-white font-semibold py-2 px-4 rounded-lg">
                Recettes économiques
            </a>
        </div>

        <!-- Bouton pour ajouter une nouvelle recette -->
        @can('create', Recette::class)
            <div class="flex justify-center mb-8">
                <a href="{{ route('recettes.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300">
                    Ajouter une nouvelle recette
                </a>
            </div>
        @endcan

        <!-- Formulaire de filtre -->
        <form method="GET" action="{{ route('recettes.index') }}" class="mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Filtrage par catégorie -->
                <select name="categorie" class="border p-2 rounded">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie }}" {{ request('categorie') === $categorie ? 'selected' : '' }}>
                            {{ ucfirst($categorie) }}
                        </option>
                    @endforeach
                </select>

                <!-- Filtrage par temps -->
                <input type="number" name="temps" placeholder="Temps max (min)" value="{{ request('temps') }}" class="border p-2 rounded">

                <!-- Filtrage par coût -->
                <select name="cout" class="border p-2 rounded">
                    <option value="">Tous les coûts</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ request('cout') == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>

                <!-- Bouton de filtrage -->
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                    Filtrer
                </button>
            </div>
        </form>

        <!-- Liste des recettes -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($recettes as $recette)
                <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-lg transition duration-300">
                    @if($recette->image)
                        <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}" class="w-full h-48 object-cover">
                    @else
                        <img src="{{ asset('images/default.png') }}" alt="Image par défaut" class="w-full h-48 object-cover">
                    @endif

                    <div class="p-4">
                        <h2 class="text-lg font-bold text-gray-800 mb-2">{{ $recette->nom }}</h2>
                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($recette->description, 100, '...') }}</p>

                        <!-- Note moyenne -->
                        <div class="mb-2">
                            <strong>Note moyenne :</strong>
                            <span class="text-yellow-500 font-bold">
                                {{ $recette->rating ?? 'Pas encore notée' }} / 5
                            </span>
                        </div>

                        <!-- Formulaire pour noter une recette -->
                        @auth
                            <form action="{{ route('recettes.addRating', $recette->id) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="flex items-center space-x-2">
                                    <label for="note-{{ $recette->id }}" class="text-sm">Votre note :</label>
                                    <input
                                            type="number"
                                            name="note"
                                            id="note-{{ $recette->id }}"
                                            min="0"
                                            max="5"
                                            step="0.1"
                                            class="border rounded-md p-1 w-16"
                                            required
                                    >
                                    <button
                                            type="submit"
                                            class="bg-blue-500 text-white px-2 py-1 rounded-lg hover:bg-blue-600 text-sm">
                                        Noter
                                    </button>
                                </div>
                            </form>
                        @endauth

                        <div class="mb-4 flex items-center justify-between">
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ ucfirst($recette->categorie) }}</span>
                            <span class="text-sm text-gray-500">Pour {{ $recette->nb_personnes }} pers.</span>
                        </div>

                        <div class="mb-4">
                            <p><strong>Temps :</strong> {{ $recette->temps_preparation }} min</p>
                            <p><strong>Coût :</strong> {{ $recette->cout }}</p>
                        </div>

                        <div class="flex justify-between items-center">
                            <a href="{{ route('recettes.show', $recette->id) }}" class="text-blue-500 hover:underline font-medium">Détails</a>
                            <div class="flex space-x-2">
                                @can('update', $recette)
                                    <a href="{{ route('recettes.edit', $recette->id) }}" class="text-yellow-500 hover:underline font-medium">Modifier</a>
                                @endcan

                                @can('delete', $recette)
                                    <form id="delete-form-{{ $recette->id }}" action="{{ route('recettes.destroy', $recette->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $recette->id }})" class="text-red-500 hover:underline font-medium">
                                            Supprimer
                                        </button>
                                    </form>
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

    <!-- SweetAlert2 -->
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
