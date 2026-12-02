<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Port;
use App\Services\LiveTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly LiveTelemetryService $liveTelemetryService,
    ) {}

    public function index(Request $request): View
    {
        $payload = $this->liveTelemetryService->buildLivePulsePayload(
            user: $request->user(),
            allowExternalSync: false,
            forceExternalSync: false,
        );

        $mapPorts = Port::query()
            ->where('is_active', true)
            ->orderByDesc('is_strategic_hub')
            ->get(['id', 'unlocode', 'name', 'country_code', 'country_name', 'region', 'harbor_size', 'latitude', 'longitude', 'timezone', 'congestion_level', 'is_strategic_hub']);

        return view('dashboard.index', [
            'metrics' => $payload['metrics'],
            'recentShipments' => $payload['recent_shipments'],
            'mapShipments' => $payload['map_shipments'],
            'countries' => $payload['countries'],
            'mapWeatherCountries' => $payload['map_weather_countries'],
            'mapPorts' => $mapPorts,
            'bookingLocations' => Location::query()->orderBy('country_code')->orderBy('name')->get(['id', 'code', 'name', 'city', 'country_name', 'type']),
            'openExceptions' => $payload['open_exceptions'],
            'rates' => $payload['rates'],
            'tickerItems' => $payload['ticker_items'],
            'syncMeta' => $payload['sync_meta'],
        ]);
    }

    public function livePulse(Request $request): JsonResponse
    {
        $force = $request->boolean('force');
        $sync = $request->boolean('sync') || $force;

        $payload = $this->liveTelemetryService->buildLivePulsePayload(
            user: $request->user(),
            allowExternalSync: $sync,
            forceExternalSync: $force,
        );

        return response()->json([
            'success' => true,
            'data' => [
                'metrics' => $payload['metrics'],
                'unread_notifications' => $payload['unread_notifications'],
                'fx_strip' => $payload['fx_strip'],
                'map_shipments' => $payload['map_shipments'],
                'map_weather_countries' => $payload['map_weather_countries'],
                'ticker_items' => $payload['ticker_items'],
                'sync_meta' => $payload['sync_meta'],
            ],
        ], 200);
    }
}
