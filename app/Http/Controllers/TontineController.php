<?php

namespace App\Http\Controllers;

use App\Models\Organisateur;
use App\Models\Tontine;
use Illuminate\Http\Request;

class TontineController extends Controller
{
    /**
     * Afficher la liste des tontines.
     */
    public function index()
    {
        //On charge l'organisateur pour l'afficher dans la liste
        $tontines = Tontine::with('organisateur')
                    ->orderBy('date_debut','desc')
                    ->paginate(10);
        return view('tontines.index', compact('tontines'));
    }

    /**
     * Afficher le formulaire de creation.
     */
    public function create()
    {
        //Pour un select d'organiteurs dans le formulaire
        $organisateurs = Organisateur::orderBy('nom')->get();

        return view('tontines.create', compact('organisateurs'));
    }

    /**
     * Enregistrer une nouvelle tontine.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'             => 'required|string|max:255',
            'date_debut'      => 'required|date',
            'montant_base'    => 'required|numeric|min:0',
            'nbre_personne'   => 'required|integer|min:1',
            'taux'            => 'required|numeric|min:0',
            'organisateur_id' => 'required|exists:organisateurs,id',
        ]);

        // Calcul de montants dérivés
        $validated['montant_total'] = $validated['montant_base'] * $validated['nbre_personne'];
        $validated['montant_taux']  = $validated['montant_total'] * ($validated['taux'] / 100);

        // Création de la tontine
        Tontine::create($validated);

        return redirect()
            ->route('tontines.index')
            ->with('success', 'Tontine créée avec succès.');
    }

    /**
     * Afficher le detail d'une tontine.
     */
    public function show(Tontine $tontine)
    {
        // on pourra charger membres, tours, cotisations
        $tontine->load('organisateur', 'membres', 'tours', 'cotisations');
        return view('tontines.show', compact('tontine'));
    }

    /**
     * Afficher le formulaire d'edition d'une tontine.
     */
    public function edit(Tontine $tontine)
    {
        $organisateurs = Organisateur::orderBy('nom')->get();

        return view('tontines.edit', compact('tontine','organisateurs'));
    }

    /**
     * Mettre a jour une tontine.
     */
    public function update(Request $request, Tontine $tontine)
    {
        $validated = $request->validate([
            'nom'             => 'required|string|max:255',
            'date_debut'      => 'required|date',
            'montant_base'    => 'required|numeric|min:0',
            'nbre_personne'   => 'required|integer|min:1',
            'taux'            => 'required|numeric|min:0',
            'organisateur_id' => 'required|exists:organisateurs,id',
        ]);

        $validated['montant_total'] = $validated['montant_base'] * $validated['nbre_personne'];
        $validated['montant_taux']  = $validated['montant_total'] * ($validated['taux'] / 100);

        $tontine->update($validated);

        return redirect()
            ->route('tontines.index')
            ->with('success', 'Tontine mise à jour avec succès.');
    }

    /**
     * Supprimer une tontine.
     */
    public function destroy(Tontine $tontine)
    {
        $tontine->delete();

        return redirect()->route('tontines.index')->with('success', 'Tontine supprimée.');
    }
}
