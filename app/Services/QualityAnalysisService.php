<?php

namespace App\Services;

use App\Models\Collecte;
use App\Models\QualityThreshold;
use Illuminate\Support\Collection;

class QualityAnalysisService
{
    /**
     * Analyse la qualité d'une collecte selon les seuils actifs
     */
    public function analyzeQuality(Collecte $collecte): array
    {
        $threshold = QualityThreshold::where('is_active', true)->first();

        if (!$threshold) {
            return [
                'status' => 'pending',
                'score' => 0,
                'issues' => ['Aucun seuil de qualité défini'],
                'recommendations' => ['Configurez les seuils de qualité']
            ];
        }

        $issues = [];
        $score = 100;

        // Analyse température
        if ($collecte->temperature !== null) {
            if ($collecte->temperature < $threshold->temperature_min) {
                $issues[] = "Température trop basse: {$collecte->temperature}°C (min: {$threshold->temperature_min}°C)";
                $score -= 20;
            } elseif ($collecte->temperature > $threshold->temperature_max) {
                $issues[] = "Température trop élevée: {$collecte->temperature}°C (max: {$threshold->temperature_max}°C)";
                $score -= 25;
            }
        }

        // Analyse acidité
        if ($collecte->acidite !== null) {
            if ($collecte->acidite < $threshold->acidite_min) {
                $issues[] = "Acidité trop basse: {$collecte->acidite}°D (min: {$threshold->acidite_min}°D)";
                $score -= 15;
            } elseif ($collecte->acidite > $threshold->acidite_max) {
                $issues[] = "Acidité trop élevée: {$collecte->acidite}°D (max: {$threshold->acidite_max}°D)";
                $score -= 20;
            }
        }

        // Analyse bactéries
        if ($collecte->bacteries !== null && $collecte->bacteries > $threshold->bacteries_max) {
            $issues[] = "Trop de bactéries: {$collecte->bacteries} UFC/ml (max: {$threshold->bacteries_max})";
            $score -= 30;
        }

        // Analyse matière grasse
        if ($collecte->matiere_grasse !== null && $collecte->matiere_grasse < $threshold->matiere_grasse_min) {
            $issues[] = "Matière grasse insuffisante: {$collecte->matiere_grasse}% (min: {$threshold->matiere_grasse_min}%)";
            $score -= 10;
        }

        // Analyse protéines
        if ($collecte->proteines !== null && $collecte->proteines < $threshold->proteines_min) {
            $issues[] = "Protéines insuffisantes: {$collecte->proteines}% (min: {$threshold->proteines_min}%)";
            $score -= 10;
        }

        // Analyse lactose
        if ($collecte->lactose !== null && $collecte->lactose < $threshold->lactose_min) {
            $issues[] = "Lactose insuffisant: {$collecte->lactose}% (min: {$threshold->lactose_min}%)";
            $score -= 5;
        }

        $score = max(0, $score);

        // Déterminer le statut
        $status = 'approved';
        if ($score < 70) {
            $status = 'rejected';
        } elseif (count($issues) > 0) {
            $status = 'pending';
        }

        return [
            'status' => $status,
            'score' => $score,
            'issues' => $issues,
            'recommendations' => $this->generateRecommendations($issues, $collecte),
            'threshold_used' => $threshold->name
        ];
    }

    /**
     * Génère des recommandations basées sur les problèmes détectés
     */
    private function generateRecommendations(array $issues, Collecte $collecte): array
    {
        $recommendations = [];

        foreach ($issues as $issue) {
            if (str_contains($issue, 'Température')) {
                $recommendations[] = 'Améliorez la chaîne du froid lors de la collecte';
                $recommendations[] = 'Utilisez des équipements de réfrigération appropriés';
            }

            if (str_contains($issue, 'Acidité')) {
                $recommendations[] = 'Vérifiez l\'alimentation des vaches';
                $recommendations[] = 'Contrôlez la santé du troupeau';
            }

            if (str_contains($issue, 'bactéries')) {
                $recommendations[] = 'Améliorez l\'hygiène de traite';
                $recommendations[] = 'Désinfectez régulièrement les équipements';
                $recommendations[] = 'Formez le personnel à l\'hygiène';
            }

            if (str_contains($issue, 'Matière grasse') || str_contains($issue, 'Protéines')) {
                $recommendations[] = 'Optimisez l\'alimentation du troupeau';
                $recommendations[] = 'Consultez un nutritionniste animal';
            }
        }

        return array_unique($recommendations);
    }

    /**
     * Calcule les statistiques de qualité pour le dashboard
     */
    public function getQualityStats(): array
    {
        $totalCollectes = Collecte::count();
        $approved = Collecte::where('status_qualite', 'approved')->count();
        $rejected = Collecte::where('status_qualite', 'rejected')->count();
        $pending = Collecte::where('status_qualite', 'pending')->count();

        $avgScore = Collecte::whereNotNull('status_qualite')
            ->where('status_qualite', '!=', 'pending')
            ->avg('score_qualite') ?? 0;

        return [
            'total_collectes' => $totalCollectes,
            'approved_count' => $approved,
            'rejected_count' => $rejected,
            'pending_count' => $pending,
            'approved_percentage' => $totalCollectes > 0 ? round(($approved / $totalCollectes) * 100, 1) : 0,
            'rejected_percentage' => $totalCollectes > 0 ? round(($rejected / $totalCollectes) * 100, 1) : 0,
            'average_score' => round($avgScore, 1),
            'quality_trend' => $this->calculateQualityTrend()
        ];
    }

    /**
     * Calcule la tendance de qualité sur les 30 derniers jours
     */
    private function calculateQualityTrend(): string
    {
        $last30Days = Collecte::where('created_at', '>=', now()->subDays(30))
            ->whereNotNull('status_qualite')
            ->where('status_qualite', '!=', 'pending')
            ->avg('score_qualite') ?? 0;

        $previous30Days = Collecte::whereBetween('created_at', [now()->subDays(60), now()->subDays(30)])
            ->whereNotNull('status_qualite')
            ->where('status_qualite', '!=', 'pending')
            ->avg('score_qualite') ?? 0;

        if ($last30Days > $previous30Days + 5) {
            return 'improving';
        } elseif ($last30Days < $previous30Days - 5) {
            return 'declining';
        }

        return 'stable';
    }
}
