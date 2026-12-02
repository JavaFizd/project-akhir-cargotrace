<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Web\ChatbotController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ResourceAdminController;
use App\Http\Controllers\Web\RiskIntelligenceController;
use App\Http\Controllers\Web\ShipmentWebController;
use Illuminate\Support\Facades\Route;

// Public Authentication & Localization
Route::get('/', [WebAuthController::class, 'showLogin'])->name('home');
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/locale/{lang}', [WebAuthController::class, 'switchLocale'])->name('locale.switch');

// Authenticated Portal Routes
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live-pulse', [DashboardController::class, 'livePulse'])->name('dashboard.live-pulse');
    Route::post('/api/chatbot/message', [ChatbotController::class, 'sendMessage'])->name('chatbot.message');

    // Shipments & Tracking
    Route::get('/shipments', [ShipmentWebController::class, 'index'])->name('shipments.index');
    Route::post('/booking-requests', [ShipmentWebController::class, 'storeBookingRequest'])->name('booking-requests.store');

    Route::middleware('role:ADMIN,OPERATOR')->group(function (): void {
        Route::get('/shipments/create', [ShipmentWebController::class, 'create'])->name('shipments.create');
        Route::post('/shipments', [ShipmentWebController::class, 'store'])->name('shipments.store');
        Route::put('/shipments/{shipment}', [ShipmentWebController::class, 'update'])->name('shipments.update');
        Route::delete('/shipments/{shipment}', [ShipmentWebController::class, 'destroy'])->name('shipments.destroy');
        Route::post('/shipments/{shipment}/status', [ShipmentWebController::class, 'transitionStatus'])->name('shipments.status');
        Route::post('/shipments/{shipment}/tracking', [ShipmentWebController::class, 'storeTracking'])->name('shipments.tracking.store');
        Route::post('/shipments/{shipment}/exceptions', [ShipmentWebController::class, 'storeException'])->name('shipments.exceptions.store');
        Route::patch('/exceptions/{exception}', [ShipmentWebController::class, 'updateException'])->name('exceptions.update');
    });

    Route::get('/shipments/{shipment}', [ShipmentWebController::class, 'show'])->name('shipments.show');
    Route::get('/tracking-history', [ShipmentWebController::class, 'trackingHistory'])->name('tracking.history');
    Route::get('/route-map', [ShipmentWebController::class, 'routeMap'])->name('shipments.map');
    Route::get('/exceptions', [ShipmentWebController::class, 'exceptionsIndex'])->name('exceptions.index');

    // Global Supply Chain Risk Intelligence (PDF 2)
    Route::prefix('intelligence')->name('intelligence.')->group(function (): void {
        Route::get('/countries', [RiskIntelligenceController::class, 'countries'])->name('countries');
        Route::get('/compare', [RiskIntelligenceController::class, 'compare'])->name('compare');
        Route::get('/weather', [RiskIntelligenceController::class, 'weatherAndPorts'])->name('weather');
        Route::get('/ports/{port}/berthing', [RiskIntelligenceController::class, 'portBerthing'])->name('ports.berthing');
        Route::get('/analytics', [RiskIntelligenceController::class, 'analytics'])->name('analytics');
        Route::get('/news', [RiskIntelligenceController::class, 'news'])->name('news');
        Route::get('/watchlist', [RiskIntelligenceController::class, 'watchlist'])->name('watchlist');
        Route::post('/watchlist', [RiskIntelligenceController::class, 'storeWatchlist'])->name('watchlist.store');
        Route::delete('/watchlist/{watchlist}', [RiskIntelligenceController::class, 'destroyWatchlist'])->name('watchlist.destroy');
    });

    // Carriers, Locations & Notifications
    Route::get('/carriers', [ResourceAdminController::class, 'carriers'])->name('carriers.index');
    Route::get('/locations', [ResourceAdminController::class, 'locations'])->name('locations.index');
    Route::get('/notifications', [ResourceAdminController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [ResourceAdminController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [ResourceAdminController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // Strictly Administrator-Only Management Routes
    Route::middleware('role:ADMIN')->group(function (): void {
        Route::post('/carriers', [ResourceAdminController::class, 'storeCarrier'])->name('carriers.store');
        Route::post('/locations', [ResourceAdminController::class, 'storeLocation'])->name('locations.store');
        Route::post('/ports', [ResourceAdminController::class, 'storePort'])->name('ports.store');

        Route::get('/admin/users', [ResourceAdminController::class, 'users'])->name('admin.users');
        Route::post('/admin/users', [ResourceAdminController::class, 'storeUser'])->name('admin.users.store');
        Route::put('/admin/users/{user}', [ResourceAdminController::class, 'updateUser'])->name('admin.users.update');

        Route::get('/admin/settings', [ResourceAdminController::class, 'settings'])->name('admin.settings');
        Route::post('/admin/settings', [ResourceAdminController::class, 'updateSettings'])->name('admin.settings.update');
        Route::post('/admin/lexicon', [ResourceAdminController::class, 'storeLexiconWord'])->name('admin.lexicon.store');
        Route::delete('/admin/lexicon/{polarity}/{id}', [ResourceAdminController::class, 'destroyLexiconWord'])->name('admin.lexicon.destroy');
        Route::post('/admin/articles', [ResourceAdminController::class, 'storeArticle'])->name('admin.articles.store');

        Route::get('/admin/audit-logs', [ResourceAdminController::class, 'auditLogs'])->name('admin.audit-logs');
    });
});
