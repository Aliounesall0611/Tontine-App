<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cotisation extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * Ici, on précise explicitement le nom de la table "cotisations".
     * (Ce n’est pas obligatoire car Laravel aurait deviné "cotisations"
     * à partir du nom du modèle, mais ça rend les choses explicites.)
     */
    protected $table = 'cotisations';

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     *
     * Quand on fait Cotisation::create($data), Laravel ne prendra en compte
     * que les clés présentes dans ce tableau. [web:298][web:300]
     * Ça permet de se protéger contre les attaques de "mass assignment"
     * en évitant que l’utilisateur puisse remplir n’importe quelle colonne.
     */
    protected $fillable = [
        'montant',
        'date_paiement',
        'membre_id',
        'tontine_id',
        'tour_id',
    ];

    /**
     * Relation : la cotisation appartient à un membre.
     *
     * - type : many-to-one (plusieurs cotisations pour un membre)
     * - clé étrangère : membre_id sur la table cotisations
     * - modèle parent : Membre
     *
     * Exemple d'utilisation :
     *   $cotisation->membre->nom
     */
    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'membre_id');
    }

    /**
     * Relation : la cotisation appartient à une tontine.
     *
     * - type : many-to-one (plusieurs cotisations pour une tontine)
     * - clé étrangère : tontine_id sur la table cotisations
     * - modèle parent : Tontine
     *
     * Exemple :
     *   $cotisation->tontine->nom
     */
    public function tontine(): BelongsTo
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    /**
     * Relation : la cotisation est liée à un tour (optionnel).
     *
     * - type : many-to-one (plusieurs cotisations peuvent être rattachées
     *   au même tour de versement)
     * - clé étrangère : tour_id sur la table cotisations
     * - modèle parent : Tour
     *
     * Comme tour_id est nullable, une cotisation peut exister sans tour associé.
     */
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }
}