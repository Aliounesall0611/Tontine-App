<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisateur extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * Ici on force explicitement "organisateurs" comme nom de table.
     * Laravel l'aurait aussi deviné à partir du nom du modèle, mais
     * ça reste plus explicite pour la lecture.
     */
    protected $table = 'organisateurs';

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     *
     * Quand on fait Organisateur::create($data) ou $org->update($data),
     * seuls ces champs pourront être remplis automatiquement. [web:298][web:300][web:7]
     * Ça protège contre les attaques de type "mass assignment" en empêchant
     * d'injecter des colonnes sensibles non prévues.
     */
    protected $fillable = [
        'nom',
        'prenom',
        'cni',
        'adresse',
        'telephone',
        'date_naissance',
        'user_id', // Lien vers la table "users" pour l'authentification
    ];

    /**
     * Relation : un organisateur peut gérer plusieurs tontines.
     *
     * Type : one-to-many (hasMany).
     * - Clé étrangère : organisateur_id sur la table "tontines".
     * - Modèle enfant : Tontine.
     *
     * Exemple d'utilisation :
     *   $organisateur->tontines          // collection de tontines
     *   $organisateur->tontines()->count()
     */
    public function tontines()
    {
        return $this->hasMany(Tontine::class, 'organisateur_id');
    }

     public function membres()
    {
        return $this->hasMany(Membre::class, 'organisateur_id');
    }

    /**
     * Relation avec l'utilisateur (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

     /**
     * Obtenir le nom complet de l'organisateur
     */
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
