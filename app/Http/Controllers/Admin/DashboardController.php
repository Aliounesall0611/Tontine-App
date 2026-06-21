<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use App\Models\User;
use App\Models\Tontine;
use App\Models\Organisateur;
use App\Models\Membre;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
         // Calculer le total des cotisations
        $totalCotisations = Cotisation::where('statut', 'paye')->sum('montant');

        $stats = [
           'total_cotisations' => $totalCotisations,
            'total_organisateurs' => Organisateur::count(),
            'total_membres' => Membre::count(),
            'total_tontines' => Tontine::count(),
            'recent_tontines' => Tontine::latest()->take(5)->get(),
            'recent_organisateurs' => Organisateur::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function membres()
    {
        $membres = Membre::with('organisateur')->latest()->paginate(10);
        return view('admin.membres.index', compact('membres'));
    }

    public function tontines()
    {
        $tontines = Tontine::with('organisateur.user')->latest()->paginate(10);
        return view('admin.tontines.index', compact('tontines'));
    }

    public function showTontine(Tontine $tontine)
    {
        $tontine->load(['organisateur.user', 'membres', 'tours.cotisations']);
        return view('admin.tontines.show', compact('tontine'));
    }
}