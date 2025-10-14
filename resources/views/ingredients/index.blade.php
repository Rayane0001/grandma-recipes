<x-app :titre="'Liste des Ingrédients'">
    <div class="container mx-auto px-4 py-8">
        <!-- Titre principal -->
        <h1 class="text-4xl font-extrabold text-center mb-12 text-gray-800">
            🥕 Liste des Ingrédients
        </h1>

        <!-- Grid des ingrédients -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @forelse ($ingredients as $ingredient)
                <x-ingredient-card :ingredient="$ingredient" />
            @empty
                <p class="col-span-full text-center text-gray-500 text-lg">
                    Aucun ingrédient disponible pour l'instant. 🥺
                </p>
            @endforelse
        </div>
    </div>
</x-app>
