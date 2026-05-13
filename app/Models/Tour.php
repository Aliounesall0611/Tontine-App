<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $table = 'tours';

    protected $fillable = [
        'numero_tour',
        'date_tour',
        'tontine_id',
        'beneficiaire_id',
    ];

    /**
     * Un tour appartient à une tontine.
     */
    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    /**
     * Le bénéficiaire du tour (un membre).
     */
    public function beneficiaire()
    {
        return $this->belongsTo(Membre::class, 'beneficiaire_id');
    }


    /**
     * Les cotisations associées à ce tour.
     */
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'tour_id');
    }
}
