<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire d'inscription.
     *
     * Cette méthode retourne simplement la vue qui contient
     * le formulaire d'inscription (auth/register.blade.php).
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Traiter l'inscription d'un nouvel utilisateur.
     *
     * Étapes :
     * 1. Valider les données envoyées par le formulaire.
     * 2. Créer un nouvel utilisateur dans la table users.
     * 3. Connecter automatiquement cet utilisateur.
     * 4. Rediriger vers le dashboard avec un message de succès.
     */
    public function register(Request $request)
    {
        // 1. Validation des champs du formulaire
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email', // email doit être unique
            'password'              => 'required|min:6|confirmed',
            // "confirmed" signifie qu'il faut un champ "password_confirmation"
            // identique au champ "password" dans le formulaire.
        ]);

        // 2. Création de l'utilisateur en base de données
        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            // On ne stocke jamais le mot de passe en clair, on le hash. [web:181]
            'password'  => Hash::make($validated['password']),
            // Par défaut, on donne le rôle "admin" à cet utilisateur.
            // -> À adapter si vous voulez créer d'autres rôles à l'inscription.
            'role'      => 'admin',
            // Pas de lien avec un membre (table membres) pour l'instant.
            'membre_id' => null,
        ]);

        // 3. Connexion automatique de l'utilisateur fraîchement créé
        Auth::login($user);

        // 4. Redirection vers le tableau de bord admin
        return redirect()->route('dashboard')
            ->with('success', 'Compte créé et connexion réussie.');
    }

    /**
     * Afficher le formulaire de connexion.
     *
     * Retourne la vue qui contient le formulaire de login (auth/login.blade.php).
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Traiter la connexion (login) d'un utilisateur.
     *
     * Étapes :
     * 1. Valider les champs saisis (email + mot de passe).
     * 2. Tenter la connexion avec Auth::attempt().
     * 3. Si OK, régénérer la session pour la sécurité
     *    puis rediriger selon le rôle (admin ou membre).
     * 4. Si KO, renvoyer vers le formulaire avec un message d’erreur.
     */
    public function login(Request $request)
    {
        // 1. Validation des identifiants reçus
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2. Tentative de connexion avec les identifiants
        // Auth::attempt vérifie que l'email existe et que le mot de passe
        // correspond au hash stocké en base. [web:181]
        if (Auth::attempt($credentials)) {
            // 3. Regénérer l'ID de session pour éviter les attaques
            // de fixation de session (bonne pratique de sécurité). [web:183][web:187]
            $request->session()->regenerate();

            // Récupération de l'utilisateur connecté
            $user = Auth::user();

            // 3.a Redirection selon le rôle de l'utilisateur
            if ($user->role === 'admin') {
                // Redirection vers le dashboard admin
                // redirect()->intended permet de renvoyer vers la page
                // que l'utilisateur voulait visiter avant d'être redirigé vers login. [web:183]
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Connexion réussie (admin).');
            }

            if ($user->role === 'membre') {
                // Redirection vers le dashboard membre
                return redirect()->intended(route('membre.dashboard'))
                    ->with('success', 'Connexion réussie (membre).');
            }

            // 3.b Cas de secours (au cas où le rôle ne serait pas reconnu)
            // On renvoie quand même vers le dashboard admin par défaut.
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Connexion réussie.');
        }

        // 4. Si Auth::attempt échoue : identifiants incorrects
        // On renvoie l'utilisateur sur la page précédente avec un message d'erreur.
        // onlyInput('email') permet de garder l'email saisi dans le champ.
        return back()
            ->withErrors(['email' => 'Identifiants invalides.'])
            ->onlyInput('email');
    }

    /**
     * Déconnexion de l'utilisateur.
     *
     * Étapes :
     * 1. Appeler Auth::logout() pour déconnecter.
     * 2. Invalider la session actuelle.
     * 3. Régénérer le token CSRF.
     * 4. Rediriger vers la page de login.
     */
    public function logout(Request $request)
    {
        // 1. Déconnexion Laravel : supprime l'utilisateur authentifié de la session. [web:189]
        Auth::logout();

        // 2. Invalider la session pour supprimer toutes les données en mémoire
        $request->session()->invalidate();

        // 3. Régénérer un nouveau token CSRF pour la prochaine session
        // (évite d’éventuelles réutilisations d’ancien token). [web:186][web:187]
        $request->session()->regenerateToken();

        // 4. Redirection vers la page de connexion
        return redirect()->route('login');
    }
}