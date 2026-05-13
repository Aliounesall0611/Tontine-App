<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'tontine_id',
        'email',
    ];

    /**
     * Un membre appartient à UNE tontine.
     */
    public function tontine(): BelongsTo
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    /**
     * Un membre a plusieurs cotisations.
     */
    public function cotisations(): HasMany
    {
        return $this->hasMany(Cotisation::class, 'membre_id');
    }

    /**
     * Un membre peut être bénéficiaire de plusieurs tours.
     */
    public function toursBeneficiaire(): HasMany
    {
        return $this->hasMany(Tour::class, 'beneficiaire_id');
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
