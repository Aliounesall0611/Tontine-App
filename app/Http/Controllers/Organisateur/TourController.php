<?php
// app/Http/Controllers/Organisateur/TourController.php

namespace App\Http\Controllers\Organisateur;

use App\Http\Controllers\Controller;
use App\Models\Tontine;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Membre;

class TourController extends Controller
{
    /**
     * Affiche la liste des tours pour une tontine spécifique
     */
    public function index(Tontine $tontine)
    {
        // Vérifier que la tontine appartient à l'organisateur connecté
        $this->authorizeTontine($tontine);

        // Charger les tours avec leurs cotisations et membres
        $tours = $tontine->tours()
            ->with(['cotisations.membre'])
            ->latest()
            ->paginate(10);

        // Statistiques des tours
        $stats = [
            'total_tours' => $tontine->tours()->count(),
            'tours_ouverts' => $tontine->tours()->where('statut', 'ouvert')->count(),
            'tours_clos' => $tontine->tours()->where('statut', 'clos')->count(),
            'total_cotisations' => $tontine->cotisations()->count(),
            'total_paye' => $tontine->cotisations()->where('statut', 'paye')->sum('montant'),
        ];

        return view('organisateur.tours.index', compact('tontine', 'tours', 'stats'));
    }

    /**
     * Affiche le formulaire de création d'un tour
     */
    public function create(Tontine $tontine)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Générer le prochain numéro de tour automatiquement
        $maxNumero = $tontine->tours()->max('numero_tour');
        $prochainNumero = $maxNumero ? $maxNumero + 1 : 1;

        // Montant par défaut = montant de la tontine
        $montantParDefaut = $tontine->montant_base;

        return view('organisateur.tours.create', compact('tontine', 'prochainNumero', 'montantParDefaut'));
    }

    /**
     * Enregistre un nouveau tour
     */
