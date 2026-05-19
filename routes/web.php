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
| routes/web.php
|--------------------------------------------------------------------------
|
| Ici, on déclare toutes les routes "web" de l'application :
| - page d’accueil publique
| - routes d’authentification (login / register)
| - routes protégées accessibles uniquement aux utilisateurs connectés
|   (admin + membre), avec différentes sections selon le rôle.
|
*/

/*
|--------------------------------------------------------------------------
| Page d’accueil publique
|--------------------------------------------------------------------------
|
| Route GET "/" (page d’accueil accessible à tout le monde).
| On y affiche quelques statistiques simples (nombre d’utilisateurs,
| nombre de tontines) récupérées depuis la base.
|
*/

Route::get('/', function () {
    // Compter tous les utilisateurs enregistrés
    $usersCount = User::count();

    // Compter toutes les tontines enregistrées
    $tontinesCount = Tontine::count();

    // On envoie ces valeurs à la vue "home.blade.php"
    return view('home', compact('usersCount', 'tontinesCount'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Routes publiques (invité)
|--------------------------------------------------------------------------
|
| Ces routes sont accessibles sans être connecté.
| On les protège avec le middleware "guest" pour empêcher un utilisateur
| déjà connecté de revoir la page de login.
|
*/

// Groupe de routes réservé aux invités (non connectés)
Route::middleware('guest')->group(function () {
    // Formulaire de connexion (GET)
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    // Traitement du formulaire de connexion (POST)
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');
});

// Formulaire d’inscription (accessible publiquement)
Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

// Traitement du formulaire d’inscription
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.post');

/*
|--------------------------------------------------------------------------
| Routes protégées (utilisateur connecté)
|--------------------------------------------------------------------------
|
| Toutes les routes définies dans ce groupe nécessitent :
| - être connecté ("auth")
| - et passer par le middleware "prevent-back-history" qui empêche
|   de revenir sur les pages protégées après déconnexion via le
|   bouton "Retour" du navigateur. [web:171][web:178]
|
| À l’intérieur, on a :
| - le dashboard ADMIN
| - le dashboard MEMBRE + ses pages (tontine, cotisations, profil)
| - les resources de gestion (organisateurs, membres, tontines,
|   cotisations, tours)
| - la gestion du profil de l’utilisateur connecté
| - la déconnexion
|
*/

Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Tableau de bord ADMIN
    |--------------------------------------------------------------------------
    |
    | Route du tableau de bord principal (admin).
    | C’est ici que les utilisateurs avec le rôle "admin" arriveront
    | après connexion. (Le contrôleur pourra vérifier le rôle.)
    |
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Tableau de bord MEMBRE
    |--------------------------------------------------------------------------
    |
    | Route du tableau de bord pour les utilisateurs ayant le rôle "membre".
    | Permet d’afficher une vue différente de celle de l’admin.
    |
    */
    Route::get('/membre/dashboard', [MembreDashboardController::class, 'index'])
        ->name('membre.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Espace MEMBRE : Tontine
    |--------------------------------------------------------------------------
    |
    | Affiche le détail de la tontine d’un membre connecté.
    | Le contrôleur "MembreTontineController" se charge de retrouver
    | la tontine liée à ce membre (via les relations).
    |
    */
    Route::get('/membre/tontine', [MembreTontineController::class, 'show'])
        ->name('membre.tontine.show');

    /*
    |--------------------------------------------------------------------------
    | Espace MEMBRE : Cotisations
    |--------------------------------------------------------------------------
    |
    | Affiche l’historique des cotisations du membre connecté pour sa tontine.
    | Le contrôleur "MembreCotisationController" filtre les cotisations
    | par rapport au membre authentifié.
    |
    */
    Route::get('/membre/cotisations', [MembreCotisationController::class, 'index'])
        ->name('membre.cotisations.index');

    /*
    |--------------------------------------------------------------------------
    | Espace MEMBRE : Profil
    |--------------------------------------------------------------------------
    |
    | Permet au membre de consulter et de modifier ses informations
    | personnelles, ainsi que son mot de passe.
    |
    */
    // Affichage du formulaire de profil
    Route::get('/membre/profile', [MembreProfileController::class, 'edit'])
        ->name('membre.profile.edit');

    // Mise à jour des infos de profil
    Route::post('/membre/profile', [MembreProfileController::class, 'update'])
        ->name('membre.profile.update');

    // Mise à jour du mot de passe
    Route::post('/membre/profile/password', [MembreProfileController::class, 'updatePassword'])
        ->name('membre.profile.password');

    /*
    |--------------------------------------------------------------------------
    | Gestion des organisateurs (ADMIN)
    |--------------------------------------------------------------------------
    |
    | Route::resource génère automatiquement toutes les routes CRUD
    | pour le contrôleur "OrganisateurController" :
    | - index, create, store, show, edit, update, destroy. [web:175][web:179]
    |
    | Ces routes sont destinées à la gestion des organisateurs par l’admin.
    |
    */
    Route::resource('organisateurs', OrganisateurController::class);

    /*
    |--------------------------------------------------------------------------
    | Gestion des membres (ADMIN)
    |--------------------------------------------------------------------------
    |
    | Même principe : toutes les routes CRUD pour le modèle "Membre".
    |
    */
    Route::resource('membres', MembreController::class);

    /*
    |--------------------------------------------------------------------------
    | Gestion des tontines (ADMIN)
    |--------------------------------------------------------------------------
    |
    | Toutes les routes CRUD pour les tontines.
    | Exemple d’URL générées :
    | - GET  /tontines          -> index
    | - GET  /tontines/create   -> create
    | - POST /tontines          -> store
    | - GET  /tontines/{id}     -> show
    | - GET  /tontines/{id}/edit -> edit
    | - PUT  /tontines/{id}     -> update
    | - DELETE /tontines/{id}   -> destroy. [web:179]
    |
    */
    Route::resource('tontines', TontineController::class);

    /*
    |--------------------------------------------------------------------------
    | Gestion des cotisations (ADMIN)
    |--------------------------------------------------------------------------
    |
    | Routes CRUD pour les cotisations (paiements des membres).
    |
    */
    Route::resource('cotisations', CotisationController::class);

    /*
    |--------------------------------------------------------------------------
    | Gestion des tours (ADMIN)
    |--------------------------------------------------------------------------
    |
    | Routes CRUD pour les tours de versement de chaque tontine.
    |
    */
    Route::resource('tours', TourController::class);

    /*
    |--------------------------------------------------------------------------
    | Profil de l’utilisateur connecté (ADMIN ou MEMBRE)
    |--------------------------------------------------------------------------
    |
    | Permet à n’importe quel utilisateur connecté (admin ou membre) de
    | gérer les infos de son compte via "ProfileController".
    | (Cette partie est distincte du profil membre spécifique ci‑dessus.)
    |
    */
    // Affichage du formulaire de compte
    Route::get('/compte', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Mise à jour des informations de compte
    Route::post('/compte', [ProfileController::class, 'update'])
        ->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | Déconnexion
    |--------------------------------------------------------------------------
    |
    | Route POST pour déconnecter l’utilisateur.
    | Après logout, le middleware "prevent-back-history" empêche
    | l’accès aux pages protégées via le bouton "Retour". [web:171][web:172]
    |
    */
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
