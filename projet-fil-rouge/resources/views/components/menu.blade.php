<nav class="bg-gray-800 text-white py-4">
    <div class="container mx-auto flex justify-between items-center">
        <ul class="flex space-x-6">
            <li><a href="{{ route('accueil') }}" class="hover:underline">🏛 Accueil</a></li>
            <li><a href="{{ route('presentation') }}" class="hover:underline">❔ A propos</a></li>
            <li><a href="{{ route('contact') }}" class="hover:underline">☎️ Contacts</a></li>
            <li><a href="{{ route('recettes.index') }}" class="hover:underline">🍽️ Recettes</a></li>
            @auth
                <li><a href="{{ route('dashboard') }}" class="hover:underline">📜 Dashboard</a></li>
            @endauth
        </ul>
        <ul class="flex space-x-6">
            @auth
                <li>Bienvenue, <span class="font-bold">{{ Auth::user()->name }}</span></li>
                <li>
                    <a href="#" id="logout" class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600">Déconnexion</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            @endauth
            @guest
                <li><a href="{{ route('register') }}" class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600">📥 Enregistrement</a></li>
                <li><a href="{{ route('login') }}" class="bg-green-500 text-white px-3 py-2 rounded hover:bg-green-600">😎 Connexion</a></li>
            @endguest
        </ul>
    </div>
</nav>
<script>
    document.getElementById('logout')?.addEventListener("click", () => {
        document.getElementById('logout-form').submit();
    });
</script>
