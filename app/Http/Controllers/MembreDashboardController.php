<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembreDashboardController extends Controller
{
    /**
     * Affiche le tableau de bord du membre connecté.
     *
     * Cette méthode est utilisée uniquement dans l'espace MEMBRE.
     * Elle :
     * 1. Vérifie que l'utilisateur connecté est bien un "membre".
     * 2. Récupère son profil Membre lié.
     * 3. Charge les relations utiles (tontine, cotisations, tours bénéficiaire).
     * 4. Calcule quelques statistiques simples.
     * 5. Cherche le prochain tour où il est bénéficiaire.
     * 6. Envoie le tout à la vue "Membre.dashboard".
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Récupérer l'utilisateur connecté
        |--------------------------------------------------------------------------
        */
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | 2. Vérifier que c'est bien un membre
        |--------------------------------------------------------------------------
        |
        | On s'assure que :
        | - il y a un utilisateur connecté
        | - son rôle est "membre"
        |
        | Sinon, on renvoie une erreur 403 (Accès non autorisé).
        | abort(403, 'message') renvoie la page d'erreur 403 avec le message. [web:229][web:231]
        */
        if (! $user || $user->role !== 'membre') {
            abort(403, 'Accès non autorisé.');
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Vérifier qu'il a bien un profil Membre associé
        |--------------------------------------------------------------------------
        |
        | On suppose qu'il existe une relation "membre" sur le modèle User :
        |   User -> belongsTo(Membre::class, 'membre_id');
        |
        | Si ce lien n'existe pas, on considère que la configuration est incohérente
        | et on renvoie aussi une erreur 403.
        */
        if (! $user->membre) {
            abort(403, 'Aucun profil membre associé à ce compte.');
        }

        // Raccourci : profil Membre de l'utilisateur
        $membre = $user->membre;

        /*
        |--------------------------------------------------------------------------
        | 4. Charger les relations nécessaires pour le dashboard
        |--------------------------------------------------------------------------
        |
        | On veut avoir toutes les infos d'un coup, sans requêtes supplémentaires
        | dans la vue :
        | - la tontine du membre
        | - ses cotisations (avec la tontine et le tour de chaque cotisation)
        | - les tours où il est bénéficiaire (avec la tontine du tour)
        |
        | La relation "toursBeneficiaire" est probablement définie dans Membre :
        |   public function toursBeneficiaire() {
        |       return $this->hasMany(Tour::class, 'beneficiaire_id');
        |   }
        |
        */
        $membre->load([
            'tontine',
            'cotisations.tontine',
            'cotisations.tour',
            'toursBeneficiaire.tontine',
        ]);

        // Tontine du membre (plus pratique à utiliser dans la vue)
        $tontine = $membre->tontine;

        /*
        |--------------------------------------------------------------------------
        | 5. Récupérer toutes les cotisations du membre
        |--------------------------------------------------------------------------
        |
        | On part de la relation "cotisations()" sur le modèle Membre.
        | On trie par date_paiement décroissante (les plus récentes en premier).
        */
        $cotisations = $membre->cotisations()
            ->orderByDesc('date_paiement')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 6. Statistiques sur les cotisations du membre
        |--------------------------------------------------------------------------
        |
        | - totalCotisations   : somme de tous les montants payés
        | - nbCotisations      : nombre total de paiements
        | - moyenneCotisations : moyenne d'un paiement
        */
        $totalCotisations   = $cotisations->sum('montant');
        $nbCotisations      = $cotisations->count();
        $moyenneCotisations = $nbCotisations > 0
            ? round($totalCotisations / $nbCotisations, 2)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 7. Prochain tour où le membre est bénéficiaire
        |--------------------------------------------------------------------------
        |
        | On utilise la relation "toursBeneficiaire()" pour chercher :
        | - les tours ayant une date_tour renseignée,
        | - dont la date est aujourd'hui ou plus tard,
        | - triés par date croissante,
        | - et on prend le premier (le plus proche dans le futur).
        */
        $prochainTour = $membre->toursBeneficiaire()
            ->whereNotNull('date_tour')
            ->whereDate('date_tour', '>=', now()->toDateString())
            ->orderBy('date_tour')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | 8. Envoyer toutes les données à la vue du dashboard membre
        |--------------------------------------------------------------------------
        |
        | La vue "Membre.dashboard" pourra afficher :
        | - les infos du membre
        | - la tontine
        | - la liste des cotisations
        | - les stats (total, nombre, moyenne)
        | - le prochain tour bénéficié.
        */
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
