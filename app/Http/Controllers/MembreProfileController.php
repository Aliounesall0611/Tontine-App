<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MembreProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        $membre = $user->membre;

        if (! $membre) {
            abort(404, 'Aucun profil membre associé.');
        }

        return view('Membre.profile', compact('membre'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        $membre = $user->membre;

        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'nullable|string|max:255',
            'email'     => 'required|email|max:255|unique:membres,email,' . $membre->id,
            'telephone' => 'required|string|max:20|unique:membres,telephone,' . $membre->id,
            'adresse'   => 'nullable|string|max:255',
        ]);

        $membre->update($validated);

        // On synchronise l'email et le name sur le user
        $user->update([
            'name'  => $membre->nom . ' ' . $membre->prenom,
            'email' => $membre->email,
        ]);

        return back()->with('success', 'Informations mises à jour.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Mot de passe mis à jour.');
    }
}