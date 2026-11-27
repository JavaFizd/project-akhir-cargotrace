<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterDataApiController;
use App\Http\Controllers\Api\RiskIntelligenceApiController;
use App\Http\Controllers\Api\ShipmentApiController;
use Illuminate\Support\Facades\Route;

// Public Sanctum Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Sanctum API Endpoints
Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/dashboard/summary', [MasterDataApiController::class, 'dashboardSummary']);
    Route::get('/live-feed', [MasterDataApiController::class, 'liveFeed']);

    // Shipments, Tracking Events & Exceptions
    Route::get('/shipments', [ShipmentApiController::class, 'index']);
    Route::post('/shipments', [ShipmentApiController::class, 'store']);
    Route::get('/shipments/{shipment}', [ShipmentApiController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentApiController::class, 'update']);
    Route::delete('/shipments/{shipment}', [ShipmentApiController::class, 'destroy']);
    Route::patch('/shipments/{shipment}/status', [ShipmentApiController::class, 'transitionStatus']);

    Route::get('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'tracking']);
    Route::post('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'storeTracking']);

    Route::get('/shipments/{shipment}/exceptions', [ShipmentApiController::class, 'exceptions']);
    Route::post('/shipments/{shipment}/exceptions', [ShipmentApiController::class, 'storeException']);
    Route::patch('/exceptions/{exception}', [ShipmentApiController::class, 'updateException']);

    // Carriers, Locations & Notifications
    Route::get('/carriers', [MasterDataApiController::class, 'carriers']);
    Route::post('/carriers', [MasterDataApiController::class, 'storeCarrier'])->middleware('role:ADMIN');
    Route::put('/carriers/{carrier}', [MasterDataApiController::class, 'updateCarrier'])->middleware('role:ADMIN');

    Route::get('/locations', [MasterDataApiController::class, 'locations']);
    Route::post('/locations', [MasterDataApiController::class, 'storeLocation'])->middleware('role:ADMIN');

    Route::get('/notifications', [MasterDataApiController::class, 'notifications']);
    Route::patch('/notifications/{notification}/read', [MasterDataApiController::class, 'markNotificationRead']);

    // Admin Audit Trail
    Route::get('/admin/audit-logs', [MasterDataApiController::class, 'auditLogs'])->middleware('role:ADMIN');

    // Global Supply Chain Risk Intelligence (PDF 2)
    Route::get('/countries', [RiskIntelligenceApiController::class, 'countries']);
    Route::get('/countries/compare', [RiskIntelligenceApiController::class, 'compareCountries']);
    Route::get('/countries/{iso2}', [RiskIntelligenceApiController::class, 'countryDetail']);

    Route::get('/risk', [RiskIntelligenceApiController::class, 'riskIndex']);
    Route::post('/risk/recalculate/{iso2}', [RiskIntelligenceApiController::class, 'recalculateRisk'])->middleware('role:ADMIN,OPERATOR');

    Route::get('/ports', [RiskIntelligenceApiController::class, 'ports']);
    Route::post('/ports', [RiskIntelligenceApiController::class, 'storePort'])->middleware('role:ADMIN');

    Route::get('/weather', [RiskIntelligenceApiController::class, 'weather']);
    Route::get('/currency', [RiskIntelligenceApiController::class, 'currency']);
    Route::get('/news', [RiskIntelligenceApiController::class, 'news']);
    Route::post('/news/analyze', [RiskIntelligenceApiController::class, 'analyzeSentiment']);

    Route::get('/watchlists', [RiskIntelligenceApiController::class, 'watchlists']);
    Route::post('/watchlists', [RiskIntelligenceApiController::class, 'storeWatchlist']);
    Route::delete('/watchlists/{watchlist}', [RiskIntelligenceApiController::class, 'destroyWatchlist']);

    Route::get('/articles', [RiskIntelligenceApiController::class, 'articles']);
    Route::post('/articles', [RiskIntelligenceApiController::class, 'storeArticle'])->middleware('role:ADMIN');
});
