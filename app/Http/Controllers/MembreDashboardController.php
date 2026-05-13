<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembreDashboardController extends Controller
{
    /**
     * Affiche le tableau de bord du membre connecté.
     */
    public function index()
    {
        $user = Auth::user();

        // Sécurité : s'assurer que c'est bien un "membre"
        if (! $user || $user->role !== 'membre') {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier qu'il est bien lié à un enregistrement Membre
        if (! $user->membre) {
            abort(403, 'Aucun profil membre associé à ce compte.');
        }

        $membre = $user->membre;

        // Charger les relations nécessaires
        $membre->load([
            'tontine',
            'cotisations.tontine',
            'cotisations.tour',
            'toursBeneficiaire.tontine',
        ]);

        $tontine = $membre->tontine;

        // Toutes les cotisations du membre (du plus récent au plus ancien)
        $cotisations = $membre->cotisations()
            ->orderByDesc('date_paiement')
            ->get();

        //Les Statistiques
        $totalCotisations   = $cotisations->sum('montant');
        $nbCotisations      = $cotisations->count();
        $moyenneCotisations = $nbCotisations > 0 ? round($totalCotisations / $nbCotisations, 2) : 0;

        // Eventuellement : prochain tour où il est bénéficiaire
        $prochainTour = $membre->toursBeneficiaire()
            ->whereNotNull('date_tour')
            ->whereDate('date_tour', '>=', now()->toDateString())
            ->orderBy('date_tour')
            ->first();

        return view('Membre.dashboard', compact(
             'membre',
        'tontine',
        'cotisations',
        'totalCotisations',
        'nbCotisations',
        'moyenneCotisations',
        'prochainTour',
        ));
    }
}
