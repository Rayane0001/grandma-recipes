<x-app :titre="'Réinitialisation du mot de passe'">
    <div class="container mx-auto max-w-md px-4 py-8">
        <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">🔑 Réinitialisation du mot de passe</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="bg-white shadow-lg rounded-lg px-8 pt-6 pb-8">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-gray-700 font-bold mb-2">Adresse email :</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none @error('email') border-red-500 @enderror"
                       placeholder="Votre adresse email">
                @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mot de passe -->
            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-bold mb-2">Nouveau mot de passe :</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none @error('password') border-red-500 @enderror"
                       placeholder="Nouveau mot de passe">
                @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmation mot de passe -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-gray-700 font-bold mb-2">Confirmer le mot de passe :</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-700 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Confirmez votre mot de passe">
            </div>

            <!-- Bouton de réinitialisation -->
            <div class="flex justify-center">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-green-400">
                    Réinitialiser le mot de passe
                </button>
            </div>
        </form>
    </div>
</x-app>
