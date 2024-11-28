<nav>
    <ul>
        <li><a href="{{ route('accueil') }}">🏛 Accueil</a></li>
        <li><a href="{{ route('presentation') }}">❔ A propos</a></li>
        <li><a href="{{ route('contact') }}">☎️ Contacts</a></li>
        <li><a href="{{ route('recettes.index') }}">🍽️ Recettes</a></li>

        @auth
            <!-- Menu réservé aux utilisateurs connectés -->
            <li><a href="{{ route('dashboard') }}">📜 Tableau de bord</a></li>
            <li>
                <span>Bienvenue, {{ Auth::user()->name }}</span>
                <a href="#" id="logout" class="btn">Déconnexion</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        @endauth

        @guest
            <!-- Menu réservé aux utilisateurs non connectés -->
            <li><a href="{{ route('register') }}" class="btn">📥 Enregistrement</a></li>
            <li><a href="{{ route('login') }}" class="btn">😎 Connexion</a></li>
        @endguest
    </ul>
</nav>

<script>
    document.getElementById('logout')?.addEventListener("click", (event) => {
        document.getElementById('logout-form').submit();
    });
</script>
