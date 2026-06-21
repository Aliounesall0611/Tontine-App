<?php
// app/Models/Tour.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     */
    protected $table = 'tours';

    /**
     * Attributs pouvant être remplis en masse (mass assignment).
     */
    protected $fillable = [
        'numero_tour',
        'date',
        'montant',
        'statut',        // ✅ Corrigé : statut au lieu de status
        'description',
        'termine',
        'tontine_id',
        'beneficiaire_id',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'date' => 'date',
        'termine' => 'boolean',
        'montant' => 'decimal:2',
    ];

    /**
     * Relation : un tour appartient à une tontine.
     */
    public function tontine()
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    // Ajouter une méthode pour vérifier si le tour peut être terminé
public function peutEtreTermine()
{
    return $this->statut === 'ouvert' && !$this->termine;
}

// Ajouter une méthode pour obtenir le prochain bénéficiaire
public function getProchainBeneficiaire()
{
    $tontine = $this->tontine;
    $membres = $tontine->membres;
    $membresIds = $membres->pluck('id')->toArray();

    $currentIndex = array_search($this->beneficiaire_id, $membresIds);
    $nextIndex = ($currentIndex + 1) % count($membresIds);

    return Membre::find($membresIds[$nextIndex]);
}

    /**
     * Relation : bénéficiaire du tour (un membre).
     */
    public function beneficiaire()
    {
        return $this->belongsTo(Membre::class, 'beneficiaire_id');
    }

    /**
     * Relation : les cotisations associées à ce tour.
     */
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'tour_id');
    }

    // =============================================
    // ACCESSEURS ET MUTATEURS CORRIGÉS
    // =============================================

    /**
     * Accesseur pour obtenir le numéro du tour
     */
    public function getNumeroAttribute()
    {
        return $this->numero_tour;
    }

    /**
     * Mutateur pour définir la date du tour
     * ✅ CORRIGÉ : utilise 'date' au lieu de 'date_tour'
     */
    public function setDateAttribute($value)
    {
        $this->attributes['date'] = $value;
    }

    /**
     * Vérifier si le tour est ouvert
     */
    public function isOuvert()
    {
        return $this->statut === 'ouvert';
    }

    /**
     * Vérifier si le tour est clos
     */
    public function isClos()
    {
        return $this->statut === 'clos';
    }

    /**
     * Vérifier si le tour est terminé
     */
    public function isTermine()
    {
        return (bool) $this->termine;
    }

    /**
     * Obtenir le taux de paiement du tour
     */
    public function getTauxPaiementAttribute()
    {
        $total = $this->cotisations()->count();
        if ($total === 0) {
            return 0;
        }
        $paye = $this->cotisations()->where('statut', 'paye')->count();
        return round(($paye / $total) * 100, 2);
    }

    /**
     * Obtenir le montant total des cotisations
     */
    public function getMontantTotalAttribute()
    {
        return $this->cotisations()->sum('montant');
    }

    /**
     * Obtenir le montant total payé
     */
    public function getMontantPayeAttribute()
    {
        return $this->cotisations()->where('statut', 'paye')->sum('montant');
    }

    /**
     * Obtenir le montant total en attente
     */
    public function getMontantEnAttenteAttribute()
    {
        return $this->cotisations()->where('statut', 'en_attente')->sum('montant');
    }
}
