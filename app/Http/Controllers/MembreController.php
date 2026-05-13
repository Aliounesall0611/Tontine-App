<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MembreController extends Controller
{
    /**
     * Afficher la liste des membres .
     */
    public function index()
    {
        $membres = Membre::with('tontine')
        ->orderBy('nom')
        ->paginate(10);

        return view('membres.index',compact('membres'));
    }

    /**
     * Afficher le formulaire de création d'un membre.
     */
    public function create()
    {
        $tontines = Tontine::orderBy('nom')->get();
        return view('membres.create', compact('tontines'));
    }

    /**
     * Enregistrer un nouveau membre en base.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'nullable|string|max:255',
            'telephone'      => 'required|string|max:20|unique:membres,telephone',
            'adresse'        => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date|before:today',
            'cni'            => 'required|string|max:50|unique:membres,cni',
            'tontine_id'     => 'required|exists:tontines,id',
            'email'          => 'required|email|max:255|unique:membres,email',
            'password'       => 'required|string|min:8|confirmed',
        ]);

        // Données pour le membre (on enlève les champs auth)
        $membreData = collect($validated)
            ->except(['password', 'password_confirmation'])
            ->toArray();

        $membre = Membre::create($membreData);

        // Création du User lié
        User::create([
            'name'      => $membre->nom . ' ' . $membre->prenom,
            'email'     => $membre->email,
            'password'  => Hash::make($validated['password']),
            'role'      => 'membre',
            'membre_id' => $membre->id,
        ]);

        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre et compte créé avec succès.');
    }

    /**
     * Afficher le détail d'un membre
     */
    public function show(Membre $membre)
    {
        //Charger les membres
        $membre->load(
            'tontine', //Tontine du membre
            'cotisations.tontine', //tontine de chaque cotisation
            'cotisations.tour', //tour de chaque cotisation
            );

        return view('membres.show', compact('membre'));
    }

    /**
     * Afficher le formulaire d'édition d'un membre.
     */
    public function edit(Membre $membre)
    {
        $tontines = Tontine::orderBy('nom')->get();

        return view('membres.edit', compact('membre', 'tontines'));
    }

    /**
     * Mettre à jour un membre.
     */
    public function update(Request $request, Membre $membre)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'nullable|string|max:255',
            'telephone'      => 'required|string|max:20|unique:membres,telephone,' . $membre->id,
            'adresse'        => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date|before:today',
            'cni'            => 'required|string|max:50|unique:membres,cni,' . $membre->id,
            'tontine_id'     => 'required|exists:tontines,id',
            'email'          => 'required|email|max:255|unique:membres,email',
        ]);

        $membre->update($validated);

        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre mis à jour avec succès.');
    }

    /**
     * Supprimer un membre.
     */
    public function destroy(Membre $membre)
    {
        $membre->delete();

        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre supprimé avec succès.');
    }
}