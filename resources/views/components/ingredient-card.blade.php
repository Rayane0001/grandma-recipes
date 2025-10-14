<div class="border border-gray-200 p-4 rounded-lg shadow-md flex justify-between items-center bg-white hover:shadow-lg transition duration-300">
    <!-- Nom de l'ingrédient -->
    <p class="font-bold text-gray-700 text-lg">{{ $ingredient->nom }}</p>

    <!-- Quantité (si disponible) -->
    @if(isset($ingredient->quantite))
        <span class="text-gray-500 text-sm bg-gray-100 px-2 py-1 rounded-full shadow-sm">
            {{ $ingredient->quantite }}
        </span>
    @endif
</div>
