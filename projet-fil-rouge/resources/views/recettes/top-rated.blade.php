@extends('layouts.app')

@section('content')
    <h1>Recettes mieux notées</h1>
    <ul>
        @forelse ($recettes as $recette)
            <li>{{ $recette->nom }} - Note : {{ $recette->rating }}</li>
        @empty
            <p>Aucune recette trouvée.</p>
        @endforelse
    </ul>
@endsection
