<x-app :titre="'Dashboard'">
    <div class="dashboard-container">
        <h1 class="text-3xl font-bold text-center mb-6">
            Bienvenue sur le tableau de bord, <span class="text-blue-600">{{ Auth::user()->name }}</span> !
        </h1>

        <div class="flex justify-center space-x-4 mb-6">
            <!-- Bouton Retour à l'Accueil -->
            <a href="{{ route('accueil') }}" class="bg-blue-500 text-white px-6 py-2 rounded-md shadow-md hover:bg-blue-600 transition duration-200">
                Retour à l'Accueil
            </a>

            <!-- Déconnexion -->
            <button id="logout" class="bg-red-500 text-white px-6 py-2 rounded-md shadow-md hover:bg-red-600 transition duration-200">
                Déconnexion
            </button>
        </div>

        <!-- Ajout du bouton pour réinitialiser le mot de passe -->
        <div class="flex justify-center">
            <a href="{{ route('password.request') }}" class="bg-yellow-500 text-white text-center px-6 py-4 rounded-md shadow-md hover:bg-yellow-600 transition duration-200">
                Réinitialiser le mot de passe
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

    <style>
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            text-align: center;
        }

        .text-blue-600 {
            color: #3b82f6;
        }

        .text-center {
            text-align: center;
        }
    </style>
</x-app>
