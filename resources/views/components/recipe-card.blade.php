<div class="bg-white border rounded-lg shadow-md overflow-hidden transition-transform transform hover:scale-105 hover:shadow-lg">
    <!-- Image de la recette -->
    @if($recette->image)
        <img
                src="{{ asset('storage/' . $recette->image) }}"
                alt="{{ $recette->nom }}"
                class="w-full h-48 object-cover"
        >
    @else
        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
            <span class="text-gray-400">Aucune image</span>
        </div>
    @endif

    <!-- Contenu de la carte -->
    <div class="p-4">
        <h3 class="font-bold text-xl text-gray-800 mb-2">{{ $recette->nom }}</h3>
        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($recette->description, 100, '...') }}</p>

        <!-- Infos supplémentaires -->
        <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
            <div>
                <span class="inline-block bg-blue-100 text-blue-600 font-medium px-2 py-1 rounded-full text-xs">
                    {{ ucfirst($recette->categorie) }}
                </span>
            </div>
            <div class="flex items-center space-x-1">
                <span class="text-yellow-500">⭐</span>
                <span>{{ $recette->rating ?? 'N/A' }}/5</span>
            </div>
        </div>

        <!-- Bouton pour voir les détails -->
        <a
                href="{{ route('recettes.show', $recette->id) }}"
                class="block text-center bg-blue-500 text-white py-2 px-4 rounded-lg font-medium hover:bg-blue-600 transition">
            Voir la recette
        </a>
    </div>
</div>
