<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    use HasFactory;

    protected $table = 'tontines';

    protected $fillable = [
        'nom',
        'date_debut',
        'montant_base',
        'nbre_personne',
        'montant_total',
        'taux',
        'montant_taux',
        'organisateur_id',
    ];

    /**!SECTION
     * La tontine ap[artient a un organisateur
     */
    public function organisateur(){
        return $this->belongsTo(Organisateur::class, 'organisateur_id');
    }

    /**!SECTION
     * Une tontine a plusieurs membres (many-to-many)
     */
    public function membres(){
        //un tontine a plusieurs membres
        return $this->hasMany(Membre::class);
    }

    /**!SECTION
     * Une tontine a plusieurs tours
     */
    public function tours(){
        return $this->hasMany(Tour::class, 'tontine_id');
    }

    /**!SECTION
     * Une tontine a plusieurs cotisations
     */
    public function cotisations(){
        return $this->hasMany(Cotisation::class, 'tontine_id');
    }
}
