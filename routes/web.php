<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrganisateurController as AdminOrganisateurController;
use App\Http\Controllers\Admin\MembreController as AdminMembreController;
use App\Http\Controllers\Organisateur\DashboardController as OrganisateurDashboardController;
use App\Http\Controllers\Organisateur\TontineController as OrganisateurTontineController;
use App\Http\Controllers\Organisateur\MembreController as OrganisateurMembreController;
use App\Http\Controllers\Organisateur\TourController as OrganisateurTourController;
use App\Http\Controllers\Organisateur\CotisationController as OrganisateurCotisationController;
use App\Http\Controllers\Membre\MembreDashboardController;
use App\Http\Controllers\Membre\MembreTontineController;
use App\Http\Controllers\Membre\MembreCotisationController;
use App\Http\Controllers\Membre\MembreProfileController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use App\Models\Tontine;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Page d'accueil publique
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $usersCount = User::count();
    $tontinesCount = Tontine::count();
    return view('home', compact('usersCount', 'tontinesCount'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Routes publiques (invité)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

/*
|--------------------------------------------------------------------------
| Routes protégées (utilisateur connecté)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ESPACE ADMIN (Gestion globale)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Gestion des organisateurs (CRUD complet)
        Route::resource('organisateurs', AdminOrganisateurController::class);

        // =============================================
        // Gestion des membres (CRUD complet)
        // =============================================
        Route::resource('membres', AdminMembreController::class);

        // =============================================
        // Vue globale des tontines
        // =============================================
        Route::get('/tontines', [AdminDashboardController::class, 'tontines'])->name('tontines.index');
        Route::get('/tontines/{tontine}', [AdminDashboardController::class, 'showTontine'])->name('tontines.show');

       // Profil admin
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });

    /*
    |--------------------------------------------------------------------------
    | ESPACE ORGANISATEUR
    |--------------------------------------------------------------------------
    */
    Route::prefix('organisateur')->name('organisateur.')->middleware('organisateur')->group(function () {

        // Dashboard
        Route::get('/dashboard', [OrganisateurDashboardController::class, 'index'])->name('dashboard');

        // Gestion des tontines (CRUD complet)
        Route::resource('tontines', OrganisateurTontineController::class);

        // Gestion des membres (CRUD complet)
        Route::resource('membres', OrganisateurMembreController::class);

        // Gestion des tours et cotisations
        Route::prefix('tontines/{tontine}')->group(function () {
            Route::resource('tours', OrganisateurTourController::class);

            Route::get('/cotisations', [OrganisateurCotisationController::class, 'index'])->name('cotisations.index');
            Route::get('/cotisations/create', [OrganisateurCotisationController::class, 'create'])->name('cotisations.create');
            Route::post('/cotisations', [OrganisateurCotisationController::class, 'store'])->name('cotisations.store');
            Route::get('/cotisations/{cotisation}/edit', [OrganisateurCotisationController::class, 'edit'])->name('cotisations.edit');
            Route::put('/cotisations/{cotisation}', [OrganisateurCotisationController::class, 'update'])->name('cotisations.update');
            Route::delete('/cotisations/{cotisation}', [OrganisateurCotisationController::class, 'destroy'])->name('cotisations.destroy');
            // Valider une cotisation (marquer comme payée)
        Route::post('/cotisations/{cotisation}/valider', [OrganisateurCotisationController::class, 'valider'])
            ->name('cotisations.valider');
            // Annuler une cotisation (remettre en attente)
        Route::post('/cotisations/{cotisation}/annuler', [OrganisateurCotisationController::class, 'annuler'])
            ->name('cotisations.annuler');
            Route::post('/tours/{tour}/payer-tout', [OrganisateurCotisationController::class, 'payerTour'])
            ->name('cotisations.payerTour');
            // Terminer un tour et passer au suivant
        Route::post('/tours/{tour}/terminer', [OrganisateurTourController::class, 'terminer'])
            ->name('tours.terminer');

            // Paiement groupé
            Route::post('/tours/{tour}/paiements', [OrganisateurCotisationController::class, 'payerTour'])->name('tours.payer');
        });

        // Profil
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

    /*
    |--------------------------------------------------------------------------
    | ESPACE MEMBRE
    |--------------------------------------------------------------------------
    */
    Route::prefix('membre')->name('membre.')->middleware('membre')->group(function () {

        Route::get('/dashboard', [MembreDashboardController::class, 'index'])->name('dashboard');
        Route::get('/tontine', [MembreTontineController::class, 'show'])->name('tontine.show');
        Route::get('/cotisations', [MembreCotisationController::class, 'index'])->name('cotisations.index');
        Route::get('/cotisations/{cotisation}', [MembreCotisationController::class, 'show'])->name('cotisations.show');

        Route::get('/profile', [MembreProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [MembreProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/password', [MembreProfileController::class, 'updatePassword'])->name('profile.password');
    });

    /*
    |--------------------------------------------------------------------------
    | Profil commun et déconnexion
    |--------------------------------------------------------------------------
    */
    Route::get('/compte', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/compte', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
