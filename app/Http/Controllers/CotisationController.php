<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Tour;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    /**
     * Liste de toutes les cotisations.
     */
    public function index()
    {
        $cotisations = Cotisation::with('membre','tontine','tour')
                        ->orderByDesc('date_paiement')
                        ->paginate(10);

         return view('cotisations.index',compact('cotisations'));
    }

    /**
     *  Formulaire pour enregistrer une nouvelle cotisation.
     */
    public function create()
    {
        $membre = Membre::orderBy('nom')->get();
        $tontines = Tontine::orderBy('nom')->get();
        $tours = Tour::orderBy('numero_tour')->get();

        return view('cotisations.create', compact('membres','tontines','tours'));
    }

    /**
     * Enregistrer une cotisation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'membre_id'   => 'required|exists:membres,id',
            'tontine_id'  => 'required|exists:tontines,id',
            'tour_id'     => 'nullable|exists:tours,id',
            'montant'     => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        //Controler que le membre appartient bien a la tontine
        $membre = Membre::findOrFail($validated['membre_id']);

        if (! $membre->tontines()->where('tontine_id', $validated['tontine_id'])->exists()) {
            return back()
                ->withErrors(['tontine_id' => "Ce membre n'appartient pas à cette tontine."])
                ->withInput();
        }

        Cotisation::create($validated);

        return redirect()
                    ->route('cotisation.index')
                    ->with('success','Cotisation enregistrée avec succès.');
    }

    /**
     * Afficher le detail d'une cotisation.
     */
    public function show(Cotisation $cotisation)
    {
        $cotisation->load('membre','tontine','tour');

        return view('cotisations.show',compact('cotisation'));
    }

    /**
     * Formulaire d'edition d'une cotisation.
     */
    public function edit(Cotisation $cotisation)
    {
        $membres  = Membre::orderBy('nom')->get();
        $tontines = Tontine::orderBy('nom')->get();
        $tours    = Tour::orderBy('numero_tour')->get();

        return view('cotisations.edit', compact('cotisation', 'membres', 'tontines', 'tours'));
    }

    /**
     * Mettre a jour une cotisation.
     */
    public function update(Request $request, Cotisation $cotisation)
    {
        $validated = $request->validate([
            'membre_id'   => 'required|exists:membres,id',
            'tontine_id'  => 'required|exists:tontines,id',
            'tour_id'     => 'nullable|exists:tours,id',
            'montant'     => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
        ]);

        //Verifier encore que le membre appartient a la tontine
        $membre = Membre::findOrFail($validated['membre_id']);

        if (! $membre->tontines()->where('tontine_id', $validated['tontine_id'])->exists()) {
            return back()
                ->withErrors(['tontine_id' => "Ce membre n'appartient pas à cette tontine."])
                ->withInput();
        }

        $cotisation->update($validated);

        return redirect()
            ->route('cotisations.index')
            ->with('success', 'Cotisation mise à jour avec succès.');
    }

    /**
     * Supprimer une cotisation.
     */
    public function destroy(Cotisation $cotisation)
    {
        $cotisation->delete();

        return redirect()
            ->route('cotisations.index')
            ->with('success', 'Cotisation supprimée avec succès.');
    }
}
