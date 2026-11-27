<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Http\Requests\StoreLocationRequest;
use App\Models\AppNotification;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Services\AuditLogService;
use App\Services\DashboardMetricsService;
use App\Services\LiveTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterDataApiController extends Controller
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
        private readonly AuditLogService $auditLogService,
        private readonly LiveTelemetryService $liveTelemetryService,
    ) {}

    public function dashboardSummary(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->metricsService->getOverviewMetrics($request->user()),
        ], 200);
    }

    public function liveFeed(Request $request): JsonResponse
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
                'ticker_items' => $payload['ticker_items'],
                'sync_meta' => $payload['sync_meta'],
            ],
        ], 200);
    }

    public function carriers(Request $request): JsonResponse
    {
        $query = Carrier::query()->orderBy('name');

        if ($mode = $request->query('mode')) {
            $query->where('mode', strtoupper((string) $mode));
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ], 200);
    }

    public function storeCarrier(StoreCarrierRequest $request): JsonResponse
    {
        $carrier = Carrier::query()->create($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'CARRIER_CREATED',
            entityType: 'Carrier',
            entityId: $carrier->id,
            description: "Created carrier {$carrier->code} ({$carrier->name}).",
            newValues: $carrier->toArray(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Carrier created.',
            'data' => $carrier,
        ], 201);
    }

    public function updateCarrier(StoreCarrierRequest $request, Carrier $carrier): JsonResponse
    {
        $old = $carrier->toArray();
        $carrier->update($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'CARRIER_UPDATED',
            entityType: 'Carrier',
            entityId: $carrier->id,
            description: "Updated carrier {$carrier->code}.",
            oldValues: $old,
            newValues: $carrier->fresh()->toArray(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Carrier updated.',
            'data' => $carrier->fresh(),
        ], 200);
    }

    public function locations(Request $request): JsonResponse
    {
        $query = Location::query()->orderBy('country_name')->orderBy('name');

        if ($type = $request->query('type')) {
            $query->where('type', strtoupper((string) $type));
        }

        if ($country = $request->query('country_code')) {
            $query->where('country_code', strtoupper((string) $country));
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ], 200);
    }

    public function storeLocation(StoreLocationRequest $request): JsonResponse
    {
        $location = Location::query()->create($request->validated());

        $this->auditLogService->record(
            actor: $request->user(),
            action: 'LOCATION_CREATED',
            entityType: 'Location',
            entityId: $location->id,
            description: "Created location {$location->code} ({$location->name}).",
            newValues: $location->toArray(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Location created.',
            'data' => $location,
        ], 201);
    }

    public function notifications(Request $request): JsonResponse
    {
        $notifications = $request->user()
            ->appNotifications()
            ->limit(30)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notifications,
            'meta' => [
                'unread_count' => $notifications->whereNull('read_at')->count(),
            ],
        ], 200);
    }

    public function markNotificationRead(Request $request, AppNotification $notification): JsonResponse
    {
        if ((int) $notification->user_id !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Cannot modify another user notification.',
            ], 403);
        }

        $notification->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'data' => $notification,
        ], 200);
    }

    public function auditLogs(Request $request): JsonResponse
    {
        $logs = AuditLog::query()
            ->latest('created_at')
            ->paginate(min(50, max(10, (int) $request->query('per_page', 20))));

        return response()->json([
            'success' => true,
            'data' => $logs->items(),
            'meta' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'total' => $logs->total(),
            ],
        ], 200);
    }
}
