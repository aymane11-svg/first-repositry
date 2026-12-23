<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collecte;
use App\Models\QualityThreshold;
use App\Services\QualityAnalysisService;
use App\Helpers\ThresholdHelper;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QualityController extends Controller
{
    protected QualityAnalysisService $qualityService;

    public function __construct(QualityAnalysisService $qualityService)
    {
        $this->qualityService = $qualityService;
    }

    /**
     * Analyse la qualité d'une collecte spécifique
     */
    public function analyzeCollecte(Collecte $collecte): JsonResponse
    {
        // Utilisation de la méthode centralisée dans le modèle
        $result = $collecte->analyzeQuality();

        return response()->json([
            'success' => true,
            'data' => $result,
            'collecte' => $collecte->load('fournisseur')
        ]);
    }

    /**
     * Analyse en lot plusieurs collectes
     */
    public function analyzeBatch(Request $request): JsonResponse
    {
        $request->validate([
            'collecte_ids' => 'required|array',
            'collecte_ids.*' => 'exists:collectes,id'
        ]);

        $collectes = Collecte::whereIn('id', $request->collecte_ids)->get();
        $results = [];

        foreach ($collectes as $collecte) {
            $result = $collecte->analyzeQuality();

            $results[] = [
                'collecte_id' => $collecte->id,
                'fournisseur' => $collecte->fournisseur->nom,
                'result' => $result
            ];
        }

        return response()->json([
            'success' => true,
            'message' => "Analysé {$collectes->count()} collectes",
            'results' => $results
        ]);
    }

    /**
     * Récupère les statistiques de qualité
     */
    public function getStats(): JsonResponse
    {
        $stats = $this->qualityService->getQualityStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Liste tous les seuils de qualité
     */
    public function getThresholds(): JsonResponse
    {
        $thresholds = QualityThreshold::orderBy('is_active', 'desc')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $thresholds
        ]);
    }

    /**
     * Crée ou met à jour un seuil de qualité
     */
    public function storeThreshold(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'temperature_min' => 'required|numeric|min:0|max:10',
            'temperature_max' => 'required|numeric|min:0|max:10|gte:temperature_min',
            'acidite_min' => 'required|numeric|min:0|max:10',
            'acidite_max' => 'required|numeric|min:0|max:10|gte:acidite_min',
            'bacteries_max' => 'required|integer|min:0',
            'matiere_grasse_min' => 'required|numeric|min:0|max:10',
            'proteines_min' => 'required|numeric|min:0|max:10',
            'lactose_min' => 'required|numeric|min:0|max:10',
            'is_active' => 'boolean',
            'description' => 'nullable|string'
        ]);

        $threshold = QualityThreshold::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Seuil de qualité créé',
            'data' => $threshold
        ], 201);
    }

    /**
     * Met à jour un seuil de qualité
     */
    public function updateThreshold(Request $request, QualityThreshold $threshold): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'temperature_min' => 'required|numeric|min:0|max:10',
            'temperature_max' => 'required|numeric|min:0|max:10|gte:temperature_min',
            'acidite_min' => 'required|numeric|min:0|max:10',
            'acidite_max' => 'required|numeric|min:0|max:10|gte:acidite_min',
            'bacteries_max' => 'required|integer|min:0',
            'matiere_grasse_min' => 'required|numeric|min:0|max:10',
            'proteines_min' => 'required|numeric|min:0|max:10',
            'lactose_min' => 'required|numeric|min:0|max:10',
            'is_active' => 'boolean',
            'description' => 'nullable|string'
        ]);

        $threshold->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Seuil de qualité mis à jour',
            'data' => $threshold
        ]);
    }

    /**
     * Active/désactive un seuil
     */
    public function toggleThreshold(QualityThreshold $threshold): JsonResponse
    {
        // Désactiver tous les autres seuils si on active celui-ci
        if (!$threshold->is_active) {
            QualityThreshold::where('is_active', true)->update(['is_active' => false]);
        }

        $threshold->update(['is_active' => !$threshold->is_active]);

        return response()->json([
            'success' => true,
            'message' => $threshold->is_active ? 'Seuil activé' : 'Seuil désactivé',
            'data' => $threshold
        ]);
    }

    /**
     * Supprime un seuil de qualité
     */
    public function destroyThreshold(QualityThreshold $threshold): JsonResponse
    {
        // Empêcher la suppression du dernier seuil actif
        if ($threshold->is_active && QualityThreshold::where('is_active', true)->count() === 1) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer le dernier seuil actif'
            ], 400);
        }

        $threshold->delete();

        return response()->json([
            'success' => true,
            'message' => 'Seuil de qualité supprimé'
        ]);
    }

    /**
     * Récupère les alertes de qualité
     */
    public function getAlerts(): JsonResponse
    {
        $alerts = [];

        // Collectes rejetées récemment
        $rejectedCollectes = Collecte::with('fournisseur')
            ->where('status_qualite', 'rejected')
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        foreach ($rejectedCollectes as $collecte) {
            $alerts[] = [
                'type' => 'rejected',
                'severity' => 'high',
                'title' => 'Collecte rejetée',
                'message' => "Collecte de {$collecte->fournisseur->nom} rejetée (Score: {$collecte->score_qualite})",
                'collecte_id' => $collecte->id,
                'date' => $collecte->created_at
            ];
        }

        // Fournisseurs avec plusieurs rejets
        $problematicFournisseurs = Collecte::selectRaw('fournisseur_id, COUNT(*) as rejected_count')
            ->where('status_qualite', 'rejected')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('fournisseur_id')
            ->having('rejected_count', '>=', 3)
            ->with('fournisseur')
            ->get();

        foreach ($problematicFournisseurs as $item) {
            $alerts[] = [
                'type' => 'supplier_issue',
                'severity' => 'critical',
                'title' => 'Fournisseur problématique',
                'message' => "{$item->fournisseur->nom} a {$item->rejected_count} collectes rejetées ce mois-ci",
                'fournisseur_id' => $item->fournisseur_id,
                'date' => now()
            ];
        }

        return response()->json([
            'success' => true,
            'data' => array_slice($alerts, 0, 20) // Limiter à 20 alertes
        ]);
    }

    /**
     * Crée un seuil prédéfini
     */
    public function createPresetThreshold(Request $request, string $type): JsonResponse
    {
        try {
            $threshold = ThresholdHelper::createPreset($type);

            return response()->json([
                'success' => true,
                'message' => "Seuil '{$type}' créé avec succès",
                'data' => $threshold
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Active un seuil spécifique
     */
    public function activateThreshold(Request $request, int $id): JsonResponse
    {
        try {
            $threshold = ThresholdHelper::activate($id);

            return response()->json([
                'success' => true,
                'message' => "Seuil '{$threshold->name}' activé",
                'data' => $threshold
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'activation du seuil'
            ], 500);
        }
    }

    /**
     * Génère un rapport de conformité
     */
    public function getComplianceReport(): JsonResponse
    {
        $report = ThresholdHelper::generateComplianceReport();

        return response()->json([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Valide une collecte avec le seuil actif
     */
    public function validateCollecteWithThreshold(Collecte $collecte): JsonResponse
    {
        $result = ThresholdHelper::validateCollecte($collecte);

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }
}
