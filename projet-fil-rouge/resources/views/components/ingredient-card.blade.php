<div class="border p-4 rounded-lg shadow-md flex justify-between items-center">
    <p class="font-bold text-gray-700">{{ $ingredient->nom }}</p>
    @if(isset($ingredient->quantite))
        <span class="text-gray-500">{{ $ingredient->quantite }}</span>
    @endif
</div>
