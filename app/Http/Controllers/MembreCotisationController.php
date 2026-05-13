<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MembreCotisationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        $membre = $user->membre;

        if (! $membre) {
            abort(404, 'Aucun profil membre associé.');
        }

        $membre->load([
            'tontine',
            'cotisations.tontine',
            'cotisations.tour',
        ]);

        $tontine = $membre->tontine;

        $cotisations = $membre->cotisations()
            ->orderByDesc('date_paiement')
            ->get();

        return view('Membre.cotisation-index', compact(
            'membre',
            'tontine',
            'cotisations',
        ));
    }
}
