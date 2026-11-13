<?php

use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// ── Auth (publik) ─────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('login',   [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout',  [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me',       [AuthController::class, 'me']);
    });
});

// ── Absensi (dilindungi JWT) ──────────────────────────────────────────────
Route::middleware('auth:api')->group(function () {
    Route::get('absensi',       [AbsensiController::class, 'index']);
    Route::post('absensi',      [AbsensiController::class, 'store']);
    Route::get('absensi/{id}',  [AbsensiController::class, 'show']);
});
