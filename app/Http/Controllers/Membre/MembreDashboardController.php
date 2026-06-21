<?php

namespace App\Http\Controllers\Membre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembreDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $membre = $user->membre;

        if (!$membre) {
            return view('membre.dashboard', [
                'message' => 'Aucun profil membre trouvé. Contactez votre organisateur.',
                'tontines' => collect(),
                'cotisations' => collect(),
                'prochainBeneficiaire' => null,
            ]);
        }

        $tontines = $membre->tontines;

        // Récupérer les cotisations avec est_paye
        $cotisations = $membre->cotisations()->latest()->take(10)->get();

        // Trouver le prochain bénéficiaire (premier tour à venir avec bénéficiaire)
        $prochainBeneficiaire = null;
        foreach ($tontines as $tontine) {
            $prochainTour = $tontine->tours()
                ->where('date', '>=', now())
                ->whereNotNull('beneficiaire_id')
                ->orderBy('date', 'asc')
                ->first();

            if ($prochainTour && $prochainTour->beneficiaire) {
                $prochainBeneficiaire = $prochainTour->beneficiaire;
                break;
            }
        }

        return view('membre.dashboard', compact('membre', 'tontines', 'cotisations', 'prochainBeneficiaire'));
    }
}