public function store(Request $request, Tontine $tontine)
{
    $this->authorizeTontine($tontine);

    $validated = $request->validate([
        'numero' => 'required|integer|min:1',
        'date' => 'required|date',
        'montant' => 'required|numeric|min:0',
        'statut' => 'required|in:ouvert,clos',
        'description' => 'nullable|string|max:255',
        'beneficiaire_id' => 'required|exists:membres,id',
        'termine' => 'boolean',
    ]);

    // Vérifier que le bénéficiaire appartient à la tontine
    // ✅ CORRIGÉ : spécifier la table membres pour la colonne id
    if (!$tontine->membres()->where('membres.id', $validated['beneficiaire_id'])->exists()) {
        return back()->withErrors(['beneficiaire_id' => 'Ce membre n\'appartient pas à cette tontine.'])
                     ->withInput();
    }

    // Vérifier que le numéro de tour n'existe pas déjà
    $existingTour = $tontine->tours()->where('numero_tour', $validated['numero'])->first();
    if ($existingTour) {
        return back()->withErrors(['numero' => 'Un tour avec ce numéro existe déjà pour cette tontine.'])
                     ->withInput();
    }

    \DB::statement('PRAGMA foreign_keys = OFF');

    try {
        // Créer le tour avec bénéficiaire
        $tour = $tontine->tours()->create([
            'numero_tour' => $validated['numero'],
            'date' => $validated['date'],
            'montant' => $validated['montant'],
            'statut' => $validated['statut'],
            'description' => $validated['description'] ?? null,
            'termine' => $validated['termine'] ?? 0,
            'beneficiaire_id' => $validated['beneficiaire_id'],
        ]);

        // Créer automatiquement les cotisations pour tous les membres
        $membres = $tontine->membres;
        foreach ($membres as $membre) {
            $tour->cotisations()->create([
                'membre_id' => $membre->id,
                'tontine_id' => $tontine->id,
                'montant' => $validated['montant'],
                'est_paye' => 0,
                'date_paiement' => null,
            ]);
        }

        \DB::statement('PRAGMA foreign_keys = ON');

        return redirect()->route('organisateur.tours.index', $tontine)
            ->with('success', "Tour n°{$tour->numero_tour} créé avec succès ! " . $membres->count() . " cotisations générées.");

    } catch (\Exception $e) {
        \DB::statement('PRAGMA foreign_keys = ON');
        return back()->with('error', 'Erreur lors de la création du tour: ' . $e->getMessage())
                     ->withInput();
    }
}

    /**
     * Affiche les détails d'un tour spécifique
     */
    public function show(Tontine $tontine, Tour $tour)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que le tour appartient bien à la tontine
        if ($tour->tontine_id !== $tontine->id) {
            abort(404, 'Ce tour n\'appartient pas à cette tontine.');
        }

        // Charger les cotisations avec les membres
        $tour->load(['cotisations.membre']);

        // Statistiques du tour
        $stats = [
            'total_cotisations' => $tour->cotisations()->count(),
            'cotisations_payees' => $tour->cotisations()->where('statut', 'paye')->count(),
            'cotisations_en_attente' => $tour->cotisations()->where('statut', 'en_attente')->count(),
            'total_montant' => $tour->cotisations()->sum('montant'),
            'total_paye' => $tour->cotisations()->where('statut', 'paye')->sum('montant'),
            'total_en_attente' => $tour->cotisations()->where('statut', 'en_attente')->sum('montant'),
            'taux_paiement' => $tour->cotisations()->count() > 0
                ? round(($tour->cotisations()->where('statut', 'paye')->count() / $tour->cotisations()->count()) * 100, 2)
                : 0,
        ];

        return view('organisateur.tours.show', compact('tontine', 'tour', 'stats'));
    }

    /**
     * Affiche le formulaire d'édition d'un tour
     */
    public function edit(Tontine $tontine, Tour $tour)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que le tour appartient bien à la tontine
        if ($tour->tontine_id !== $tontine->id) {
            abort(404, 'Ce tour n\'appartient pas à cette tontine.');
        }

        return view('organisateur.tours.edit', compact('tontine', 'tour'));
    }

    /**
     * Met à jour un tour
     */
    public function update(Request $request, Tontine $tontine, Tour $tour)
{
    $this->authorizeTontine($tontine);

    if ($tour->tontine_id !== $tontine->id) {
        abort(404, 'Ce tour n\'appartient pas à cette tontine.');
    }

    $validated = $request->validate([
        'numero' => 'required|integer|min:1',
        'date' => 'required|date',
        'montant' => 'required|numeric|min:0',
        'statut' => 'required|in:ouvert,clos',
        'description' => 'nullable|string|max:255',
        'beneficiaire_id' => 'required|exists:membres,id',
        'termine' => 'boolean',
    ]);

    // ✅ CORRIGÉ : spécifier la table membres pour la colonne id
    if (!$tontine->membres()->where('membres.id', $validated['beneficiaire_id'])->exists()) {
        return back()->withErrors(['beneficiaire_id' => 'Ce membre n\'appartient pas à cette tontine.'])
                     ->withInput();
    }

    // Vérifier que le numéro de tour n'existe pas déjà
    $existingTour = $tontine->tours()
        ->where('numero_tour', $validated['numero'])
        ->where('id', '!=', $tour->id)
        ->first();

    if ($existingTour) {
        return back()->withErrors(['numero' => 'Un tour avec ce numéro existe déjà pour cette tontine.'])
                     ->withInput();
    }

    \DB::statement('PRAGMA foreign_keys = OFF');

    try {
        $tour->update([
            'numero_tour' => $validated['numero'],
            'date' => $validated['date'],
            'montant' => $validated['montant'],
            'statut' => $validated['statut'],
            'description' => $validated['description'] ?? null,
            'termine' => $validated['termine'] ?? 0,
            'beneficiaire_id' => $validated['beneficiaire_id'],
        ]);

        \DB::statement('PRAGMA foreign_keys = ON');

        return redirect()->route('organisateur.tours.index', $tontine)
            ->with('success', "Tour n°{$tour->numero_tour} mis à jour avec succès !");

    } catch (\Exception $e) {
        \DB::statement('PRAGMA foreign_keys = ON');
        return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                     ->withInput();
    }
}

