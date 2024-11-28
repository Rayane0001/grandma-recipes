<div class="dashboard-container">
    <h1 class="text-3xl font-bold text-center mb-6">Bienvenue sur le tableau de bord, <span class="text-blue-600">{{ Auth::user()->name }}</span> !</h1>

    <div class="flex justify-center space-x-4">
        <!-- Bouton Retour à l'Accueil -->
        <a href="{{ route('accueil') }}" class="bg-blue-500 text-white px-6 py-2 rounded-md shadow-md hover:bg-blue-600 transition duration-200">
            Retour à l'Accueil
        </a>

        <!-- Déconnexion -->
        <button id="logout" class="bg-red-500 text-white px-6 py-2 rounded-md shadow-md hover:bg-red-600 transition duration-200">
            Déconnexion
        </button>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<script>
    document.getElementById('logout').addEventListener("click", (event) => {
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

    .dashboard-container h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 1.5rem;
    }

    .dashboard-container .button {
        padding: 12px 24px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .button-primary {
        background-color: #3498db;
        color: white;
    }

    .button-primary:hover {
        background-color: #2980b9;
    }

    .button-danger {
        background-color: #e74c3c;
        color: white;
    }

    .button-danger:hover {
        background-color: #c0392b;
    }
</style>
