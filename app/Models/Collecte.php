<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collecte extends Model
{
    const BASE_PRICE_PER_LITER = 1.5;
    const VOLUME_BONUS_THRESHOLD = 100;

    protected $fillable = [
        'fournisseur_id',
        'quantite',
        'qualite',
        'date',
        'temperature',
        'acidite',
        'bacteries',
        'matiere_grasse',
        'proteines',
        'lactose',
        'notes_qualite',
        'status_qualite',
        'score_qualite',
        'analyse_date'
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'date' => 'date',
        'temperature' => 'decimal:1',
        'acidite' => 'decimal:2',
        'bacteries' => 'integer',
        'matiere_grasse' => 'decimal:2',
        'proteines' => 'decimal:2',
        'lactose' => 'decimal:2',
        'score_qualite' => 'decimal:2',
        'analyse_date' => 'datetime'
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Analyse automatique de la qualité
     */
    public function analyzeQuality()
    {
        $service = app(\App\Services\QualityAnalysisService::class);
        $result = $service->analyzeQuality($this);

        $this->update([
            'status_qualite' => $result['status'],
            'score_qualite' => $result['score'],
            'notes_qualite' => implode('; ', $result['issues']),
            'analyse_date' => now()
        ]);

        return $result;
    }

    /**
     * Vérifie si la collecte respecte les seuils de qualité
     */
    public function isQualityApproved(): bool
    {
        return $this->status_qualite === 'approved';
    }

    /**
     * Calcule le prix basé sur la qualité
     */
    public function calculatePrice(float $basePricePerLiter = self::BASE_PRICE_PER_LITER): float
    {
        $qualityMultiplier = match($this->status_qualite) {
            'approved' => 1.0,
            'pending' => 0.8,
            'rejected' => 0.5,
            default => 0.7
        };

        $quantityBonus = $this->quantite > self::VOLUME_BONUS_THRESHOLD ? 1.05 : 1.0;

        return $this->quantite * $basePricePerLiter * $qualityMultiplier * $quantityBonus;
    }
}
