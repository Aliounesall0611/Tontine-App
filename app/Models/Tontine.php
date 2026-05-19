<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * Ici on précise explicitement "tontines".
     */
    protected $table = 'tontines';

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     *
     * Quand on fait Tontine::create($data) ou $tontine->update($data),
     * seuls ces champs peuvent être remplis automatiquement. [web:298][web:7]
     */
    protected $fillable = [
        'nom',
        'date_debut',
        'date_fin',
        'frequence',
        'description',
        'montant_base',
        'nbre_personne',
        'montant_total',
        'taux',
        'montant_taux',
        'organisateur_id',
    ];

    /**
     * Casts de colonnes en types spécifiques.
     *
     * Ici, on indique à Laravel que :
     * - date_debut est un champ de type "date"
     * - date_fin est un champ de type "date"
     *
     * Ça veut dire que quand tu y accèdes depuis ton code,
     * tu récupères directement des objets Carbon (super pratique
     * pour manipuler les dates). [web:311][web:313]
     */
    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];

    /**
     * Relation : la tontine appartient à un organisateur.
     *
     * Type : many-to-one (plusieurs tontines pour un organisateur).
     * - Clé étrangère : organisateur_id sur la table "tontines".
     * - Modèle parent : Organisateur.
     *
     * Exemple :
     *   $tontine->organisateur->nom
     */
    public function organisateur()
    {
        return $this->belongsTo(Organisateur::class, 'organisateur_id');
    }

    /**
     * Relation : une tontine a plusieurs membres.
     *
     * Dans ta base actuelle, tu sembles avoir un champ tontine_id
     * dans la table membres, donc c’est bien un "one-to-many" :
     * - une tontine -> plusieurs membres
     * - un membre -> une seule tontine. [web:280][web:315]
     *
     * Si un jour tu passes à une vraie relation many-to-many
     * (membre peut être dans plusieurs tontines), tu utiliseras
     * belongsToMany + table pivot.
     *
     * Exemple :
     *   $tontine->membres // collection de membres
     */
    public function membres()
    {
        // Laravel devinera par défaut la clé étrangère "tontine_id" sur membres.
        return $this->hasMany(Membre::class);
    }

    /**
     * Relation : une tontine a plusieurs tours.
     *
     * Type : one-to-many.
     * - Clé étrangère : tontine_id sur la table "tours".
     *
     * Exemple :
     *   $tontine->tours // tous les tours de cette tontine
     */
    public function tours()
    {
        return $this->hasMany(Tour::class, 'tontine_id');
    }

    /**
     * Relation : une tontine a plusieurs cotisations.
     *
     * Type : one-to-many.
     * - Clé étrangère : tontine_id sur la table "cotisations".
     *
     * Exemple :
     *   $tontine->cotisations()->sum('montant')
     */
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'tontine_id');
    }
}
