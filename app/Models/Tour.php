<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * Ici on indique explicitement "tours".
     */
    protected $table = 'tours';

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     *
     * Quand on fait Tour::create($data) ou $tour->update($data),
     * seuls ces champs peuvent être remplis automatiquement. [web:298][web:300]
     */
    protected $fillable = [
        'numero_tour',
        'date_tour',
        'tontine_id',
        'beneficiaire_id',
    ];

    /**
     * Relation : un tour appartient à une tontine.
     *
     * Type : many-to-one.
     * - Clé étrangère : tontine_id sur la table "tours".
     * - Modèle parent : Tontine.
     *
     * Exemple :
     *   $tour->tontine->nom
     */
    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    /**
     * Relation : bénéficiaire du tour (un membre).
     *
     * Type : many-to-one.
     * - Clé étrangère : beneficiaire_id sur "tours".
     * - Modèle parent : Membre.
     *
     * Ce champ peut être null si le bénéficiaire n'est pas encore défini.
     *
     * Exemple :
     *   $tour->beneficiaire?->nom
     */
    public function beneficiaire()
    {
        return $this->belongsTo(Membre::class, 'beneficiaire_id');
    }

    /**
     * Relation : les cotisations associées à ce tour.
     *
     * Type : one-to-many.
     * - Clé étrangère : tour_id sur la table "cotisations".
     *
     * Exemple :
     *   $tour->cotisations                // collection de cotisations
     *   $tour->cotisations()->sum('montant')
     */
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'tour_id');
    }
}