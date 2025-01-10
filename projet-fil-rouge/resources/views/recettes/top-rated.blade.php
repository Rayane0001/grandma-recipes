<x-app :titre="'Recettes les mieux notés'">
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center mb-8">Recettes Mieux Notées</h1>
    <ul>
        @forelse ($recettes as $recette)
            <li>
                <strong>{{ $recette->nom }}</strong> - Note moyenne : {{ $recette->rating ?? 0 }}
                <p>{{ $recette->description }}</p>
            </li>
        @empty
            <p class="text-center text-gray-700 col-span-full">Aucune recette trouvée.</p>
        @endforelse
    </ul>
</div>
</x-app>

