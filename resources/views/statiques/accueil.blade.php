<x-app :titre="'Accueil'">
    <div class="container mx-auto px-4 py-12">
        <!-- Titre principal -->
        <h1 class="text-5xl font-bold text-center text-gray-800 mb-8">
            Bienvenue dans l'application <span class="text-blue-600">Les Recettes de MamyLens</span>
        </h1>

        <!-- Sous-titre -->
        <p class="text-lg text-center text-gray-600 mb-12">
            Découvrez et partagez des recettes uniques pour tous les goûts. Que vous soyez un chef ou un amateur, MamyLens est là pour enrichir vos repas !
        </p>

        <!-- Conteneur de l'image -->
        <div class="flex justify-center">
            <img
                    src="{{ Vite::asset('resources/images/Mamylens.webp') }}"
                    alt="Les Recettes de MamyLens"
                    class="rounded-lg shadow-lg max-w-md">
        </div>

        <!-- Boutons d'accès rapide -->
        <div class="mt-12 flex justify-center space-x-6">
            <a href="{{ route('recettes.index') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300">
                🍽️ Voir les Recettes
            </a>
            <a href="{{ route('recettes.create') }}"
               class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300">
                ➕ Ajouter une Recette
            </a>
        </div>
    </div>
</x-app>
