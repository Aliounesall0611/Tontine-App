<?php
// app/Models/Cotisation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;

    protected $table = 'cotisations';

    protected $fillable = [
        'membre_id',
        'tontine_id',
        'tour_id',
        'montant',
        'date_paiement',
        'est_paye',
    ];

    // Accesseur pour le statut (compatible avec la vue)
    public function getStatutAttribute()
    {
        return $this->est_paye ? 'paye' : 'en_attente';
    }

    // Mutateur pour le statut (compatible avec la vue)
    public function setStatutAttribute($value)
    {
        $this->attributes['est_paye'] = ($value === 'paye') ? 1 : 0;
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }
}
