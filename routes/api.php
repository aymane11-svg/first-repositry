<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\CollecteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QualityController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('fournisseurs', FournisseurController::class);
    Route::apiResource('collectes', CollecteController::class);
    Route::get('/statistics', [DashboardController::class, 'statistics']);
});
