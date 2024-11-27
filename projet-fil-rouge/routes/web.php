<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetteController;

Route::get('/', function () {
    return view('statiques.accueil', ['titre' => 'Accueil']);
})->name('accueil');

Route::get('/presentation', function () {
    return view('statiques.presentation', ['titre' => 'Présentation']);
})->name('presentation');

Route::get('/contact', function () {
    return view('statiques.contact', ['titre' => 'Contact']);
})->name('contact');

Route::resource('recettes', RecetteController::class);
Route::post('/recettes', [RecetteController::class, 'store'])->name('recettes.store');
Route::put('/recettes/{recette}', [RecetteController::class, 'update'])->name('recettes.update');

Route::get('/home', function () {
    return view('dashboard');
})->middleware(['auth'])->name('home');

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
});

// Route protégée pour le tableau de bord
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Déconnexion
Route::post('/logout', function () {
    auth()->logout();
    return redirect()->route('login');
})->name('logout');
