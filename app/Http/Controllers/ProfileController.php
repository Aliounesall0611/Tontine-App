<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Afficher le formulaire "Mon compte" pour l'utilisateur connecté.
     *
     * Cette page est utilisée côté ADMIN (ou utilisateur back-office) pour
     * modifier :
     * - le nom
     * - l'email
     * - éventuellement le mot de passe.
     */
    public function edit()
    {
        // Récupérer l'utilisateur actuellement connecté
        $user = Auth::user();

        // Envoyer cet utilisateur à la vue admin/pages/profile/edit.blade.php
        return view('admin.pages.profile.edit', compact('user'));
    }

    /**
     * Mettre à jour le profil de l'utilisateur connecté.
     *
     * On met à jour :
     * - name (obligatoire)
     * - email (obligatoire et unique dans la table users)
     * - password (optionnel, seulement si un nouveau mot de passe est saisi).
     */
    public function update(Request $request)
    {
        // Utilisateur connecté
        $user = Auth::user();

        // Validation des données envoyées par le formulaire
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                // Règle unique sur la table users, colonne email,
                // en ignorant l'ID de l'utilisateur actuel :
                // cela permet de garder son email sans être bloqué par "unique". [web:210][web:215][web:212]
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            // Mot de passe optionnel :
            // - "nullable" => le champ peut être vide (on ne le change pas)
            // - "confirmed" => nécessite un champ password_confirmation identique. [web:262][web:263]
            'password' => ['nullable', 'min:6', 'confirmed'],
        ]);

        // Mise à jour des champs de base
        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        // Si un nouveau mot de passe a été saisi, on le hash et on l'enregistre
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        // Sauvegarde des modifications dans la base
        $user->save();

        // Redirection vers la page de profil avec un message de succès
        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}
