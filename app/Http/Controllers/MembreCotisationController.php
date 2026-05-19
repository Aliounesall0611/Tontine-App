<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MembreCotisationController extends Controller
{
    /**
     * Afficher la liste des cotisations du membre connecté.
     *
     * Cette méthode est utilisée dans l'espace MEMBRE (pas l'admin).
     * Elle :
     * 1. Vérifie que l'utilisateur connecté est bien un "membre".
     * 2. Récupère son profil Membre lié.
     * 3. Charge ses cotisations avec les relations utiles.
     * 4. Envoie le tout à la vue "Membre.cotisation-index".
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Récupérer l'utilisateur connecté
        |--------------------------------------------------------------------------
        |
        | Auth::user() renvoie l'instance de User actuellement connectée.
        | Si personne n'est connecté, cela renvoie null.
        |
        */
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | 2. Vérifier que c'est bien un membre
        |--------------------------------------------------------------------------
        |
        | On s'assure que :
        | - il y a un utilisateur connecté
        | - son champ "role" dans la table users vaut 'membre'
        |
        | Si ce n'est pas le cas, on renvoie une erreur 403 (Accès interdit).
        | abort(403) stoppe immédiatement l'exécution et renvoie la page 403. [web:221][web:223]
        |
        */
        if (! $user || $user->role !== 'membre') {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Récupérer le profil Membre lié à cet utilisateur
        |--------------------------------------------------------------------------
        |
        | On suppose qu'il y a une relation "membre" sur le modèle User :
        |   User -> belongsTo(Membre::class, 'membre_id');
        |
        | Donc $user->membre renvoie l'enregistrement de la table "membres"
        | associé à cet utilisateur. Si ce n'est pas le cas, on renvoie 404.
        |
        */
        $membre = $user->membre;

        if (! $membre) {
            // 404 : aucun profil membre associé à cet utilisateur
            abort(404, 'Aucun profil membre associé.');
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Charger les relations nécessaires sur l'objet Membre
        |--------------------------------------------------------------------------
        |
        | On veut :
        | - la tontine à laquelle appartient le membre
        | - toutes ses cotisations, avec :
        |     - la tontine de chaque cotisation
        |     - le tour de chaque cotisation.
        |
        | load() permet de charger ces relations sans refaire de requête dans la vue.
        |
        */
        $membre->load([
            'tontine',
            'cotisations.tontine',
            'cotisations.tour',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 5. Raccourci pour accéder à la tontine du membre
        |--------------------------------------------------------------------------
        |
        | On récupère la tontine liée au membre pour l'afficher facilement
        | (ex : nom de la tontine en haut de la page).
        |
        */
        $tontine = $membre->tontine;

        /*
        |--------------------------------------------------------------------------
        | 6. Récupérer les cotisations du membre
        |--------------------------------------------------------------------------
        |
        | On part de la relation "cotisations()" définie sur le modèle Membre.
        | On trie par date_paiement décroissante (les plus récentes en premier).
        |
        */
        $cotisations = $membre->cotisations()
            ->orderByDesc('date_paiement')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 7. Envoyer les données à la vue membre
        |--------------------------------------------------------------------------
        |
        | On retourne la vue "Membre.cotisation-index" (dossier des vues
        | pour l'espace membre) avec :
        | - $membre : le profil du membre
        | - $tontine : sa tontine
        | - $cotisations : la liste de ses paiements
        |
        */
        return view('Membre.cotisation-index', compact(
            'membre',
            'tontine',
            'cotisations',
        ));
    }
}