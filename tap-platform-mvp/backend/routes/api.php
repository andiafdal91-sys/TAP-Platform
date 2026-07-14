<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MonitoringCenterController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::get('dashboard/action-center', [DashboardController::class, 'actionCenter']);

    Route::prefix('monitoring-center')->group(function () {
        Route::get('/', [MonitoringCenterController::class, 'index']);
        Route::get('summary', [MonitoringCenterController::class, 'summary']);
    });

    // Modul lain (vacancies, candidates, interviews, kpi-entries, documents,
    // employees) menyusul di iterasi berikutnya sesuai roadmap PRD §7 —
    // skema data sudah siap di database/migrations.
});
