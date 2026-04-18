<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FingerprintController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Biometric API Endpoint
Route::post('/fingerprint/scan', [FingerprintController::class, 'scan']);
