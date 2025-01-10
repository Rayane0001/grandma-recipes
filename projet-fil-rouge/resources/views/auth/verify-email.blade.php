<x-app :titre="'Vérification de l\'Email'">
    <div class="dashboard-container">
        <h1 class="text-3xl font-bold text-center mb-6">Vérifiez votre adresse email</h1>

        @if (session('resent'))
            <div class="mb-4 font-medium text-sm text-green-600">
                Un nouveau lien de vérification a été envoyé à votre adresse email.
            </div>
        @endif

        <p class="text-center">Avant de continuer, veuillez vérifier votre email pour un lien de vérification.</p>
        <p class="text-center">
            Si vous n'avez pas reçu l'email,
        <form method="POST" action="{{ route('verification.resend') }}" class="inline">
            @csrf
            <button type="submit" class="text-blue-600 underline">cliquez ici pour en recevoir un autre.</button>
        </form>
        </p>
    </div>
</x-app>
