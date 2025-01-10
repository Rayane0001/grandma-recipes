<x-app :titre="'Ajouter une Recette'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">Ajouter une Nouvelle Recette</h1>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('recettes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="nom" class="block text-gray-700">Nom de la Recette</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700">Description</label>
                <textarea id="description" name="description" required class="w-full border border-gray-300 p-2 rounded mt-1">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="categorie" class="block text-gray-700">Catégorie</label>
                <input type="text" id="categorie" name="categorie" value="{{ old('categorie') }}" required class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="temps_preparation" class="block text-gray-700">Temps de Préparation (en minutes)</label>
                <input type="number" id="temps_preparation" name="temps_preparation" value="{{ old('temps_preparation') }}" required min="1" class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="nb_personnes" class="block text-gray-700">Nombre de Personnes</label>
                <input type="number" id="nb_personnes" name="nb_personnes" value="{{ old('nb_personnes') }}" required min="1" class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="cout" class="block text-gray-700">Coût (1 à 5)</label>
                <input type="number" id="cout" name="cout" value="{{ old('cout') }}" required min="1" max="5" class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="image" class="block text-gray-700">Image</label>
                <input type="file" id="image" name="image" required class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="ingredients" class="block text-gray-700">Ingrédients</label>
                <textarea id="ingredients" name="ingredients[]" required class="w-full border border-gray-300 p-2 rounded mt-1" placeholder="Exemple : Farine"></textarea>
                <textarea id="quantites" name="quantites[]" required class="w-full border border-gray-300 p-2 rounded mt-1" placeholder="Exemple : 200g"></textarea>
            </div>

            <div id="ingredients-container"></div>

            <div class="mb-4">
                <button type="button" id="add-ingredient" class="bg-blue-500 text-white px-4 py-2 rounded">
                    Ajouter un ingrédient
                </button>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded">
                    Ajouter la Recette
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('add-ingredient').addEventListener('click', function () {
            const container = document.getElementById('ingredients-container');
            const ingredientInput = `
            <div class="mb-4 flex space-x-2">
                <textarea name="ingredients[]" required class="w-full border border-gray-300 p-2 rounded" placeholder="Exemple : Farine"></textarea>
                <textarea name="quantites[]" required class="w-full border border-gray-300 p-2 rounded" placeholder="Exemple : 200g"></textarea>
            </div>`;
            container.insertAdjacentHTML('beforeend', ingredientInput);
        });
    </script>

</x-app>
