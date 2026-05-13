<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Tontine;
use App\Models\Membre;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Afficher la liste des tours.
     */
    public function index()
    {
        $tours = Tour::with('tontine', 'beneficiaire')
            ->orderBy('tontine_id')
            ->orderBy('numero_tour')
            ->paginate(15);

        return view('admin.pages.tours.index', compact('tours'));
    }

    /**
     * Afficher le formulaire de création d'un tour.
     */
    public function create()
    {
        $tontines = Tontine::orderBy('nom')->get();
        $membres  = Membre::orderBy('nom')->get();

        return view('admin.pages.tours.create', compact('tontines', 'membres'));
    }

    /**
     * Enregistrer un nouveau tour.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tontine_id'      => 'required|exists:tontines,id',
            'numero_tour'     => 'required|integer|min:1',
            'date_tour'       => 'nullable|date',
            'beneficiaire_id' => 'nullable|exists:membres,id',
        ]);

        // Optionnel mais logique : vérifier que le bénéficiaire appartient à la tontine
        if (! empty($validated['beneficiaire_id'])) {
            $tontine = Tontine::findOrFail($validated['tontine_id']);

            $isMemberOfTontine = $tontine->membres()
                ->where('membres.id', $validated['beneficiaire_id'])
                ->exists();

            if (! $isMemberOfTontine) {
                return back()
                    ->withErrors(['beneficiaire_id' => "Ce membre n'appartient pas à cette tontine."])
                    ->withInput();
            }
        }

        Tour::create($validated);

        return redirect()
            ->route('tours.index')
            ->with('success', 'Tour créé avec succès.');
    }

    /**
     * Afficher le détail d'un tour (optionnel pour le TP).
     */
    public function show(Tour $tour)
    {
        $tour->load('tontine', 'beneficiaire');

        return view('admin.pages.tours.show', compact('tour'));
    }

    /**
     * Afficher le formulaire d'édition d'un tour.
     */
    public function edit(Tour $tour)
    {
        $tontines = Tontine::orderBy('nom')->get();
        $membres  = Membre::orderBy('nom')->get();

        return view('admin.pages.tours.edit', compact('tour', 'tontines', 'membres'));
    }

    /**
     * Mettre à jour un tour.
     */
    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'tontine_id'      => 'required|exists:tontines,id',
            'numero_tour'     => 'required|integer|min:1',
            'date_tour'       => 'nullable|date',
            'beneficiaire_id' => 'nullable|exists:membres,id',
        ]);

        if (! empty($validated['beneficiaire_id'])) {
            $tontine = Tontine::findOrFail($validated['tontine_id']);

            $isMemberOfTontine = $tontine->membres()
                ->where('membres.id', $validated['beneficiaire_id'])
                ->exists();

            if (! $isMemberOfTontine) {
                return back()
                    ->withErrors(['beneficiaire_id' => "Ce membre n'appartient pas à cette tontine."])
                    ->withInput();
            }
        }

        $tour->update($validated);

        return redirect()
            ->route('tours.index')
            ->with('success', 'Tour mis à jour avec succès.');
    }

    /**
     * Supprimer un tour.
     */
    public function destroy(Tour $tour)
    {
        $tour->delete();

        return redirect()
            ->route('tours.index')
            ->with('success', 'Tour supprimé avec succès.');
    }
}