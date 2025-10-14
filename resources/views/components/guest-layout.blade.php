<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 antialiased flex flex-col min-h-screen">
<!-- Header/Menu -->
<header class="bg-white border-b border-gray-200 shadow-sm">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        <!-- Logo -->
        <a href="{{ route('accueil') }}" class="text-2xl font-extrabold text-blue-600 hover:text-blue-700 transition">
            Les Recettes de MamyLens
        </a>
        <!-- Navigation -->
        <nav class="flex space-x-4">
            <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-500 font-medium">Connexion</a>
            <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition">
                Enregistrement
            </a>
        </nav>
    </div>
</header>

<!-- Contenu principal -->
<main class="flex-1 container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white shadow rounded-lg p-6">
        {{ $slot }}
    </div>
</main>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-6">
    <div class="container mx-auto text-center">
        <p>&copy; {{ date('Y') }} Les Recettes de MamyLens. Tous droits réservés.</p>
        <div class="mt-4 flex justify-center space-x-6">
            <a href="#" class="text-gray-400 hover:text-white transition">Mentions légales</a>
            <a href="#" class="text-gray-400 hover:text-white transition">Politique de confidentialité</a>
            <a href="#" class="text-gray-400 hover:text-white transition">Contact</a>
        </div>
    </div>
</footer>
</body>
</html>
