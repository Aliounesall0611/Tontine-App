<?php

namespace App\Http\Controllers\Organisateur;

use App\Http\Controllers\Controller;
use App\Models\Membre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MembreController extends Controller
{
    public function index()
    {
        $organisateur = Auth::user()->organisateur;
        $membres = $organisateur->membres()->latest()->paginate(10);
        return view('organisateur.membres.index', compact('membres'));
    }

    public function create()
    {
        return view('organisateur.membres.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'telephone' => 'required|string',
        'adresse' => 'required|string',
        'cni' => 'required|string', // Ajout de la validation CNI
        'password' => 'required|string|min:8|confirmed',
    ]);

    $organisateur = Auth::user()->organisateur;

    // Créer l'utilisateur
    $user = User::create([
        'name' => $validated['prenom'] . ' ' . $validated['nom'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'membre',
    ]);

    // Créer le membre avec CNI
    Membre::create([
        'user_id' => $user->id,
        'organisateur_id' => $organisateur->id,
        'nom' => $validated['nom'],
        'prenom' => $validated['prenom'],
        'email' => $validated['email'],
        'telephone' => $validated['telephone'],
        'adresse' => $validated['adresse'],
        'cni' => $validated['cni'], // Ajout du CNI
    ]);

    return redirect()->route('organisateur.membres.index')
        ->with('success', 'Membre créé avec succès !');
}

    public function edit(Membre $membre)
    {
        $this->authorizeMembre($membre);
        return view('organisateur.membres.edit', compact('membre'));
    }

    public function update(Request $request, Membre $membre)
    {
        $this->authorizeMembre($membre);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $membre->user_id,
            'telephone' => 'required|string',
            'adresse' => 'required|string',
        ]);

        // Mettre à jour l'utilisateur
        if ($membre->user) {
            $membre->user->update([
                'name' => $validated['prenom'] . ' ' . $validated['nom'],
                'email' => $validated['email'],
            ]);
        }

        // Mettre à jour le membre
        $membre->update($validated);

        return redirect()->route('organisateur.membres.index')
            ->with('success', 'Membre mis à jour avec succès !');
    }

    public function destroy(Membre $membre)
    {
        $this->authorizeMembre($membre);

        if ($membre->user) {
            $membre->user->delete();
        }
        $membre->delete();

        return redirect()->route('organisateur.membres.index')
            ->with('success', 'Membre supprimé avec succès !');
    }

    private function authorizeMembre(Membre $membre)
    {
        if ($membre->organisateur_id !== Auth::user()->organisateur->id) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer ce membre.');
        }
    }

    public function show(Membre $membre)
{
    $this->authorizeMembre($membre);
    $membre->load(['tontines', 'cotisations.tour.tontine']);
    return view('organisateur.membres.show', compact('membre'));
}
}