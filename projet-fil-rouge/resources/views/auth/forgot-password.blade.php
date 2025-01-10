<x-app :titre="'Mot de passe oublié'">
    <div class="container mx-auto max-w-md px-4 py-8">
        <h2 class="text-2xl font-bold text-center mb-4">Mot de passe oublié</h2>
        <p class="text-gray-600 text-center mb-6">
            Indiquez votre adresse mail, et nous vous transmettrons un lien pour réinitialiser votre mot de passe.
        </p>

        <form method="POST" action="{{ route('password.email') }}" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Adresse email :</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                       placeholder="Votre adresse email">
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Envoyer le lien
                </button>
            </div>
        </form>
    </div>
</x-app>
