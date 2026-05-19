<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MembreTontineController extends Controller
{
    /**
     * Afficher le détail de la tontine du membre connecté.
     *
     * Cette méthode reprend en grande partie la logique de TontineController@show,
     * mais adaptée à l'espace MEMBRE :
     * - On part de l'utilisateur connecté.
     * - On retrouve sa tontine via son profil Membre.
     * - On calcule le prochain bénéficiaire.
     * - On envoie tout ça à une vue spécifique pour le membre.
     */
    public function show()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Récupérer l'utilisateur connecté
        |--------------------------------------------------------------------------
        */
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | 2. Vérifier que c'est bien un "membre"
        |--------------------------------------------------------------------------
        |
        | On s'assure que :
        | - il y a un utilisateur connecté
        | - son rôle est "membre"
        |
        | Sinon, on renvoie une erreur 403 (accès interdit).
        */
        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Récupérer le profil Membre et sa tontine
        |--------------------------------------------------------------------------
        |
        | On utilise la relation "membre" sur User pour obtenir l'enregistrement
        | de la table "membres". Puis on vérifie qu'il a bien une tontine liée.
        */
        $membre = $user->membre;

        if (! $membre || ! $membre->tontine) {
            // 404 : le membre n'est associé à aucune tontine
            abort(404, 'Aucune tontine associée.');
        }

        // Tontine du membre
        $tontine = $membre->tontine;

        /*
        |--------------------------------------------------------------------------
        | 4. Charger les relations nécessaires sur la tontine
        |--------------------------------------------------------------------------
        |
        | On veut afficher une vue détaillée de la tontine, donc on charge :
        | - l'organisateur
        | - la liste des membres
        | - les tours avec leur bénéficiaire
        | - les cotisations avec le membre qui a payé
        |
        */
        $tontine->load([
            'organisateur',
            'membres',
            'tours.beneficiaire',
            'cotisations.membre',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 5. Calculer le prochain bénéficiaire
        |--------------------------------------------------------------------------
        |
        | On reprend la même logique que dans TontineController@show :
        | - récupérer tous les membres de la tontine
        | - trouver ceux qui ont déjà été bénéficiaires d'au moins un tour
        | - choisir le premier membre qui n'a pas encore été bénéficiaire
        | - si tout le monde a déjà eu un tour, on revient au premier membre
        |
        */

        // Collection de tous les membres de la tontine
        $membres = $tontine->membres;

        // IDs des membres déjà bénéficiaires d'au moins un tour
        $beneficiaireIds = $tontine->tours
            ->whereNotNull('beneficiaire_id')
            ->pluck('beneficiaire_id')
            ->unique(); // retire les doublons [web:252][web:256]

        // Premier membre qui n'est pas dans la liste des bénéficiaires
        $prochainBeneficiaire = $membres
            ->whereNotIn('id', $beneficiaireIds)
            ->first();

        // Si tout le monde a déjà été bénéficiaire, on revient au premier membre
        if (! $prochainBeneficiaire && $membres->isNotEmpty()) {
            $prochainBeneficiaire = $membres->first();
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Envoyer les données à la vue membre
        |--------------------------------------------------------------------------
        |
        | On utilise une vue spécifique à l'espace membre :
        | "membre.tontine-show" (à adapter selon ton arborescence réelle :
        |   'Membre.tontine-show' ou 'membre.tontine-show').
        |
        | On lui passe :
        | - la tontine
        | - le prochain bénéficiaire calculé
        | - le profil membre (utile pour personnaliser l'affichage)
        |
        */
        return view('Membre.tontine-show', [
            'tontine'              => $tontine,
            'prochainBeneficiaire' => $prochainBeneficiaire,
            'membre'               => $membre,
        ]);
    }
}