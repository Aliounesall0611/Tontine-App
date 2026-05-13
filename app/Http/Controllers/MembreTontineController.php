<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MembreTontineController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        $membre = $user->membre;

        if (! $membre || ! $membre->tontine) {
            abort(404, 'Aucune tontine associée.');
        }

        $tontine = $membre->tontine;

        $tontine->load([
            'organisateur',
            'membres',
            'tours.beneficiaire',
            'cotisations.membre',
        ]);

        // même logique que dans ton TontineController
        $membres = $tontine->membres;

        $beneficiaireIds = $tontine->tours
            ->whereNotNull('beneficiaire_id')
            ->pluck('beneficiaire_id')
            ->unique();

        $prochainBeneficiaire = $membres
            ->whereNotIn('id', $beneficiaireIds)
            ->first();

        if (! $prochainBeneficiaire && $membres->isNotEmpty()) {
            $prochainBeneficiaire = $membres->first();
        }

        return view('membre.tontine-show', [
            'tontine'             => $tontine,
            'prochainBeneficiaire'=> $prochainBeneficiaire,
            'membre'              => $membre,
        ]);
    }
}
