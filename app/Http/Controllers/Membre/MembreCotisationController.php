<?php

namespace App\Http\Controllers\Membre;

use App\Http\Controllers\Controller;
use App\Models\Cotisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembreCotisationController extends Controller
{
   public function index()
{
    $user = Auth::user();
    $membre = $user->membre;

    if (!$membre) {
        return redirect()->route('membre.dashboard')
            ->with('error', 'Aucun profil membre trouvé.');
    }

    $cotisations = $membre->cotisations()
        ->with(['tour.tontine'])
        ->latest()
        ->paginate(10);

    $stats = [
        'total_paye' => $membre->cotisations()->where('est_paye', 1)->sum('montant'),
        'total_en_attente' => $membre->cotisations()->where('est_paye', 0)->sum('montant'),
        'total_tours' => $membre->cotisations()->count(),
        'taux_succes' => $membre->cotisations()->count() > 0
            ? round(($membre->cotisations()->where('est_paye', 1)->count() / $membre->cotisations()->count()) * 100, 2)
            : 0,
    ];

    return view('membre.cotisations.index', compact('cotisations', 'stats', 'membre'));
}
    public function show(Cotisation $cotisation)
    {
        $user = Auth::user();
        $membre = $user->membre;

        if (!$membre || $cotisation->membre_id !== $membre->id) {
            abort(403, 'Vous n\'êtes pas autorisé à voir cette cotisation.');
        }

        $cotisation->load(['tour.tontine']);
        return view('membre.cotisations.show', compact('cotisation'));
    }
}
