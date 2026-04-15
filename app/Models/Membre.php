<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    use HasFactory;

    protected $table = 'membres';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'adresse',
        'date_naissance',
        'cni',
    ];


    /**
     * Un membre appartient à plusieurs tontines (many-to-many).
     */
    public function tontines()
    {
        return $this->belongsToMany(Tontine::class, 'membre_tontine', 'membre_id', 'tontine_id')
                    ->withTimestamps();
    }

    /**
     * Un membre a plusieurs cotisations.
     */
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'membre_id');
    }

    /**
     * Un membre peut être bénéficiaire de plusieurs tours.
     */
    public function toursBeneficiaire()
    {
        return $this->hasMany(Tour::class, 'beneficiaire_id');
    }
}