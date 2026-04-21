<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityThreshold extends Model
{
    protected $fillable = [
        'name',
        'temperature_min',
        'temperature_max',
        'acidite_min',
        'acidite_max',
        'bacteries_max',
        'matiere_grasse_min',
        'proteines_min',
        'lactose_min',
        'is_active',
        'description'
    ];

    protected $casts = [
        'temperature_min' => 'decimal:1',
        'temperature_max' => 'decimal:1',
        'acidite_min' => 'decimal:2',
        'acidite_max' => 'decimal:2',
        'bacteries_max' => 'integer',
        'matiere_grasse_min' => 'decimal:2',
        'proteines_min' => 'decimal:2',
        'lactose_min' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Seuils par défaut pour le lait standard
    public static function getDefaultThresholds()
    {
        return [
            'temperature_min' => 2.0,
            'temperature_max' => 6.0,
            'acidite_min' => 6.4,
            'acidite_max' => 7.2,
            'bacteries_max' => 100000,
            'matiere_grasse_min' => 3.5,
            'proteines_min' => 3.0,
            'lactose_min' => 4.5
        ];
    }

    /**
     * Crée un seuil de qualité avec validation
     */
    public static function createThreshold(array $data): self
    {
        // Validation des données
        self::validateThresholdData($data);

        return self::create($data);
    }

    /**
     * Met à jour un seuil avec validation
     */
    public function updateThreshold(array $data): bool
    {
        // Validation des données
        self::validateThresholdData($data);

        return $this->update($data);
    }

    /**
     * Valide les données du seuil
     */
    public static function validateThresholdData(array &$data): void
    {
        // Validation des plages de température
        if (isset($data['temperature_min']) && isset($data['temperature_max'])) {
            if ($data['temperature_min'] >= $data['temperature_max']) {
                throw new \InvalidArgumentException('La température minimale doit être inférieure à la température maximale');
            }
        }

        // Validation des plages d'acidité
        if (isset($data['acidite_min']) && isset($data['acidite_max'])) {
            if ($data['acidite_min'] >= $data['acidite_max']) {
                throw new \InvalidArgumentException('L\'acidité minimale doit être inférieure à l\'acidité maximale');
            }
        }

        // Validation des valeurs positives
        $positiveFields = ['temperature_min', 'temperature_max', 'acidite_min', 'acidite_max', 'bacteries_max', 'matiere_grasse_min', 'proteines_min', 'lactose_min'];
        foreach ($positiveFields as $field) {
            if (isset($data[$field]) && $data[$field] < 0) {
                throw new \InvalidArgumentException("Le champ {$field} ne peut pas être négatif");
            }
        }

        // Définit is_active par défaut
        if (!isset($data['is_active'])) {
            $data['is_active'] = false;
        }
    }

    /**
     * Récupère le seuil actif actuel
     */
    public static function getActiveThreshold(): ?self
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Vérifie si une collecte respecte ce seuil
     */
    public function validateCollecte(Collecte $collecte): array
    {
        $issues = [];
        $score = 100;

        // Vérification température
        if ($collecte->temperature < $this->temperature_min) {
            $issues[] = "Température trop basse: {$collecte->temperature}°C (min: {$this->temperature_min}°C)";
            $score -= 20;
        } elseif ($collecte->temperature > $this->temperature_max) {
            $issues[] = "Température trop élevée: {$collecte->temperature}°C (max: {$this->temperature_max}°C)";
            $score -= 20;
        }

        // Vérification acidité
        if ($collecte->acidite < $this->acidite_min) {
            $issues[] = "Acidité trop basse: {$collecte->acidite} (min: {$this->acidite_min})";
            $score -= 15;
        } elseif ($collecte->acidite > $this->acidite_max) {
            $issues[] = "Acidité trop élevée: {$collecte->acidite} (max: {$this->acidite_max})";
            $score -= 15;
        }

        // Vérification bactéries
        if ($collecte->bacteries > $this->bacteries_max) {
            $issues[] = "Trop de bactéries: {$collecte->bacteries} (max: {$this->bacteries_max})";
            $score -= 25;
        }

        // Vérification matière grasse
        if ($collecte->matiere_grasse < $this->matiere_grasse_min) {
            $issues[] = "Matière grasse insuffisante: {$collecte->matiere_grasse}% (min: {$this->matiere_grasse_min}%)";
            $score -= 10;
        }

        // Vérification protéines
        if ($collecte->proteines < $this->proteines_min) {
            $issues[] = "Protéines insuffisantes: {$collecte->proteines}% (min: {$this->proteines_min}%)";
            $score -= 10;
        }

        // Vérification lactose
        if ($collecte->lactose < $this->lactose_min) {
            $issues[] = "Lactose insuffisant: {$collecte->lactose}% (min: {$this->lactose_min}%)";
            $score -= 5;
        }

        $score = max(0, $score); // Score minimum 0

        return [
            'valid' => empty($issues),
            'score' => $score,
            'issues' => $issues,
            'status' => $this->getStatusFromScore($score)
        ];
    }

    /**
     * Détermine le statut basé sur le score
     */
    private function getStatusFromScore(int $score): string
    {
        if ($score >= 90) return 'Excellent';
        if ($score >= 75) return 'Good';
        if ($score >= 60) return 'Average';
        return 'Poor';
    }

    /**
     * Crée un seuil prédéfini
     */
    public static function createPreset(string $type): self
    {
        $presets = [
            'premium' => [
                'name' => 'Premium',
                'description' => 'Standards de qualité premium pour produits laitiers haut de gamme',
                'temperature_min' => 2.0,
                'temperature_max' => 6.0,
                'acidite_min' => 6.4,
                'acidite_max' => 6.8,
                'bacteries_max' => 10000,
                'matiere_grasse_min' => 3.5,
                'proteines_min' => 3.0,
                'lactose_min' => 4.5,
            ],
            'standard' => [
                'name' => 'Standard',
                'description' => 'Standards de qualité standard pour produits laitiers réguliers',
                'temperature_min' => 2.0,
                'temperature_max' => 7.0,
                'acidite_min' => 6.2,
                'acidite_max' => 7.0,
                'bacteries_max' => 50000,
                'matiere_grasse_min' => 3.0,
                'proteines_min' => 2.8,
                'lactose_min' => 4.3,
            ],
            'basic' => [
                'name' => 'Basic',
                'description' => 'Standards de qualité minimum acceptables',
                'temperature_min' => 2.0,
                'temperature_max' => 8.0,
                'acidite_min' => 6.0,
                'acidite_max' => 7.2,
                'bacteries_max' => 100000,
                'matiere_grasse_min' => 2.8,
                'proteines_min' => 2.5,
                'lactose_min' => 4.0,
            ]
        ];

        if (!isset($presets[$type])) {
            throw new \InvalidArgumentException("Type de seuil inconnu: {$type}");
        }

        $data = $presets[$type];
        $data['is_active'] = false; // Désactivé par défaut

        return self::createThreshold($data);
    }
}
