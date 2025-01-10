<x-app :titre="'Recettes économiques'">
    <div class="container mx-auto px-4 py-8">
        <!-- Titre principal -->
        <h1 class="text-5xl font-extrabold text-center mb-12 text-gray-800">
            💰 Recettes Économiques (Coût ≤ 2) 💰
        </h1>

        <!-- Liste des recettes sous forme de cartes -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($recettes as $recette)
                <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-lg transition duration-300">
                    <!-- Image de la recette -->
                    @if($recette->image)
                        <img
                                src="{{ asset('storage/' . $recette->image) }}"
                                alt="{{ $recette->nom }}"
                                class="w-full h-48 object-cover"
                        >
                    @else
                        <img
                                src="{{ asset('images/default.png') }}"
                                alt="Image par défaut"
                                class="w-full h-48 object-cover"
                        >
                    @endif

                    <!-- Contenu de la carte -->
                    <div class="p-4">
                        <!-- Titre de la recette -->
                        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $recette->nom }}</h2>

                        <!-- Note moyenne -->
                        <div class="mb-2">
                            <span class="text-yellow-500 font-bold text-lg">
                                ⭐ {{ $recette->rating ?? 'Pas encore notée' }} / 5
                            </span>
                        </div>

                        <!-- Description courte -->
                        <p class="text-sm text-gray-600 mb-4">
                            {{ Str::limit($recette->description, 100, '...') }}
                        </p>

                        <!-- Détails supplémentaires -->
                        <div class="mb-4 flex items-center justify-between">
                            <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                Catégorie : {{ ucfirst($recette->categorie) }}
                            </span>
                            <span class="text-sm text-gray-500">
                                {{ $recette->nb_personnes }} pers.
                            </span>
                        </div>

                        <div class="mb-4">
                            <p><strong>Temps :</strong> {{ $recette->temps_preparation }} min</p>
                            <p><strong>Coût :</strong> {{ $recette->cout }}</p>
                        </div>

                        <!-- Lien vers la recette -->
                        <a
                                href="{{ route('recettes.show', $recette->id) }}"
                                class="block bg-blue-500 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-600 transition duration-300 font-semibold"
                        >
                            Voir les détails
                        </a>
                    </div>
                </div>
            @empty
                <!-- Message en cas d'absence de recettes -->
                <p class="text-center text-gray-700 col-span-full">
                    Aucune recette économique disponible.
                </p>
            @endforelse
        </div>
    </div>
</x-app>
