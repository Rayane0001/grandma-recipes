<x-app :titre="'Mot de passe oublié'">
    <div class="container mx-auto max-w-md px-4 py-8">
        <h2 class="text-3xl font-extrabold text-center mb-6 text-gray-800">🔑 Mot de passe oublié</h2>
        <p class="text-gray-600 text-center mb-8">
            Indiquez votre adresse mail, et nous vous transmettrons un lien pour réinitialiser votre mot de passe.
        </p>

        <form method="POST" action="{{ route('password.email') }}" class="bg-white shadow-lg rounded-lg px-8 pt-6 pb-8">
            @csrf
            <!-- Champ email -->
            <div class="mb-6">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Adresse email :</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400"
                       placeholder="Votre adresse email">
            </div>
            <!-- Bouton envoyer -->
            <div class="flex justify-center">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    📩 Envoyer le lien
                </button>
            </div>
        </form>
    </div>
</x-app>
