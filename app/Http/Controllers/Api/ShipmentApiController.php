<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\TransitionStatusRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\MaritimeRouteService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentApiController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly TrackingService $trackingService,
        private readonly ExceptionService $exceptionService,
        private readonly EtaService $etaService,
        private readonly MaritimeRouteService $maritimeRouteService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Shipment::class);

        $user = $request->user();
        $query = Shipment::query()
            ->with(['customer:id,name,email,company_name', 'carrier:id,code,name,mode', 'originLocation', 'destinationLocation', 'currentLocation'])
            ->withCount(['exceptions as open_exceptions_count' => static fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING'])]);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(static function ($sub) use ($search): void {
                $sub->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhere('current_location_name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('current_status', strtoupper((string) $status));
        }

        if ($carrierId = $request->query('carrier_id')) {
            $query->where('carrier_id', (int) $carrierId);
        }

        if ($originId = $request->query('origin_id')) {
            $query->where('origin_location_id', (int) $originId);
        }

        if ($destinationId = $request->query('destination_id')) {
            $query->where('destination_location_id', (int) $destinationId);
        }

        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', filter_var($request->query('is_delayed'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('expected_arrival', '>=', (string) $dateFrom);
        }

        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('expected_arrival', '<=', (string) $dateTo);
        }

        $allowedSorts = ['created_at', 'shipment_number', 'expected_arrival', 'estimated_arrival', 'delay_hours', 'current_status'];
        $sortBy = in_array($request->query('sort_by'), $allowedSorts, true) ? (string) $request->query('sort_by') : 'created_at';
        $sortDir = strtolower((string) $request->query('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $perPage = min(50, max(5, (int) $request->query('per_page', 10)));

        $paginator = $query->orderBy($sortBy, $sortDir)->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ], 200);
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = $this->shipmentService->create($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment created successfully.',
            'data' => $shipment,
        ], 201);
    }

    public function show(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer:id,name,email,company_name',
            'carrier',
            'originLocation',
            'destinationLocation',
            'currentLocation',
            'items',
            'trackingEvents.location',
            'exceptions.reporter:id,name',
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'shipment' => $shipment,
                'eta_evaluation' => $this->etaService->evaluate($shipment),
                'maritime_route' => $this->maritimeRouteService->buildRouteWaypoints($shipment),
            ],
        ], 200);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('update', $shipment);

        $updated = $this->shipmentService->update($shipment, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated successfully.',
            'data' => $updated,
        ], 200);
    }

    public function destroy(Request $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('delete', $shipment);

        $this->shipmentService->delete($shipment, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ], 200);
    }

    public function transitionStatus(TransitionStatusRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('update', $shipment);

        $validated = $request->validated();
        $updated = $this->shipmentService->transitionStatus(
            $shipment,
            $validated['status'],
            $request->user(),
            $validated,
        );

        return response()->json([
            'success' => true,
            'message' => "Shipment transitioned to {$updated->current_status}.",
            'data' => $updated,
        ], 200);
    }

    public function tracking(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        $shipment->load(['originLocation', 'destinationLocation', 'currentLocation', 'trackingEvents.location', 'trackingEvents.recorder:id,name,role']);

        return response()->json([
            'success' => true,
            'data' => [
                'shipment_id' => $shipment->id,
                'shipment_number' => $shipment->shipment_number,
                'current_status' => $shipment->current_status,
                'current_location' => $shipment->current_location_name,
                'events' => $shipment->trackingEvents,
                'maritime_route' => $this->maritimeRouteService->buildRouteWaypoints($shipment),
            ],
        ], 200);
    }

    public function storeTracking(StoreTrackingEventRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('appendTracking', $shipment);

        $event = $this->trackingService->appendEvent($shipment, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Tracking event appended successfully.',
            'data' => $event,
        ], 201);
    }

    public function exceptions(Shipment $shipment): JsonResponse
    {
        $this->authorize('view', $shipment);

        return response()->json([
            'success' => true,
            'data' => $shipment->exceptions()->with(['reporter:id,name', 'resolver:id,name'])->get(),
        ], 200);
    }

    public function storeException(StoreExceptionRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('manageExceptions', $shipment);

        $exception = $this->exceptionService->create($shipment, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment exception recorded.',
            'data' => $exception,
        ], 201);
    }

    public function updateException(UpdateExceptionRequest $request, ShipmentException $exception): JsonResponse
    {
        $this->authorize('manageExceptions', $exception->shipment);

        $updated = $this->exceptionService->updateStatus($exception, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Exception status updated.',
            'data' => $updated,
        ], 200);
    }
}
