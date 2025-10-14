<x-app :titre="'Dashboard'">
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-8">
            Bienvenue sur le tableau de bord, <span class="text-blue-600">{{ Auth::user()->name }}</span> !
        </h1>

        <div class="flex justify-center space-x-4 mb-8">
            <!-- Bouton Retour à l'Accueil -->
            <a href="{{ route('accueil') }}"
               class="bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg shadow-md hover:bg-blue-600 transition duration-200">
                🏠 Retour à l'Accueil
            </a>

            <!-- Déconnexion -->
            <button id="logout"
                    class="bg-red-500 text-white font-semibold px-6 py-2 rounded-lg shadow-md hover:bg-red-600 transition duration-200">
                🚪 Déconnexion
            </button>
        </div>

        <!-- Réinitialisation du mot de passe -->
        <div class="flex justify-center">
            <a href="{{ route('password.request') }}"
               class="bg-yellow-500 text-white text-center font-semibold px-6 py-2 rounded-lg shadow-md hover:bg-yellow-600 transition duration-200">
                🔒 Réinitialiser le mot de passe
            </a>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <script>
        document.getElementById('logout').addEventListener("click", (event) => {
            event.preventDefault();
            document.getElementById('logout-form').submit();
        });
    </script>
</x-app>
f
