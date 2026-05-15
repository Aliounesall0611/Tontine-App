<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\OrganisateurController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MembreDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembreTontineController;
use App\Http\Controllers\MembreCotisationController;
use App\Http\Controllers\MembreProfileController;
use App\Models\User;
use App\Models\Tontine;

/*
|--------------------------------------------------------------------------
| Page d’accueil publique
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Compteurs simples pour la page d’accueil
    $usersCount = User::count();
    $tontinesCount = Tontine::count();

    return view('home', compact('usersCount', 'tontinesCount'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Routes publiques (invité)
|--------------------------------------------------------------------------
*/

// Connexion (seulement pour les invités)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Inscription
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Routes protégées (utilisateur connecté)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Tableau de bord ADMIN (utilisé pour les users role = 'admin')
    // ⚠️ on le met maintenant sur /dashboard au lieu de /
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tableau de bord MEMBRE (users role = 'membre')
    Route::get('/membre/dashboard', [MembreDashboardController::class, 'index'])
        ->name('membre.dashboard');

    // Détail d'une tontine pour un membre
    Route::get('/membre/tontine', [MembreTontineController::class, 'show'])
        ->name('membre.tontine.show');

    // Historique des cotisations d'une tontine pour un membre
    Route::get('/membre/cotisations', [MembreCotisationController::class, 'index'])
        ->name('membre.cotisations.index');

    // Profile d'un membre
    Route::get('/membre/profile', [MembreProfileController::class, 'edit'])
        ->name('membre.profile.edit');
    Route::post('/membre/profile', [MembreProfileController::class, 'update'])
        ->name('membre.profile.update');
    Route::post('/membre/profile/password', [MembreProfileController::class, 'updatePassword'])
        ->name('membre.profile.password');

    // Organisateurs : routes resource complètes (plutôt pour les admins)
    Route::resource('organisateurs', OrganisateurController::class);

    // Membres (gestion par admin)
    Route::resource('membres', MembreController::class);

    // Tontines
    Route::resource('tontines', TontineController::class);

    // Cotisations
    Route::resource('cotisations', CotisationController::class);

    // Tours
    Route::resource('tours', TourController::class);

    // Profil de l'utilisateur connecté
    Route::get('/compte', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/compte', [ProfileController::class, 'update'])->name('profile.update');

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});