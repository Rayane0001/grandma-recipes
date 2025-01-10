<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetteController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici, vous pouvez enregistrer des routes pour votre application. Ces routes
| sont chargées par le RouteServiceProvider et sont attribuées au groupe de middleware "web".
|
*/

// Routes pour les invités (login, register)
Route::middleware('guest')->group(function () {
    // Afficher les formulaires de login et register
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');

    // Login POST
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // S'assurer que les utilisateurs connectés ont au moins le rôle 'user'
            if (auth()->user()->role === 'visiteur') {
                auth()->user()->update(['role' => 'user']);
            }

            return redirect()->intended('/dashboard')->with('success', 'Connexion réussie.');
        }

        return back()->withErrors([
            'email' => 'Les informations d’identification sont incorrectes.',
        ]);
    })->name('login.post');

    // Register POST
    Route::post('/register', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'user', // Assigne 'user' par défaut
        ]);

        $user->sendEmailVerificationNotification(); // Envoi de l'email de vérification

        return redirect()->route('login')->with('success', 'Compte créé avec succès. Veuillez vérifier votre email avant de vous connecter.');
    })->name('register.post');
});

// Routes de Vvvérification des Emails
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/dashboard')->with('success', 'Votre adresse email a été vérifiée.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/resend', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('success', 'Un nouveau lien de vérification a été envoyé à votre adresse email.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.resend');

// Routes protégées par authentication et vérification d'email
Route::middleware(['auth', 'verified'])->group(function () {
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

    // Tableau de bord protégé avec vérification d'email
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes resource pour les recettes
    Route::resource('recettes', RecetteController::class);
});

// Déconnexion (protégée par middleware 'auth')
Route::post('/logout', function () {
    auth()->logout();
    return redirect()->route('login')->with('success', 'Vous êtes déconnecté.');
})->middleware('auth')->name('logout');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');
