<x-app :titre="'Enregistrement'">
    <div class="container mx-auto max-w-md px-4 py-12">
        <!-- Affichage des erreurs -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Affichage du message de succès -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulaire d'enregistrement -->
        <form action="{{ route('register.post') }}" method="post" class="bg-white shadow-lg rounded-lg px-8 pt-6 pb-8">
            @csrf

            <!-- Titre -->
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">📝 Enregistrement</h3>
                <p class="text-gray-600">Inscrivez-vous pour accéder à l'application</p>
            </div>

            <!-- Champ Nom -->
            <div class="mb-4">
                <input
                    type="text"
                    name="name"
                    class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Prénom Nom"
                    value="{{ old('name') }}"
                    required>
            </div>

            <!-- Champ Email -->
            <div class="mb-4">
                <input
                    type="email"
                    name="email"
                    class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="email@exemple.com"
                    value="{{ old('email') }}"
                    required>
            </div>

            <!-- Champ Mot de passe -->
            <div class="mb-4">
                <input
                    type="password"
                    name="password"
                    class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Mot de passe"
                    required>
            </div>

            <!-- Champ Confirmation Mot de passe -->
            <div class="mb-4">
                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Confirmez votre mot de passe"
                    required>
            </div>

            <!-- Bouton d'enregistrement -->
            <div class="mb-6">
                <button
                    type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    S'inscrire
                </button>
            </div>

            <!-- Lien vers la connexion -->
            <p class="text-center text-gray-600">
                Vous avez déjà un compte ?
                <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Connexion</a>
            </p>
        </form>
    </div>
</x-app>
