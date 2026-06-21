<?php
// app/Http/Controllers/Organisateur/CotisationController.php

namespace App\Http\Controllers\Organisateur;

use App\Http\Controllers\Controller;
use App\Models\Tontine;
use App\Models\Tour;
use App\Models\Cotisation;
use App\Models\Membre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CotisationController extends Controller
{
public function index(Tontine $tontine)
{
    // Vérifier que la tontine appartient à l'organisateur connecté
    $this->authorizeTontine($tontine);

    // Charger les cotisations avec leurs relations
    $tontine->load(['tours.cotisations.membre', 'membres']);

    // Récupérer tous les tours avec leurs cotisations
    $tours = $tontine->tours()->with(['cotisations.membre'])->get();

    // Statistiques des cotisations (utiliser est_paye au lieu de statut)
    $stats = [
        'total_cotisations' => $tontine->cotisations()->sum('montant'),
        'total_paye' => $tontine->cotisations()->where('est_paye', 1)->sum('montant'),
        'total_en_attente' => $tontine->cotisations()->where('est_paye', 0)->sum('montant'),
        'total_membres' => $tontine->membres()->count(),
        'taux_paiement' => $tontine->cotisations()->count() > 0
            ? round(($tontine->cotisations()->where('est_paye', 1)->count() / $tontine->cotisations()->count()) * 100, 2)
            : 0,
    ];

    return view('organisateur.cotisations.index', compact('tontine', 'tours', 'stats'));
}

    /**
     * Affiche le formulaire de création d'une cotisation
     */
    public function create(Tontine $tontine)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Récupérer les membres de la tontine
        $membres = $tontine->membres;

        // Récupérer les tours disponibles
        $tours = $tontine->tours;

        return view('organisateur.cotisations.create', compact('tontine', 'membres', 'tours'));
    }

    /**
     * Enregistre une nouvelle cotisation
     */
    public function store(Request $request, Tontine $tontine)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        $validated = $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tour_id' => 'required|exists:tours,id',
            'montant' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,paye',
            'date_paiement' => 'nullable|date',
        ]);

        // Vérifier que le membre appartient bien à la tontine
        if (!$tontine->membres()->where('membres.id', $validated['membre_id'])->exists()) {
            return back()->withErrors(['membre_id' => 'Ce membre n\'appartient pas à cette tontine.']);
        }

        // Vérifier que le tour appartient bien à la tontine
        if ($tontine->tours()->where('id', $validated['tour_id'])->doesntExist()) {
            return back()->withErrors(['tour_id' => 'Ce tour n\'appartient pas à cette tontine.']);
        }

        // Vérifier si une cotisation existe déjà pour ce membre et ce tour
        $existingCotisation = Cotisation::where('membre_id', $validated['membre_id'])
            ->where('tour_id', $validated['tour_id'])
            ->first();

        if ($existingCotisation) {
            return back()->withErrors(['membre_id' => 'Une cotisation existe déjà pour ce membre et ce tour.']);
        }

        // Créer la cotisation
        $cotisation = Cotisation::create([
            'membre_id' => $validated['membre_id'],
            'tour_id' => $validated['tour_id'],
            'montant' => $validated['montant'],
            'statut' => $validated['statut'],
            'date_paiement' => $validated['statut'] === 'paye'
                ? ($validated['date_paiement'] ?? now())
                : null,
        ]);

        return redirect()->route('organisateur.cotisations.index', $tontine)
            ->with('success', 'Cotisation créée avec succès !');
    }

    /**
     * Affiche les détails d'une cotisation spécifique
     */
    public function show(Tontine $tontine, Cotisation $cotisation)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que la cotisation appartient bien à la tontine
        if ($cotisation->tour->tontine_id !== $tontine->id) {
            abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
        }

        $cotisation->load(['membre', 'tour']);

        return view('organisateur.cotisations.show', compact('tontine', 'cotisation'));
    }

    /**
     * Affiche le formulaire d'édition d'une cotisation
     */
    public function edit(Tontine $tontine, Cotisation $cotisation)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que la cotisation appartient bien à la tontine
        if ($cotisation->tour->tontine_id !== $tontine->id) {
            abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
        }

        $cotisation->load(['membre', 'tour']);
        $membres = $tontine->membres;
        $tours = $tontine->tours;

        return view('organisateur.cotisations.edit', compact('tontine', 'cotisation', 'membres', 'tours'));
    }

    /**
     * Met à jour une cotisation
     */
    public function update(Request $request, Tontine $tontine, Cotisation $cotisation)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que la cotisation appartient bien à la tontine
        if ($cotisation->tour->tontine_id !== $tontine->id) {
            abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
        }

        $validated = $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tour_id' => 'required|exists:tours,id',
            'montant' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,paye',
            'date_paiement' => 'nullable|date',
        ]);

        // Vérifier que le membre appartient bien à la tontine
        if (!$tontine->membres()->where('membres.id', $validated['membre_id'])->exists()) {
            return back()->withErrors(['membre_id' => 'Ce membre n\'appartient pas à cette tontine.']);
        }

        // Vérifier que le tour appartient bien à la tontine
        if ($tontine->tours()->where('id', $validated['tour_id'])->doesntExist()) {
            return back()->withErrors(['tour_id' => 'Ce tour n\'appartient pas à cette tontine.']);
        }

        // Vérifier si une autre cotisation existe déjà pour ce membre et ce tour
        $existingCotisation = Cotisation::where('membre_id', $validated['membre_id'])
            ->where('tour_id', $validated['tour_id'])
            ->where('id', '!=', $cotisation->id)
            ->first();

        if ($existingCotisation) {
            return back()->withErrors(['membre_id' => 'Une autre cotisation existe déjà pour ce membre et ce tour.']);
        }

        // Mettre à jour la cotisation
        $cotisation->update([
            'membre_id' => $validated['membre_id'],
            'tour_id' => $validated['tour_id'],
            'montant' => $validated['montant'],
            'statut' => $validated['statut'],
            'date_paiement' => $validated['statut'] === 'paye'
                ? ($validated['date_paiement'] ?? now())
                : null,
        ]);

        return redirect()->route('organisateur.cotisations.index', $tontine)
            ->with('success', 'Cotisation mise à jour avec succès !');
    }

    /**
     * Supprime une cotisation
     */
    public function destroy(Tontine $tontine, Cotisation $cotisation)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que la cotisation appartient bien à la tontine
        if ($cotisation->tour->tontine_id !== $tontine->id) {
            abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
        }

        $cotisation->delete();

        return redirect()->route('organisateur.cotisations.index', $tontine)
            ->with('success', 'Cotisation supprimée avec succès !');
    }


