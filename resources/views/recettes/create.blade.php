<x-app :titre="'Ajouter une Recette'">
    <div class="container mx-auto max-w-4xl px-6 py-12 bg-white shadow-md rounded-lg">
        <h1 class="text-4xl font-extrabold text-center mb-10 text-gray-800">Ajouter une Nouvelle Recette</h1>

        <!-- Gestion des erreurs -->
        @if ($errors->any())
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulaire -->
        <form action="{{ route('recettes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nom -->
            <div>
                <label for="nom" class="block text-lg font-semibold text-gray-700">Nom de la Recette</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required
                       class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-lg font-semibold text-gray-700">Description</label>
                <textarea id="description" name="description" required
                          class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none h-32">
                    {{ old('description') }}
                </textarea>
            </div>

            <!-- Catégorie -->
            <div>
                <label for="categorie" class="block text-lg font-semibold text-gray-700">Catégorie</label>
                <input type="text" id="categorie" name="categorie" value="{{ old('categorie') }}" required
                       class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Temps de Préparation -->
            <div>
                <label for="temps_preparation" class="block text-lg font-semibold text-gray-700">Temps de Préparation (minutes)</label>
                <input type="number" id="temps_preparation" name="temps_preparation" value="{{ old('temps_preparation') }}" required min="1"
                       class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Nombre de Personnes -->
            <div>
                <label for="nb_personnes" class="block text-lg font-semibold text-gray-700">Nombre de Personnes</label>
                <input type="number" id="nb_personnes" name="nb_personnes" value="{{ old('nb_personnes') }}" required min="1"
                       class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Coût -->
            <div>
                <label for="cout" class="block text-lg font-semibold text-gray-700">Coût (1 à 5)</label>
                <input type="number" id="cout" name="cout" value="{{ old('cout') }}" required min="1" max="5"
                       class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block text-lg font-semibold text-gray-700">Image</label>
                <input type="file" id="image" name="image"
                       class="w-full border border-gray-300 rounded-lg p-3 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Ingrédients -->
            <div>
                <label for="ingredients" class="block text-lg font-semibold text-gray-700 mb-4">Ingrédients</label>
                <div id="ingredients-container">
                    <div class="flex items-center space-x-3 mb-4">
                        <select name="ingredients[]" required class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="" disabled selected>Sélectionnez un ingrédient</option>
                            @foreach ($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}" {{ old('ingredients.0') == $ingredient->id ? 'selected' : '' }}>
                                    {{ $ingredient->nom }}
                                </option>
                            @endforeach
                        </select>
                        <input type="text" name="quantites[]" placeholder="Quantité (ex. 200g)" required
                               class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                               value="{{ old('quantites.0') }}">
                        <button type="button" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 remove-ingredient">
                            ✖
                        </button>
                    </div>
                </div>
                <button type="button" id="add-ingredient" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mt-4">
                    ➕ Ajouter un ingrédient
                </button>
            </div>

            <!-- Bouton Soumettre -->
            <div class="text-center">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg">
                    ✅ Ajouter la Recette
                </button>
            </div>
        </form>
    </div>

    <!-- Script pour Ajouter/Supprimer des Ingrédients -->
    <script>
        document.getElementById('add-ingredient').addEventListener('click', function () {
            const container = document.getElementById('ingredients-container');
            const ingredientInput = `
                <div class="flex items-center space-x-3 mb-4">
                    <select name="ingredients[]" required class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="" disabled selected>Sélectionnez un ingrédient</option>
                        @foreach ($ingredients as $ingredient)
            <option value="{{ $ingredient->id }}">{{ $ingredient->nom }}</option>
                        @endforeach
            </select>
            <input type="text" name="quantites[]" placeholder="Quantité (ex. 200g)" required
                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <button type="button" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 remove-ingredient">
                ✖
            </button>
        </div>`;
            container.insertAdjacentHTML('beforeend', ingredientInput);
        });

        document.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('remove-ingredient')) {
                e.target.parentElement.remove();
            }
        });
    </script>
</x-app>
