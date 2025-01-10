<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Page d'accueil et pages statiques
Route::get('/', function () {
    return view('statiques.accueil', ['titre' => 'Accueil']);
})->name('accueil');

Route::get('/presentation', function () {
    return view('statiques.presentation', ['titre' => 'Présentation']);
})->name('presentation');

Route::get('/contact', function () {
    return view('statiques.contact', ['titre' => 'Contact']);
})->name('contact');

// Routes pour les recettes, protégées par middleware auth
Route::middleware('auth')->group(function () {
    Route::resource('recettes', RecetteController::class)->except(['show', 'index']); // Routes protégées sauf show et index
    Route::get('/recettes', [RecetteController::class, 'index'])->name('recettes.index');
    Route::get('/recettes/{recette}', [RecetteController::class, 'show'])->name('recettes.show');
});

// Accès au tableau de bord protégé
Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Routes pour les invités
Route::middleware('guest')->group(function () {
    // Affichage des formulaires de connexion et d'inscription
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');

    // Traitement des formulaires
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Connexion réussie.');
        }

        dd($credentials, Auth::attempt($credentials)); // Debugging
        return back()->withErrors([
            'email' => 'Les informations d’identification sont incorrectes.',
        ]);
    })->name('login.post');

    Route::post('/register', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('login')->with('success', 'Compte créé avec succès. Veuillez vous connecter.');
    })->name('register.post');
});

// Déconnexion
Route::post('/logout', function () {
    auth()->logout();
    return redirect()->route('login')->with('success', 'Vous êtes déconnecté.');
})->name('logout');
