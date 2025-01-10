<nav class="bg-gray-800 text-white py-4 shadow-lg">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Menu de navigation principal -->
        <ul class="flex space-x-6 items-center">
            <li><a href="{{ route('accueil') }}" class="hover:underline hover:text-blue-400 transition duration-300">🏛 Accueil</a></li>
            <li><a href="{{ route('presentation') }}" class="hover:underline hover:text-blue-400 transition duration-300">❔ À propos</a></li>
            <li><a href="{{ route('contact') }}" class="hover:underline hover:text-blue-400 transition duration-300">☎️ Contacts</a></li>
            <li><a href="{{ route('recettes.index') }}" class="hover:underline hover:text-blue-400 transition duration-300">🍽️ Recettes</a></li>
            @auth
                <li><a href="{{ route('dashboard') }}" class="hover:underline hover:text-blue-400 transition duration-300">📜 Dashboard</a></li>
            @endauth
        </ul>

        <!-- Menu utilisateur (auth ou guest) -->
        <ul class="flex space-x-6 items-center">
            @auth
                <li>👋 Bienvenue, <span class="font-bold text-yellow-300">{{ Auth::user()->name }}</span></li>
                <li>
                    <a href="#" id="logout"
                       class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 hover:shadow-md transition duration-300">
                        🚪 Déconnexion
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            @endauth
            @guest
                <li>
                    <a href="{{ route('register') }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 hover:shadow-md transition duration-300">
                        📥 Enregistrement
                    </a>
                </li>
                <li>
                    <a href="{{ route('login') }}"
                       class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 hover:shadow-md transition duration-300">
                        😎 Connexion
                    </a>
                </li>
            @endguest
        </ul>
    </div>
</nav>

<script>
    // Ajout d'un gestionnaire d'événements pour le bouton de déconnexion
    document.getElementById('logout')?.addEventListener("click", () => {
        document.getElementById('logout-form').submit();
    });
</script>
