<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisateur extends Model
{
    use HasFactory;

    protected $table = 'organisateurs';

    protected $fillable = [
        'nom',
        'prenom',
        'cni',
        'adresse',
        'telephone',
        'date_naissance',
    ];

    /**!SECTION
     * Un organisateur peut gerer plusieurs tontines.
     */
    public function tontines(){
        return $this->hasMany(Tontine::class, 'organisateur_id');
    }
}
