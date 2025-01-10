<x-app :titre="'Modifier la Recette'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">Modifier la Recette</h1>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('recettes.update', $recette->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Informations principales de la recette -->
            <div class="mb-4">
                <label for="nom" class="block text-gray-700">Nom de la Recette</label>
                <input type="text" id="nom" name="nom" value="{{ old('nom', $recette->nom) }}" required class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700">Description</label>
                <textarea id="description" name="description" required class="w-full border border-gray-300 p-2 rounded mt-1">{{ old('description', $recette->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="categorie" class="block text-gray-700">Catégorie</label>
                <input type="text" id="categorie" name="categorie" value="{{ old('categorie', $recette->categorie) }}" required class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="temps_preparation" class="block text-gray-700">Temps de Préparation (en minutes)</label>
                <input type="number" id="temps_preparation" name="temps_preparation" value="{{ old('temps_preparation', $recette->temps_preparation) }}" required min="1" class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="nb_personnes" class="block text-gray-700">Nombre de Personnes</label>
                <input type="number" id="nb_personnes" name="nb_personnes" value="{{ old('nb_personnes', $recette->nb_personnes) }}" required min="1" class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <div class="mb-4">
                <label for="cout" class="block text-gray-700">Coût (1 à 5)</label>
                <input type="number" id="cout" name="cout" value="{{ old('cout', $recette->cout) }}" required min="1" max="5" class="w-full border border-gray-300 p-2 rounded mt-1">
            </div>

            <!-- Image -->
            <div class="mb-4">
                <label for="image" class="block text-gray-700">Image</label>
                <input type="file" id="image" name="image" class="w-full border border-gray-300 p-2 rounded mt-1">

                <!-- Affiche l'image actuelle ou une image par défaut -->
                <div class="mt-4">
                    <img
                        src="{{ $recette->image ? asset('storage/' . $recette->image) : asset('images/default.png') }}"
                        alt="{{ $recette->nom }}"
                        class="w-32 h-32 object-cover rounded"
                    >
                </div>
            </div>

            <!-- Gestion des ingrédients -->
            <div class="mb-4">
                <label for="ingredients" class="block text-gray-700">Ingrédients</label>
                @foreach ($recette->ingredients as $ingredient)
                    <div class="mb-4 flex space-x-2">
                        <select name="ingredients[]" required class="w-full border border-gray-300 p-2 rounded">
                            @foreach ($ingredients as $ing)
                                <option value="{{ $ing->id }}" {{ $ing->id == $ingredient->id ? 'selected' : '' }}>{{ $ing->nom }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="quantites[]" value="{{ old('quantites.' . $loop->index, $ingredient->pivot->quantite) }}" required class="w-full border border-gray-300 p-2 rounded" placeholder="Quantité">
                    </div>
                @endforeach
                <div id="ingredients-container"></div>
                <button type="button" id="add-ingredient" class="bg-blue-500 text-white px-4 py-2 rounded">
                    Ajouter un ingrédient
                </button>
            </div>

            <!-- Bouton de soumission -->
            <div class="text-center">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">
                    Mettre à Jour la Recette
                </button>
            </div>
        </form>
    </div>

    <!-- Script pour ajouter des ingrédients dynamiquement -->
    <script>
        document.getElementById('add-ingredient').addEventListener('click', function () {
            const container = document.getElementById('ingredients-container');
            const ingredientInput = `
                <div class="mb-4 flex space-x-2">
                    <select name="ingredients[]" required class="w-full border border-gray-300 p-2 rounded">
                        @foreach ($ingredients as $ing)
            <option value="{{ $ing->id }}">{{ $ing->nom }}</option>
                        @endforeach
            </select>
            <input type="text" name="quantites[]" required class="w-full border border-gray-300 p-2 rounded" placeholder="Quantité">
        </div>`;
            container.insertAdjacentHTML('beforeend', ingredientInput);
        });
    </script>
</x-app>
