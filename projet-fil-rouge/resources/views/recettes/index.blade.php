@php use App\Models\Recette; @endphp
@php use Illuminate\Support\Str; @endphp

<x-app :titre="'Liste des Recettes'">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-extrabold text-center mb-12 text-gray-800">Liste des Recettes</h1>

        @if(auth()->check())
            <div class="mb-6 text-center">
                <p class="text-gray-700">Rôle actuel : <span
                        class="font-semibold">{{ auth()->user()->role->value ?? 'Aucun' }}</span></p>
            </div>
        @else
            <p class="text-center text-gray-700 mb-6">Non connecté</p>
        @endif

        @can('create', Recette::class)
            <div class="flex justify-center mb-8">
                <a href="{{ route('recettes.create') }}"
                   class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300">
                    Ajouter une nouvelle recette
                </a>
            </div>
        @endcan

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($recettes as $recette)
                <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-lg transition duration-300">
                    @if($recette->image)
                        <img src="{{ asset('storage/' . $recette->image) }}" alt="{{ $recette->nom }}"
                             class="w-full h-48 object-cover">
                    @else
                        <img src="{{ asset('images/default.png') }}" alt="Image par défaut"
                             class="w-full h-48 object-cover">
                    @endif

                    <div class="p-4">
                        <h2 class="text-lg font-bold text-gray-800 mb-2">{{ $recette->nom }}</h2>
                        <p class="text-sm text-gray-600 mb-4">{{ Str::limit($recette->description, 100, '...') }}</p>

                        <div class="mb-4 flex items-center justify-between">
                            <span
                                class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ ucfirst($recette->categorie) }}</span>
                            <span class="text-sm text-gray-500">Pour {{ $recette->nb_personnes }} pers.</span>
                        </div>

                        <div class="mb-4">
                            <p><strong>Temps :</strong> {{ $recette->temps_preparation }} min</p>
                            <p><strong>Coût :</strong> {{ $recette->cout }}</p>
                        </div>

                        <div class="mb-4">
                            <h3 class="text-sm font-semibold text-gray-700">Ingrédients :</h3>
                            <ul class="list-disc pl-5 text-gray-600">
                                @foreach($recette->ingredients as $ingredient)
                                    <li>
                                        {{ $ingredient->nom }} - {{ $ingredient->pivot->quantite }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="flex justify-between items-center">
                            <a href="{{ route('recettes.show', $recette->id) }}"
                               class="text-blue-500 hover:underline font-medium">Détails</a>
                            <div class="flex space-x-2">
                                @can('update', $recette)
                                    <a href="{{ route('recettes.edit', $recette->id) }}"
                                       class="text-yellow-500 hover:underline font-medium">Modifier</a>
                                @endcan

                                @can('delete', $recette)
                                    <form id="delete-form-{{ $recette->id }}"
                                          action="{{ route('recettes.destroy', $recette->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $recette->id }})"
                                                class="text-red-500 hover:underline font-medium">
                                            Supprimer
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-700 col-span-full">Aucune recette disponible.</p>
            @endforelse
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(recetteId) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Cette action est irréversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${recetteId}`).submit();
                }
            });
        }
    </script>
</x-app>