/**
 * Valider toutes les cotisations en attente d'un tour
 */
public function payerTour(Tontine $tontine, Tour $tour)
{
    $this->authorizeTontine($tontine);

    if ($tour->tontine_id !== $tontine->id) {
        abort(404, 'Ce tour n\'appartient pas à cette tontine.');
    }

    $tour->cotisations()
         ->where('est_paye', 0)
         ->update([
             'est_paye' => 1,
             'date_paiement' => now(),
         ]);

    return redirect()->back()
        ->with('success', 'Toutes les cotisations ont été validées !');
}

    /**
     * Affiche le formulaire de paiement groupé pour un tour
     */
    public function showPaiementForm(Tontine $tontine, Tour $tour)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que le tour appartient bien à la tontine
        if ($tour->tontine_id !== $tontine->id) {
            abort(404, 'Ce tour n\'appartient pas à cette tontine.');
        }

        // Récupérer les membres de la tontine avec leurs cotisations pour ce tour
        $membres = $tontine->membres()->with(['cotisations' => function($query) use ($tour) {
            $query->where('tour_id', $tour->id);
        }])->get();

        return view('organisateur.cotisations.paiement_group', compact('tontine', 'tour', 'membres'));
    }

    /**
     * Marquer une cotisation comme payée
     */
    public function marquerPayee(Tontine $tontine, Cotisation $cotisation)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que la cotisation appartient bien à la tontine
        if ($cotisation->tour->tontine_id !== $tontine->id) {
            abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
        }

        $cotisation->update([
            'statut' => 'paye',
            'date_paiement' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Cotisation marquée comme payée !');
    }

    /**
     * Marquer une cotisation comme en attente
     */
    public function marquerEnAttente(Tontine $tontine, Cotisation $cotisation)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que la cotisation appartient bien à la tontine
        if ($cotisation->tour->tontine_id !== $tontine->id) {
            abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
        }

        $cotisation->update([
            'statut' => 'en_attente',
            'date_paiement' => null,
        ]);

        return redirect()->back()
            ->with('success', 'Cotisation marquée comme en attente !');
    }

/**
 * Valider une cotisation (marquer comme payée)
 */
public function valider(Tontine $tontine, Cotisation $cotisation)
{
    $this->authorizeTontine($tontine);

    if ($cotisation->tour->tontine_id !== $tontine->id) {
        abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
    }

    $cotisation->update([
        'est_paye' => 1,
        'date_paiement' => now(),
    ]);

    return redirect()->back()
        ->with('success', 'Cotisation validée avec succès !');
}




/**
 * Annuler une cotisation (remettre en attente)
 */
public function annuler(Tontine $tontine, Cotisation $cotisation)
{
    $this->authorizeTontine($tontine);

    if ($cotisation->tour->tontine_id !== $tontine->id) {
        abort(404, 'Cette cotisation n\'appartient pas à cette tontine.');
    }

    $cotisation->update([
        'est_paye' => 0,
        'date_paiement' => null,
    ]);

    return redirect()->back()
        ->with('success', 'Cotisation annulée avec succès !');
}

    /**
     * Vérifier que la tontine appartient à l'organisateur connecté
     */
    private function authorizeTontine(Tontine $tontine)
    {
        $organisateur = Auth::user()->organisateur;

        if (!$organisateur || $tontine->organisateur_id !== $organisateur->id) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer cette tontine.');
        }
    }
}