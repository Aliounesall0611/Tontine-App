<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    // Afficher le formulaire d'inscription
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Traiter l'inscription
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:6|confirmed',
            // password_confirmation doit exister dans le formulaire
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'      => 'admin',      // <--- IMPORTANT
            'membre_id' => null,
        ]);

        // Connecter directement l'utilisateur après inscription
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Compte créé et connexion réussie.');
    }

    // Affiche le formulaire de connexion
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Traite la soumission du formulaire
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirection selon le rôle
        if ($user->role === 'admin') {
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Connexion réussie (admin).');
        }

        if ($user->role === 'membre') {
            return redirect()->intended(route('membre.dashboard'))
                ->with('success', 'Connexion réussie (membre).');
        }

            //fallback au cas ou
            return redirect()->intended(route('dashboard'))
                ->with('success', 'Connexion réussie.');
        }

        return back()
            ->withErrors(['email' => 'Identifiants invalides.'])
            ->onlyInput('email');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}