<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titre ?? 'Les recettes de MamyLens' }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<x-menu></x-menu>

<main>
    {{ $slot }}
</main>

<aside>
    <x-aside></x-aside>
</aside>

<footer>
    <x-footer></x-footer>
</footer>
</body>
</html>
