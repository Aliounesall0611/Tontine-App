<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organisateur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OrganisateurController extends Controller
{
    public function index()
    {
        $organisateurs = Organisateur::with('user')->latest()->paginate(10);
        return view('admin.organisateurs.index', compact('organisateurs'));
    }

    public function create()
    {
        return view('admin.organisateurs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'cni' => 'required|string|unique:organisateurs,cni',
            'adresse' => 'required|string',
            'telephone' => 'required|string',
            'date_naissance' => 'required|date',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'name' => $validated['prenom'] . ' ' . $validated['nom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'organisateur',
        ]);

        // Créer l'organisateur
        Organisateur::create([
            'user_id' => $user->id,
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'cni' => $validated['cni'],
            'adresse' => $validated['adresse'],
            'telephone' => $validated['telephone'],
            'date_naissance' => $validated['date_naissance'],
        ]);

        return redirect()->route('admin.organisateurs.index')
            ->with('success', 'Organisateur créé avec succès !');
    }

    public function edit(Organisateur $organisateur)
    {
        $organisateur->load('user');
        return view('admin.organisateurs.edit', compact('organisateur'));
    }

    public function update(Request $request, Organisateur $organisateur)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $organisateur->user_id,
            'cni' => 'required|string|unique:organisateurs,cni,' . $organisateur->id,
            'adresse' => 'required|string',
            'telephone' => 'required|string',
            'date_naissance' => 'required|date',
        ]);

        // Mettre à jour l'utilisateur
        $organisateur->user->update([
            'name' => $validated['prenom'] . ' ' . $validated['nom'],
            'email' => $validated['email'],
        ]);

        // Mettre à jour l'organisateur
        $organisateur->update($validated);

        return redirect()->route('admin.organisateurs.index')
            ->with('success', 'Organisateur mis à jour avec succès !');
    }

 public function show(Organisateur $organisateur)
{
    // Charger les tontines
    $organisateur->load(['tontines']);

    // Charger les membres manuellement si la colonne existe
    try {
        $organisateur->load(['membres']);
    } catch (\Exception $e) {
        // Si la colonne n'existe pas encore, on continue
        $organisateur->membres = collect();
    }

    // Charger l'utilisateur si user_id existe
    if ($organisateur->user_id) {
        $organisateur->load('user');
    }

    return view('admin.organisateurs.show', compact('organisateur'));
}

    public function destroy(Organisateur $organisateur)
{
    // Vérifier si l'organisateur a un utilisateur associé
    if ($organisateur->user) {
        // Supprimer l'utilisateur
        $organisateur->user->delete();
    }

    // Supprimer l'organisateur
    $organisateur->delete();

    return redirect()->route('admin.organisateurs.index')
        ->with('success', 'Organisateur supprimé avec succès !');
}
}
