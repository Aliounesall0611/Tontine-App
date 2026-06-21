<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membre extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée à ce modèle.
     *
     * Ici on précise "membres" explicitement, même si Laravel
     * l'aurait deviné à partir du nom "Membre".
     */
    protected $table = 'membres';

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     *
     * Quand on fait Membre::create($data), seuls ces champs
     * sont pris en compte. [web:298][web:7]
     */
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'adresse',
        'date_naissance',
        'cni',
        'tontine_id',
        'email',
         'organisateur_id',
        'user_id',
    ];

    /**
     * Relation : un membre appartient à UNE tontine.
     *
     * Type : many-to-one (plusieurs membres pour une tontine).
     * - Clé étrangère : tontine_id sur la table "membres".
     * - Modèle parent : Tontine.
     *
     * Exemple d'utilisation :
     *   $membre->tontine->nom
     */
   public function tontines()
    {
        return $this->belongsToMany(Tontine::class, 'membre_tontine');
    }

    /**
     * Relation : un membre a plusieurs cotisations.
     *
     * Type : one-to-many.
     * - Clé étrangère : membre_id sur la table "cotisations".
     * - Modèle enfant : Cotisation.
     *
     * Exemple :
     *   $membre->cotisations  // collection de toutes ses cotisations
     *   $membre->cotisations()->sum('montant')
     */
    public function cotisations(): HasMany
    {
        return $this->hasMany(Cotisation::class, 'membre_id');
    }

    /**
     * Relation : un membre peut être bénéficiaire de plusieurs tours.
     *
     * Type : one-to-many.
     * - Clé étrangère : beneficiaire_id sur la table "tours".
     * - Modèle enfant : Tour.
     *
     * Exemple :
     *   $membre->toursBeneficiaire // tous les tours où il reçoit la cagnotte
     */
    public function toursBeneficiaire(): HasMany
    {
        return $this->hasMany(Tour::class, 'beneficiaire_id');
    }

    /**
     * Relation : un membre est lié à un utilisateur (User) pour la connexion.
     *
     * Type : one-to-one (hasOne).
     * - Clé étrangère : membre_id sur la table "users"
     *   (supposé par défaut par Laravel : users.membre_id). [web:280][web:304]
     *
     * Cette relation est l'inverse de :
     *   User::belongsTo(Membre::class, 'membre_id');
     *
     * Exemple :
     *   $membre->user->email
     */
    public function user()
    {
        return $this->hasOne(User::class);
    }

     public function organisateur()
    {
        return $this->belongsTo(Organisateur::class, 'organisateur_id');
    }

     /**
     * Obtenir le nom complet du membre
     */
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