/**
 * Terminer un tour et passer au bénéficiaire suivant
 */
public function terminer(Request $request, Tontine $tontine, Tour $tour)
{
    $this->authorizeTontine($tontine);

    if ($tour->tontine_id !== $tontine->id) {
        abort(404, 'Ce tour n\'appartient pas à cette tontine.');
    }

    \DB::statement('PRAGMA foreign_keys = OFF');

    try {
        // 1. Marquer le tour actuel comme terminé
        $tour->update([
            'statut' => 'clos',
            'termine' => 1,
        ]);

        // 2. Trouver le prochain bénéficiaire
        $membres = $tontine->membres;
        $membresIds = $membres->pluck('id')->toArray();

        // Si le tour n'a pas de bénéficiaire, prendre le premier membre
        if (!$tour->beneficiaire_id) {
            $nextBeneficiaireId = $membresIds[0];
        } else {
            $currentBeneficiaireIndex = array_search($tour->beneficiaire_id, $membresIds);
            $nextIndex = ($currentBeneficiaireIndex + 1) % count($membresIds);
            $nextBeneficiaireId = $membresIds[$nextIndex];
        }

        // Récupérer le prochain bénéficiaire
        $prochainBeneficiaire = \App\Models\Membre::find($nextBeneficiaireId);

        // 3. Créer le prochain tour
        $prochainNumero = $tontine->tours()->max('numero_tour') + 1;

        $prochainTour = $tontine->tours()->create([
            'numero_tour' => $prochainNumero,
            'date' => now()->addDays(7),
            'montant' => $tour->montant,
            'statut' => 'ouvert',
            'description' => "Tour n°{$prochainNumero} - Bénéficiaire : " . ($prochainBeneficiaire ? $prochainBeneficiaire->prenom . ' ' . $prochainBeneficiaire->nom : 'Non défini'),
            'termine' => 0,
            'beneficiaire_id' => $nextBeneficiaireId,
        ]);

        // 4. Créer les cotisations pour le nouveau tour
        foreach ($membres as $membre) {
            $prochainTour->cotisations()->create([
                'membre_id' => $membre->id,
                'tontine_id' => $tontine->id,
                'montant' => $tour->montant,
                'est_paye' => 0,
                'date_paiement' => null,
            ]);
        }

        \DB::statement('PRAGMA foreign_keys = ON');

        return redirect()->route('organisateur.tours.index', $tontine)
            ->with('success', "Tour n°{$tour->numero_tour} terminé ! Tour n°{$prochainTour->numero_tour} créé avec bénéficiaire " . ($prochainBeneficiaire ? $prochainBeneficiaire->prenom . ' ' . $prochainBeneficiaire->nom : 'Non défini'));

    } catch (\Exception $e) {
        \DB::statement('PRAGMA foreign_keys = ON');
        return back()->with('error', 'Erreur lors de la terminaison du tour: ' . $e->getMessage());
    }
}
    /**
     * Supprime un tour
     */
    public function destroy(Tontine $tontine, Tour $tour)
    {
        // Vérifier que la tontine appartient à l'organisateur
        $this->authorizeTontine($tontine);

        // Vérifier que le tour appartient bien à la tontine
        if ($tour->tontine_id !== $tontine->id) {
            abort(404, 'Ce tour n\'appartient pas à cette tontine.');
        }

        $numero = $tour->numero_tour;

        // Désactiver les clés étrangères pour SQLite
        \DB::statement('PRAGMA foreign_keys = OFF');

        try {
            // Supprimer le tour (les cotisations seront supprimées en cascade)
            $tour->delete();

            // Réactiver les clés étrangères
            \DB::statement('PRAGMA foreign_keys = ON');

            return redirect()->route('organisateur.tours.index', $tontine)
                ->with('success', "Tour n°{$numero} supprimé avec succès !");

        } catch (\Exception $e) {
            // Réactiver les clés étrangères en cas d'erreur
            \DB::statement('PRAGMA foreign_keys = ON');

            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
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