<x-app :titre="'Liste des Ingrédients'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">Liste des Ingrédients</h1>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach ($ingredients as $ingredient)
                <x-ingredient-card :ingredient="$ingredient" />
            @endforeach
        </div>
    </div>
</x-app>
