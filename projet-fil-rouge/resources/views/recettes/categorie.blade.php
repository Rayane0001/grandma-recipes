<x-app :titre="'Recettes - Catégorie : ' . ucfirst($categorie)">
    <div class="container mx-auto px-4 py-8">
        <!-- Titre principal -->
        <h1 class="text-4xl font-extrabold text-center mb-12 text-gray-800">
            🍴 Recettes - Catégorie : <span class="text-blue-600">{{ ucfirst($categorie) }}</span>
        </h1>

        <!-- Liste des recettes -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($recettes as $recette)
                <x-recipe-card :recette="$recette" />
            @empty
                <div class="col-span-full text-center">
                    <p class="text-gray-500 text-lg font-semibold">
                        Aucune recette trouvée dans cette catégorie. 🥺
                    </p>
                    <a href="{{ route('recettes.index') }}" class="mt-4 inline-block text-blue-500 hover:underline">
                        Retour à toutes les recettes
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app>
