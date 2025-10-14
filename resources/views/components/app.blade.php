<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titre ?? 'Les recettes de MamyLens' }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 antialiased flex flex-col min-h-screen">
<!-- Menu -->
<x-menu />

<!-- Contenu principal -->
<main class="flex-1 container mx-auto px-4 py-8">
    @if(session('msg'))
        <x-message-info :type="session('type')" :message="session('msg')" />
    @endif

    {{ $slot }}
</main>

<!-- Footer -->
<x-footer />
</body>
</html>
