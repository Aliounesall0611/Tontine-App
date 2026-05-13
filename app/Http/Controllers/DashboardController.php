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
    public function index()
    {
        // Statistiques globales
        $totalMembres        = Membre::count();
        $totalTontines       = Tontine::count();
        $totalOrganisateurs  = Organisateur::count();
        $totalCotisations    = Cotisation::sum('montant');

        // Cotisations aujourd'hui (en se basant sur date_paiement)
        $cotisationsAujourdHui = Cotisation::whereDate('created_at', today())->count();

        // Cotisations cette semaine (lundi → dimanche, sur date_paiement)
        $cotisationsSemaine = Cotisation::whereBetween('created_at', [
            now()->startOfWeek(),   // par défaut lundi
            now()->endOfWeek(),     // dimanche
        ])->count();

        // Dernières cotisations (avec relations membre et tontine)
        $derniereCotisations = Cotisation::with(['membre', 'tontine'])
            ->orderByDesc('date_paiement')
            ->limit(10)
            ->get();

        // Prochains tours (date_tour dans le futur ou à partir d'aujourd'hui)
        $toursAVenir = Tour::with(['tontine', 'beneficiaire'])
            ->whereNotNull('date_tour')
            ->whereDate('date_tour', '>=', Carbon::today())
            ->orderBy('date_tour')
            ->limit(10)
            ->get();

        // Tontines récentes (par date de création ou date_debut)
        $tontinesRecentes = Tontine::orderByDesc('created_at')
            ->limit(10)
            ->get();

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