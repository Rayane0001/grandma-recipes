<x-app :titre="'Connexion'">
    <div class="container mx-auto max-w-md px-4 py-12">
        <!-- Affichage des erreurs -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Affichage du message de succès -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulaire de connexion -->
        <form class="bg-white shadow-lg rounded-lg px-8 pt-6 pb-8" action="{{ route('login.post') }}" method="POST">
            @csrf

            <!-- En-tête -->
            <div class="mb-6 text-center">
                <h3 class="text-3xl font-bold text-gray-800">🔓 Connexion</h3>
                <p class="text-gray-600">Accès au tableau de bord</p>
            </div>

            <!-- Champ email -->
            <div class="mb-4">
                <input
                    type="text"
                    name="email"
                    class="border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="email@exemple.com"
                    value="{{ old('email') }}">
            </div>

            <!-- Champ mot de passe -->
            <div class="mb-4">
                <input
                    type="password"
                    name="password"
                    class="border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="Mot de passe">
            </div>

            <!-- Checkbox "Se souvenir de moi" -->
            <div class="flex items-center mb-6">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="h-4 w-4 text-blue-500 focus:ring-blue-400 border-gray-300 rounded">
                <label for="remember" class="ml-2 text-gray-700 text-sm">Se souvenir de moi</label>
            </div>

            <!-- Bouton connexion -->
            <div class="flex justify-center">
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    🚪 Connexion
                </button>
            </div>

            <!-- Lien d'inscription -->
            <div class="text-center mt-6 text-gray-600">
                Vous n'avez pas de compte ?
                <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Créer un compte</a>
            </div>
        </form>
    </div>
</x-app>
