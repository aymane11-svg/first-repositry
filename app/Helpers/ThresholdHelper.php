<?php

namespace App\Helpers;

use App\Models\QualityThreshold;
use App\Models\Collecte;

class ThresholdHelper
{
    /**
     * Crée un seuil de qualité avec validation automatique
     *
     * @param array $data Données du seuil
     * @return QualityThreshold
     * @throws \InvalidArgumentException
     */
    public static function create(array $data): QualityThreshold
    {
        return QualityThreshold::createThreshold($data);
    }

    /**
     * Crée un seuil prédéfini
     *
     * @param string $type Type de seuil (premium, standard, basic)
     * @return QualityThreshold
     */
    public static function createPreset(string $type): QualityThreshold
    {
        return QualityThreshold::createPreset($type);
    }

    /**
     * Valide une collecte contre le seuil actif
     *
     * @param Collecte $collecte
     * @return array Résultat de validation
     */
    public static function validateCollecte(Collecte $collecte): array
    {
        $threshold = QualityThreshold::getActiveThreshold();

        if (!$threshold) {
            return [
                'valid' => true,
                'score' => 100,
                'issues' => [],
                'status' => 'No threshold set',
                'threshold_used' => null
            ];
        }

        $result = $threshold->validateCollecte($collecte);
        $result['threshold_used'] = $threshold->name;

        return $result;
    }

    /**
     * Récupère tous les seuils disponibles
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAll()
    {
        return QualityThreshold::orderBy('is_active', 'desc')
            ->orderBy('name')
            ->get();
    }

    /**
     * Active un seuil spécifique (désactive les autres)
     *
     * @param int $thresholdId
     * @return QualityThreshold
     * @throws \Exception
     */
    public static function activate(int $thresholdId): QualityThreshold
    {
        $threshold = QualityThreshold::findOrFail($thresholdId);

        // Désactiver tous les seuils
        QualityThreshold::where('is_active', true)->update(['is_active' => false]);

        // Activer le seuil demandé
        $threshold->update(['is_active' => true]);

        return $threshold;
    }

    /**
     * Désactive tous les seuils
     */
    public static function deactivateAll(): void
    {
        QualityThreshold::where('is_active', true)->update(['is_active' => false]);
    }

    /**
     * Vérifie si les données du seuil sont valides
     *
     * @param array $data
     * @return bool
     */
    public static function isValidData(array $data): bool
    {
        try {
            QualityThreshold::validateThresholdData($data);
            return true;
        } catch (\InvalidArgumentException $e) {
            return false;
        }
    }

    /**
     * Récupère les erreurs de validation des données
     *
     * @param array $data
     * @return array Liste des erreurs
     */
    public static function getValidationErrors(array $data): array
    {
        $errors = [];

        try {
            QualityThreshold::validateThresholdData($data);
        } catch (\InvalidArgumentException $e) {
            $errors[] = $e->getMessage();
        }

        return $errors;
    }

    /**
     * Calcule le score moyen des collectes pour un fournisseur
     *
     * @param int $fournisseurId
     * @return float
     */
    public static function getAverageScoreForFournisseur(int $fournisseurId): float
    {
        return Collecte::where('fournisseur_id', $fournisseurId)
            ->whereNotNull('score_qualite')
            ->avg('score_qualite') ?? 0;
    }

    /**
     * Génère un rapport de conformité pour toutes les collectes
     *
     * @return array
     */
    public static function generateComplianceReport(): array
    {
        $threshold = QualityThreshold::getActiveThreshold();
        $collectes = Collecte::with('fournisseur')->get();

        $report = [
            'threshold_name' => $threshold ? $threshold->name : 'Aucun seuil actif',
            'total_collectes' => $collectes->count(),
            'conformes' => 0,
            'non_conformes' => 0,
            'moyenne_score' => 0,
            'details' => []
        ];

        $totalScore = 0;
        $validCount = 0;

        foreach ($collectes as $collecte) {
            $validation = self::validateCollecte($collecte);

            if ($validation['valid']) {
                $report['conformes']++;
            } else {
                $report['non_conformes']++;
            }

            if ($collecte->score_qualite) {
                $totalScore += $collecte->score_qualite;
                $validCount++;
            }

            $report['details'][] = [
                'collecte_id' => $collecte->id,
                'fournisseur' => $collecte->fournisseur->nom,
                'date' => $collecte->date,
                'score' => $collecte->score_qualite,
                'status' => $collecte->status_qualite,
                'conforme' => $validation['valid']
            ];
        }

        $report['moyenne_score'] = $validCount > 0 ? round($totalScore / $validCount, 2) : 0;

        return $report;
    }
}
