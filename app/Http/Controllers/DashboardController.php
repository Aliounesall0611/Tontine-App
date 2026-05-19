<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Organisateur;
use App\Models\Cotisation;
use App\Models\Tour;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord ADMIN.
     *
     * Cette méthode calcule plusieurs statistiques globales
     * (totaux, activités récentes, éléments à venir)
     * et les envoie à la vue "admin.pages.dashboard".
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Statistiques globales (chiffres clés)
        |--------------------------------------------------------------------------
        |
        | On récupère ici des informations globales simples :
        | - nombre total de membres
        | - nombre total de tontines
        | - nombre total d'organisateurs
        | - somme de tous les montants de cotisations
        |
        */

        // Nombre total de membres enregistrés dans le système
        $totalMembres         = Membre::count();

        // Nombre total de tontines
        $totalTontines        = Tontine::count();

        // Nombre total d'organisateurs
        $totalOrganisateurs   = Organisateur::count();

        // Somme de tous les montants de cotisation (donc total encaissé)
        $totalCotisations     = Cotisation::sum('montant');

        /*
        |--------------------------------------------------------------------------
        | Activité récente : cotisations aujourd'hui / cette semaine
        |--------------------------------------------------------------------------
        |
        | On veut mesurer l'activité des cotisations sur :
        | - la journée en cours
        | - la semaine en cours
        |
        | On utilise ici created_at (ou date_paiement selon le besoin réel)
        | et les helpers de date Laravel/Carbon (today(), now(), startOfWeek(), etc.). [web:199][web:201]
        |
        */

        // Nombre de cotisations enregistrées aujourd'hui
        $cotisationsAujourdHui = Cotisation::whereDate('created_at', today())->count();

        // Nombre de cotisations enregistrées cette semaine (lundi -> dimanche)
        $cotisationsSemaine = Cotisation::whereBetween('created_at', [
            now()->startOfWeek(),   // début de semaine (par défaut lundi)
            now()->endOfWeek(),     // fin de semaine (dimanche)
        ])->count();

        /*
        |--------------------------------------------------------------------------
        | Dernières cotisations
        |--------------------------------------------------------------------------
        |
        | On récupère les 10 dernières cotisations, avec les infos du membre
        | et de la tontine, pour afficher un historique récent.
        |
        */

        $derniereCotisations = Cotisation::with(['membre', 'tontine'])
            // On trie par date de paiement décroissante (les plus récentes d'abord)
            ->orderByDesc('date_paiement')
            ->limit(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Prochains tours
        |--------------------------------------------------------------------------
        |
        | On veut voir les prochains tours planifiés :
        | - ceux qui ont une date_tour renseignée
        | - avec une date à partir d'aujourd'hui
        | - triés par date croissante
        | - limités aux 10 prochains
        |
        | On charge aussi les relations "tontine" et "beneficiaire" pour
        | afficher dans la vue le nom de la tontine et du bénéficiaire.
        |
        */

        $toursAVenir = Tour::with(['tontine', 'beneficiaire'])
            ->whereNotNull('date_tour')
            ->whereDate('date_tour', '>=', Carbon::today())
            ->orderBy('date_tour')
            ->limit(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Tontines récentes
        |--------------------------------------------------------------------------
        |
        | On affiche les 10 tontines les plus récemment créées, pour donner
        | une idée des nouvelles tontines ajoutées dans le système.
        |
        */

        $tontinesRecentes = Tontine::orderByDesc('created_at')
            ->limit(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Envoi des données à la vue
        |--------------------------------------------------------------------------
        |
        | On passe toutes ces variables à la vue "admin.pages.dashboard"
        | via la fonction compact(). La vue se chargera d'afficher les cartes,
        | graphiques ou tableaux à partir de ces données.
        |
        */

        return view('admin.pages.dashboard', compact(
            'totalMembres',
            'totalTontines',
            'totalOrganisateurs',
            'totalCotisations',
            'cotisationsAujourdHui',
            'cotisationsSemaine',
            'derniereCotisations',
            'toursAVenir',
            'tontinesRecentes'
        ));
    }
}