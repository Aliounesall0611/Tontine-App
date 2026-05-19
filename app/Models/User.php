<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     *
     * Quand on fait User::create($data) ou $user->update($data),
     * seules ces clés sont prises en compte. [web:298][web:300]
     *
     * Champs :
     * - name      : nom complet affiché (ex : "Nom Prénom").
     * - email     : utilisé pour la connexion.
     * - password  : mot de passe (hashé).
     * - role      : 'admin' ou 'membre' (ou d'autres rôles si besoin).
     * - membre_id : lien vers la table "membres" pour les comptes membres.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'membre_id',
    ];

    /**
     * Attributs à cacher lors de la sérialisation (JSON, API, etc.).
     *
     * On évite d'exposer :
     * - password        : hash du mot de passe
     * - remember_token  : token de "remember me".
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts automatiques des attributs.
     *
     * - email_verified_at : sera automatiquement converti en instance de Carbon
     *   quand on y accède. [web:331]
     * - password : "hashed" => Laravel hash automatiquement la valeur avant
     *   de l'enregistrer en base. Depuis Laravel 10.10, plus besoin d'appeler
     *   Hash::make() manuellement si on passe par le modèle. [web:323][web:325]
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Relation : un utilisateur appartient à un profil Membre (optionnel).
     *
     * Type : many-to-one (belongsTo).
     * - Clé étrangère : membre_id sur la table "users".
     * - Modèle parent : Membre.
     *
     * Cette relation est l'inverse de :
     *   Membre::hasOne(User::class)
     *
     * Exemple :
     *   $user->membre?->tontine->nom
     */
    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    /**
     * Petit helper : savoir si l'utilisateur est admin.
     *
     * Retourne true si le champ role vaut 'admin'.
     *
     * Exemple :
     *   if (Auth::user()->isAdmin()) { ... }
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Petit helper : savoir si l'utilisateur est un membre.
     *
     * Retourne true si le champ role vaut 'membre'.
     *
     * Exemple :
     *   if (auth()->user()->isMembre()) { ... }
     */
    public function isMembre(): bool
    {
        return $this->role === 'membre';
    }
}
