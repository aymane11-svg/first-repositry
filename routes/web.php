<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\FournisseurWebController;
use App\Http\Controllers\Web\CollecteWebController;
use App\Http\Controllers\Web\QualityWebController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Quality Management Page
    Route::get('/quality', [QualityWebController::class, 'index'])->name('quality.index');

    // Quality API endpoints using session auth
    Route::prefix('api')->group(function () {
        Route::prefix('quality')->group(function () {
            Route::get('/stats', [\App\Http\Controllers\QualityController::class, 'getStats']);
            Route::get('/alerts', [\App\Http\Controllers\QualityController::class, 'getAlerts']);
            Route::post('/analyze/{collecte}', [\App\Http\Controllers\QualityController::class, 'analyzeCollecte']);
            Route::post('/analyze-batch', [\App\Http\Controllers\QualityController::class, 'analyzeBatch']);

            Route::get('/thresholds', [\App\Http\Controllers\QualityController::class, 'getThresholds']);
            Route::post('/thresholds', [\App\Http\Controllers\QualityController::class, 'storeThreshold']);
            Route::put('/thresholds/{threshold}', [\App\Http\Controllers\QualityController::class, 'updateThreshold']);
            Route::patch('/thresholds/{threshold}/toggle', [\App\Http\Controllers\QualityController::class, 'toggleThreshold']);
            Route::delete('/thresholds/{threshold}', [\App\Http\Controllers\QualityController::class, 'destroyThreshold']);
            Route::post('/thresholds/preset/{type}', [\App\Http\Controllers\QualityController::class, 'createPresetThreshold']);
            Route::post('/thresholds/{id}/activate', [\App\Http\Controllers\QualityController::class, 'activateThreshold']);
            Route::get('/compliance-report', [\App\Http\Controllers\QualityController::class, 'getComplianceReport']);
            Route::post('/validate-collecte/{collecte}', [\App\Http\Controllers\QualityController::class, 'validateCollecteWithThreshold']);
        });
    });

    Route::middleware('admin')->group(function () {
        // Fournisseurs Web Routes - only index, store, update, destroy (no create/edit pages)
        Route::resource('fournisseurs', FournisseurWebController::class)->except(['show', 'create', 'edit']);

        // Collectes Web Routes - only index, store, update, destroy (no create/edit pages)
        Route::resource('collectes', CollecteWebController::class)->except(['show', 'create', 'edit']);
    });
});

// Temporarily make dashboard accessible without auth for testing
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

require __DIR__.'/auth.php';
