<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FournisseurController;
use App\Http\Controllers\Api\CollecteController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\QualityController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('fournisseurs', FournisseurController::class);
    Route::apiResource('collectes', CollecteController::class);
    Route::get('/statistics', [DashboardController::class, 'statistics']);
});
