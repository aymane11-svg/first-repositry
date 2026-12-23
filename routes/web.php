<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\FournisseurWebController;
use App\Http\Controllers\Web\CollecteWebController;
use App\Http\Controllers\Web\QualityWebController;
use App\Http\Controllers\Api\QualityController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/api/quality/stats', [QualityController::class, 'getStats'])
    ->middleware('auth:sanctum');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Quality Management Page
    Route::get('/quality', [QualityWebController::class, 'index'])->name('quality.index');

    // Quality API endpoints using session auth
    Route::prefix('api')->group(function () {
        Route::prefix('quality')->group(function () {
            Route::get('/alerts', [QualityController::class, 'getAlerts']);
            Route::post('/analyze/{collecte}', [QualityController::class, 'analyzeCollecte']);
            Route::post('/analyze-batch', [QualityController::class, 'analyzeBatch']);

            Route::get('/thresholds', [QualityController::class, 'getThresholds']);
            Route::post('/thresholds', [QualityController::class, 'storeThreshold']);
            Route::put('/thresholds/{threshold}', [QualityController::class, 'updateThreshold']);
            Route::patch('/thresholds/{threshold}/toggle', [QualityController::class, 'toggleThreshold']);
            Route::delete('/thresholds/{threshold}', [QualityController::class, 'destroyThreshold']);
            Route::post('/thresholds/preset/{type}', [QualityController::class, 'createPresetThreshold']);
            Route::post('/thresholds/{id}/activate', [QualityController::class, 'activateThreshold']);
            Route::get('/compliance-report', [QualityController::class, 'getComplianceReport']);
            Route::post('/validate-collecte/{collecte}', [QualityController::class, 'validateCollecteWithThreshold']);
        });
    });

    Route::middleware('admin')->group(function () {
        // Fournisseurs Web Routes - only index, store, update, destroy (no create/edit pages)
        Route::resource('fournisseurs', FournisseurWebController::class)->except(['show', 'create', 'edit']);

        // Collectes Web Routes - only index, store, update, destroy (no create/edit pages)
        Route::resource('collectes', CollecteWebController::class)->except(['show', 'create', 'edit']);
    });
});


require __DIR__.'/auth.php';
