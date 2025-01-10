<div class="border rounded-lg shadow-md overflow-hidden">
    @if($recette->image)
        <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}" class="w-full h-32 object-cover">
    @endif
    <div class="p-4">
        <h3 class="font-bold text-lg">{{ $recette->nom }}</h3>
        <p class="text-gray-500 text-sm">{{ Str::limit($recette->description, 80) }}</p>
        <a href="{{ route('recettes.show', $recette->id) }}" class="text-blue-500 mt-2 inline-block">Voir la recette</a>
    </div>
</div>
