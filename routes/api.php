<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NetworkLogApiController;
use App\Http\Middleware\VerifyApiKey;

Route::prefix('v1')->group(function () {
    // Open endpoint for live status updates on the dashboard
    Route::get('/live-status', [NetworkLogApiController::class, 'liveStatus']);
    Route::get('/mikrotik/resources', [NetworkLogApiController::class, 'mikrotikResources']);
    Route::get('/mikrotik/vlans', [NetworkLogApiController::class, 'mikrotikVlans']);

    // Secure endpoint for external logging agents to push connection checks
    Route::middleware(VerifyApiKey::class)->post('/network-log', [NetworkLogApiController::class, 'store']);
});

// Real-Time Speedtest Endpoints
Route::prefix('speedtest')->group(function () {
    Route::match(['GET', 'OPTIONS'], '/ping', [\App\Http\Controllers\SpeedtestController::class, 'ping']);
    Route::match(['GET', 'OPTIONS'], '/download', [\App\Http\Controllers\SpeedtestController::class, 'download']);
    Route::match(['POST', 'OPTIONS'], '/upload', [\App\Http\Controllers\SpeedtestController::class, 'upload']);
    Route::match(['GET', 'OPTIONS'], '/client-info', [\App\Http\Controllers\SpeedtestController::class, 'clientInfo']);
});

