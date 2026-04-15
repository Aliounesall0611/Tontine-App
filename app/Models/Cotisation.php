<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;

    protected $table = 'cotisations';

     protected $fillable = [
        'montant',
        'date_paiement',
        'membre_id',
        'tontine_id',
        'tour_id',
    ];

    /**
     * La cotisation appartient à un membre.
     */
    public function membre()
    {
        return $this->belongsTo(Membre::class, 'membre_id');
    }


    /**
     * La cotisation appartient à une tontine.
     */
    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    /**
     * La cotisation est liée à un tour (optionnel).
     */
    public function tour()
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }
}
