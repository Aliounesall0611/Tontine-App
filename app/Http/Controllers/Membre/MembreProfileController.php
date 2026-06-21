<?php

namespace App\Http\Controllers\Membre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MembreProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $membre = $user->membre;

        return view('membre.profile.edit', compact('user', 'membre'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $membre = $user->membre;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        // Mettre à jour l'utilisateur
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Mettre à jour le membre
        if ($membre) {
            $membre->update([
                'telephone' => $validated['telephone'] ?? $membre->telephone,
                'adresse' => $validated['adresse'] ?? $membre->adresse,
            ]);
        }

        return redirect()->route('membre.profile.edit')
            ->with('success', 'Profil mis à jour avec succès !');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('membre.profile.edit')
            ->with('success', 'Mot de passe mis à jour avec succès !');
    }
}
