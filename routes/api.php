<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

// ===== AUTH =====
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

// ===== PROTECTED API (WAJIB TOKEN JWT) =====
Route::middleware('auth:api')->group(function () {

    // PROVINCES
    Route::get('provinces', [ProvinceController::class, 'index']);
    Route::get('provinces/{province}', [ProvinceController::class, 'show']);

    Route::middleware('can:manage-provinces')->group(function () {
        Route::post('provinces', [ProvinceController::class, 'store']);
        Route::put('provinces/{province}', [ProvinceController::class, 'update']);
        Route::patch('provinces/{province}', [ProvinceController::class, 'update']);
        Route::delete('provinces/{province}', [ProvinceController::class, 'destroy']);
    });

    // CITIES
    Route::get('cities', [CityController::class, 'index']);
    Route::get('cities/{city}', [CityController::class, 'show']);
    Route::get('provinces/{province}/cities', [CityController::class, 'indexByProvince']);

    Route::middleware('can:manage-regions')->group(function () {
        Route::post('cities', [CityController::class, 'store']);
        Route::put('cities/{city}', [CityController::class, 'update']);
        Route::patch('cities/{city}', [CityController::class, 'update']);
        Route::delete('cities/{city}', [CityController::class, 'destroy']);
    });

    Route::post('cities/{id}/restore', [CityController::class, 'restore'])
        ->middleware('can:restore-regions');

    // DISTRICTS
    Route::get('districts', [DistrictController::class, 'index']);
    Route::get('districts/{district}', [DistrictController::class, 'show']);
    Route::get('cities/{city}/districts', [DistrictController::class, 'indexByCity']);

    Route::middleware('can:manage-regions')->group(function () {
        Route::post('districts', [DistrictController::class, 'store']);
        Route::put('districts/{district}', [DistrictController::class, 'update']);
        Route::patch('districts/{district}', [DistrictController::class, 'update']);
        Route::delete('districts/{district}', [DistrictController::class, 'destroy']);
    });

    Route::post('districts/{id}/restore', [DistrictController::class, 'restore'])
        ->middleware('can:restore-regions');
});