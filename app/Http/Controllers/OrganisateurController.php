<?php

namespace App\Http\Controllers;

use App\Models\Organisateur;
use Illuminate\Http\Request;

class OrganisateurController extends Controller
{
    public function index()
{
    $organisateurs = Organisateur::orderBy('nom')->paginate(10);
    return view('admin.pages.organisateur.index', compact('organisateurs'));
}


    public function create()
    {
        return view('admin.pages.organisateur.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'adresse'        => 'nullable|string|max:255',
            'date_naissance' => 'required|date|before:today',
            'cni'            => 'required|string|unique:organisateurs,cni',
            'telephone'      => 'required|string|max:20|unique:organisateurs,telephone',
        ]);

        // Utiliser les données validées
        $org = new Organisateur();
        $org->nom            = $validated['nom'];
        $org->prenom         = $validated['prenom'];
        $org->adresse        = $validated['adresse'] ?? null;
        $org->date_naissance = $validated['date_naissance'];
        $org->cni            = $validated['cni'];
        $org->telephone      = $validated['telephone'];
        $org->save();

        return redirect('/')
            ->with('success', 'Organisateur créé avec succès.');
    }

    public function show(Organisateur $organisateur)
{
    $organisateur->load('tontines');
    return view('admin.pages.organisateur.show', compact('organisateur'));
}

/**
     * Afficher le formulaire d'édition d'un organisateur.
     */
    public function edit(Organisateur $organisateur)
    {
        return view('admin.pages.organisateur.edit', compact('organisateur'));
    }

    /**
     * Mettre à jour un organisateur dans la base.
     */
    public function update(Request $request, Organisateur $organisateur)
    {
        $validated = $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'required|string|max:255',
            'telephone'  => 'required|string|max:20',
            'email'      => 'nullable|email',
            'adresse'    => 'nullable|string|max:255',
        ]);

        $organisateur->update($validated);

        return redirect()
            ->route('organisateurs.index')
            ->with('success', 'Organisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un organisateur.
     */
    public function destroy(Organisateur $organisateur)
    {
        $organisateur->delete();

        return redirect()
            ->route('organisateurs.index')
            ->with('success', 'Organisateur supprimé avec succès.');
    }

}