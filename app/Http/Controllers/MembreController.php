<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    /**
     * Afficher la liste des membres .
     */
    public function index()
    {
        $membres = Membre::orderBy('nom')->paginate(10);

        return view('membres.index',compact('membres'));
    }

    /**
     * Afficher le formulaire de création d'un membre.
     */
    public function create()
    {
        return view('membres.create');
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
        ]);

        Membre::create($validated);

        return redirect()
            ->route('membres.index')
            ->with('success', 'Membre créé avec succès.');
    }

    /**
     * Afficher le détail d'un membre
     */
    public function show(Membre $membre)
    {
        // On pourra charger les cotisations après : $membre->load('cotisations');
        return view('membres.show', compact('membre'));
    }

    /**
     * Afficher le formulaire d'édition d'un membre.
     */
    public function edit(Membre $membre)
    {
        return view('membres.edit', compact('membre'));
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
