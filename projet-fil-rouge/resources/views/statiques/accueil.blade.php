<x-app :titre="'Accueil'">
    <h1>Accueil</h1>
    <p>Bienvenue dans l'application Les recettes de MamyLens.</p>

    <!-- Affichage de l'image centrée et ajustée -->
    <div class="image-container">
        <img src="{{ Vite::asset('resources/images/Mamylens.webp') }}" alt="Accueil">
    </div>
</x-app>
