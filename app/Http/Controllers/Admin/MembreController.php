<?php
// app/Http/Controllers/Admin/MembreController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MembreController extends Controller
{
    /**
     * Affiche la liste de tous les membres de la plateforme
     */
    public function index()
    {
        $membres = Membre::with(['organisateur.user', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.membres.index', compact('membres'));
    }

    /**
     * Affiche le formulaire de création d'un membre
     * (L'admin peut créer un membre pour n'importe quel organisateur)
     */
    public function create()
    {
        // Récupérer tous les organisateurs pour les associer
        $organisateurs = \App\Models\Organisateur::with('user')->get();
        return view('admin.membres.create', compact('organisateurs'));
    }

    /**
     * Enregistre un nouveau membre dans la base de données
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'telephone' => 'required|string|max:20',
        'adresse' => 'required|string|max:255',
        'organisateur_id' => 'required|exists:organisateurs,id',
        'cni' => 'required|string|max:255', // ✅ Validation CNI ajoutée
        'password' => 'required|string|min:8|confirmed',
    ]);

    // 1. Créer le compte utilisateur
    $user = User::create([
        'name' => $validated['prenom'] . ' ' . $validated['nom'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'membre',
    ]);

    // 2. Créer le profil membre avec CNI
    Membre::create([
        'user_id' => $user->id,
        'organisateur_id' => $validated['organisateur_id'],
        'nom' => $validated['nom'],
        'prenom' => $validated['prenom'],
        'email' => $validated['email'],
        'telephone' => $validated['telephone'],
        'adresse' => $validated['adresse'],
        'cni' => $validated['cni'], // ✅ Ajout du CNI
    ]);

    return redirect()->route('admin.membres.index')
        ->with('success', 'Membre créé avec succès !');
}
    /**
     * Affiche les détails d'un membre spécifique
     */
    public function show(Membre $membre)
    {
        $membre->load(['organisateur.user', 'user', 'tontines', 'cotisations']);
        return view('admin.membres.show', compact('membre'));
    }

    /**
     * Affiche le formulaire d'édition d'un membre
     */
    public function edit(Membre $membre)
    {
        $membre->load('user');
        $organisateurs = \App\Models\Organisateur::with('user')->get();
        return view('admin.membres.edit', compact('membre', 'organisateurs'));
    }

    /**
     * Met à jour les informations d'un membre
     */
   public function update(Request $request, Membre $membre)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $membre->user_id,
        'telephone' => 'required|string|max:20',
        'adresse' => 'required|string|max:255',
        'organisateur_id' => 'required|exists:organisateurs,id',
        'cni' => 'required|string|max:255', // ✅ Validation CNI
    ]);

    // 1. Mettre à jour l'utilisateur
    $membre->user->update([
        'name' => $validated['prenom'] . ' ' . $validated['nom'],
        'email' => $validated['email'],
    ]);

    // 2. Mettre à jour le membre
    $membre->update([
        'nom' => $validated['nom'],
        'prenom' => $validated['prenom'],
        'email' => $validated['email'],
        'telephone' => $validated['telephone'],
        'adresse' => $validated['adresse'],
        'organisateur_id' => $validated['organisateur_id'],
        'cni' => $validated['cni'], // ✅ Mise à jour CNI
    ]);

    return redirect()->route('admin.membres.index')
        ->with('success', 'Membre mis à jour avec succès !');
}
    /**
     * Supprime un membre de la plateforme
     */
    public function destroy(Membre $membre)
    {
        // Supprimer d'abord l'utilisateur associé
        if ($membre->user) {
            $membre->user->delete();
        }

        // Puis supprimer le membre
        $membre->delete();

        return redirect()->route('admin.membres.index')
            ->with('success', 'Membre supprimé avec succès !');
    }

    /**
     * Recherche des membres
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $membres = Membre::where('nom', 'LIKE', "%{$query}%")
            ->orWhere('prenom', 'LIKE', "%{$query}%")
            ->orWhere('email', 'LIKE', "%{$query}%")
            ->with(['organisateur.user', 'user'])
            ->paginate(10);

        return view('admin.membres.index', compact('membres'));
    }
}
