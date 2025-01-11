<x-app :titre="'Modifier une Recette'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">Modifier une Recette</h1>

        @can('update', $recette)
            <form action="{{ route('recettes.update', $recette->id) }}" method="POST" enctype="multipart/form-data" class="max-w-lg mx-auto bg-white p-6 rounded shadow-md">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nom" class="block text-gray-700 font-semibold mb-2">Nom de la recette</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $recette->nom) }}" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nom')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
                    <textarea id="description" name="description" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $recette->description) }}</textarea>
                    @error('description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="categorie" class="block text-gray-700 font-semibold mb-2">Catégorie</label>
                    <input type="text" id="categorie" name="categorie" value="{{ old('categorie', $recette->categorie) }}" required class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('categorie')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="temps_preparation" class="block text-gray-700 font-semibold mb-2">Temps de préparation (en minutes)</label>
                    <input type="number" id="temps_preparation" name="temps_preparation" value="{{ old('temps_preparation', $recette->temps_preparation) }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('temps_preparation')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="nb_personnes" class="block text-gray-700 font-semibold mb-2">Nombre de personnes</label>
                    <input type="number" id="nb_personnes" name="nb_personnes" value="{{ old('nb_personnes', $recette->nb_personnes) }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nb_personnes')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="cout" class="block text-gray-700 font-semibold mb-2">Coût (1 à 5)</label>
                    <input type="number" id="cout" name="cout" value="{{ old('cout', $recette->cout) }}" min="1" max="5" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('cout')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                @if($recette->image)
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Image actuelle :</label>
                        <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}" class="w-32 h-32 object-cover rounded">
                    </div>
                @endif

                <div class="mb-4">
                    <label for="image" class="block text-gray-700 font-semibold mb-2">Changer le visuel :</label>
                    <input type="file" name="image" id="image" accept="image/*" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('image')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-center">
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">
                        Enregistrer
                    </button>
                </div>
            </form>
        @endcan

        @cannot('update', $recette)
            <p class="text-center text-red-500">Vous n'êtes pas autorisé à modifier cette recette.</p>
    @endcannot
</x-app>
