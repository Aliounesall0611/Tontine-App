<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MembreProfileController extends Controller
{
    /**
     * Afficher le formulaire de profil du membre.
     *
     * Cette page permet au membre de consulter et modifier ses informations
     * personnelles (nom, email, téléphone, adresse).
     */
    public function edit()
    {
        // Récupérer l'utilisateur connecté
        $user = Auth::user();

        // Vérifier que l'utilisateur est connecté et qu'il a le rôle "membre"
        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        // Récupérer le profil Membre associé à cet utilisateur
        $membre = $user->membre;

        // Si aucun profil membre n'est lié, on renvoie une erreur 404
        if (! $membre) {
            abort(404, 'Aucun profil membre associé.');
        }

        // On envoie l'objet Membre à la vue "Membre.profile"
        return view('Membre.profile', compact('membre'));
    }

    /**
     * Mettre à jour les informations de profil du membre.
     *
     * On met à jour :
     * - les infos dans la table "membres"
     * - puis on synchronise "name" et "email" dans la table "users"
     *   pour rester cohérent.
     */
    public function update(Request $request)
    {
        // Utilisateur connecté
        $user = Auth::user();

        // Sécurité : s'assurer que c'est bien un membre
        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        // Profil Membre associé
        $membre = $user->membre;

        // Validation des nouvelles infos de profil
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'nullable|string|max:255',
            // unique:membres,email,<id> => permet de garder son propre email
            // sans être bloqué par la règle unique. [web:210][web:211]
            'email'     => 'required|email|max:255|unique:membres,email,' . $membre->id,
            'telephone' => 'required|string|max:20|unique:membres,telephone,' . $membre->id,
            'adresse'   => 'nullable|string|max:255',
        ]);

        // Mise à jour des infos dans la table "membres"
        $membre->update($validated);

        // Synchroniser aussi le User lié :
        // - name : concaténation nom + prénom
        // - email : même email que le membre
        $user->update([
            'name'  => $membre->nom . ' ' . $membre->prenom,
            'email' => $membre->email,
        ]);

        return back()->with('success', 'Informations mises à jour.');
    }

    /**
     * Mettre à jour le mot de passe du membre.
     *
     * On sépare la mise à jour du mot de passe du reste du profil pour :
     * - demander obligatoirement l'ancien mot de passe
     * - valider un nouveau mot de passe + confirmation.
     */
    public function updatePassword(Request $request)
    {
        // Utilisateur connecté
        $user = Auth::user();

        // Vérifier le rôle "membre"
        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        // Validation des champs du formulaire de changement de mot de passe
        $request->validate([
            'current_password' => 'required',                  // mot de passe actuel obligatoire
            'password'         => 'required|string|min:8|confirmed', // nouveau mot de passe + confirmation
        ]);

        // Vérifier que le mot de passe actuel saisi correspond bien
        // au mot de passe stocké (hashé) dans la base. [web:181][web:242]
        if (! Hash::check($request->current_password, $user->password)) {
            // Si ce n'est pas le cas, on renvoie une erreur sur le champ current_password
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        // Si tout est OK : mise à jour du mot de passe (en le hashant)
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Mot de passe mis à jour.');
    }
}