<?php

namespace App\Http\Controllers\Organisateur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $organisateur = $user->organisateur;

        $stats = [
            'total_tontines' => $organisateur->tontines()->count(),
            'total_membres' => $organisateur->membres()->count(),
            'total_cotisations' => $organisateur->tontines()->with('cotisations')->get()
                ->sum(function($t) { return $t->cotisations->sum('montant'); }),
            'tontines_recentes' => $organisateur->tontines()->latest()->take(5)->get(),
            'membres_recents' => $organisateur->membres()->latest()->take(5)->get(),
        ];

        return view('organisateur.dashboard', compact('stats', 'organisateur'));
    }
}
