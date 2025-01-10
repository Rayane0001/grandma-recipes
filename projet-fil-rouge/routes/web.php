<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetteController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\IngredientController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici, vous pouvez enregistrer des routes pour votre application. Ces routes
| sont chargées par le RouteServiceProvider et sont attribuées au groupe de middleware "web".
|
*/

// Routes pour les invités (login, register, forgot-password)
Route::middleware('guest')->group(function () {
    // Login
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Mise à jour du rôle si nécessaire
            if (auth()->user()->role === 'visiteur') {
                auth()->user()->update(['role' => 'user']);
            }

            return redirect()->intended('/dashboard')->with('success', 'Connexion réussie.');
        }

        return back()->withErrors([
            'email' => 'Les informations d’identification sont incorrectes.',
        ]);
    })->name('login.post');

    // Register
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'user', // Rôle par défaut
        ]);

        $user->sendEmailVerificationNotification();

        return redirect()->route('login')->with('success', 'Compte créé avec succès. Veuillez vérifier votre email.');
    })->name('register.post');

    // Forgot Password - Affichage du formulaire
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    // Forgot Password - Traitement de la demande
    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    })->name('password.email');

    // Reset Password - Affichage du formulaire
    Route::get('/reset-password/{token}', function (Request $request, $token) {
        return view('auth.reset-password', ['request' => $request, 'token' => $token]);
    })->name('password.reset');

    // Reset Password - Traitement de la réinitialisation
    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password),
                ])->save();

                $user->setRememberToken(Str::random(60));
                Auth::login($user);
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('dashboard')->with('success', 'Mot de passe réinitialisé.')
            : back()->withErrors(['email' => [__($status)]]);
    })->name('password.update');
});

// Routes de vérification des emails
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect('/dashboard')->with('success', 'Votre email a été vérifié.');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/resend', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Un lien de vérification a été envoyé.');
    })->middleware('throttle:6,1')->name('verification.resend');
});

// Routes protégées par authentification et email vérifié
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', function () {
        return view('statiques.accueil', ['titre' => 'Accueil']);
    })->name('accueil');

    Route::get('/presentation', function () {
        return view('statiques.presentation', ['titre' => 'Présentation']);
    })->name('presentation');

    Route::get('/contact', function () {
        return view('statiques.contact', ['titre' => 'Contact']);
    })->name('contact');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('recettes')->group(function () {
        Route::get('/random', [RecetteController::class, 'showRandom'])->name('recettes.random');
        Route::get('/top-rated', [RecetteController::class, 'topRated'])->name('recettes.top-rated');
        Route::get('/economiques', [RecetteController::class, 'showEconomical'])->name('recettes.economiques');
    });

    // Recettes
    Route::resource('recettes', RecetteController::class);
});

// Déconnexion
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login')->with('success', 'Vous êtes déconnecté.');
})->middleware('auth')->name('logout');

Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');

Route::get('/recettes/categorie/{categorie}', [RecetteController::class, 'showByCategory'])->name('recettes.categorie');

Route::post('/recettes/{recette}/rating', [RecetteController::class, 'addRating'])
    ->name('recettes.addRating')
    ->middleware(['auth', 'verified']); // S'assurer que l'utilisateur est connecté et vérifié

