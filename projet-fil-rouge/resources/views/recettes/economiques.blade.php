<x-app :titre="'Recettes économiques'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center mb-8">Recettes Économiques (Coût <= 2)</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($recettes as $recette)
                <x-recipe-card :recette="$recette" />
            @empty
                <p class="text-center text-gray-700 col-span-full">Aucune recette économique disponible.</p>
            @endforelse
        </div>
    </div>
</x-app>
