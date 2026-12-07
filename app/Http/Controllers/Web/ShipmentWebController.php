<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\TransitionStatusRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Port;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\MaritimeRouteService;
use App\Services\NotificationService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ShipmentWebController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly TrackingService $trackingService,
        private readonly ExceptionService $exceptionService,
        private readonly EtaService $etaService,
        private readonly MaritimeRouteService $maritimeRouteService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $baseCountQuery = Shipment::query();
        if ($user->isCustomer()) {
            $baseCountQuery->where('customer_id', $user->id);
        }
        $totalAll = (clone $baseCountQuery)->count();
        $totalBenchmark = (clone $baseCountQuery)->where('id', '<=', 14)->count();
        $totalLive = (clone $baseCountQuery)->where('id', '>', 14)->count();

        $query = Shipment::query()
            ->with(['customer:id,name,company_name', 'carrier:id,code,name,mode', 'originLocation', 'destinationLocation', 'latestTrackingEvent'])
            ->withCount(['exceptions as open_exceptions_count' => static fn ($q) => $q->whereIn('status', ['OPEN', 'INVESTIGATING'])]);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($dataType = $request->query('data_type')) {
            if ($dataType === 'benchmark') {
                $query->where('id', '<=', 14);
            } elseif ($dataType === 'live') {
                $query->where('id', '>', 14);
            }
        }

        if ($mode = $request->query('mode')) {
            $query->whereHas('carrier', static fn ($c) => $c->where('mode', strtoupper($mode)));
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(static function ($sub) use ($search): void {
                $sub->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%")
                    ->orWhere('current_location_name', 'like', "%{$search}%")
                    ->orWhereHas('customer', static fn ($cq) => $cq->where('company_name', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"))
                    ->orWhereHas('carrier', static fn ($ca) => $ca->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('current_status', (string) $status);
        }

        if ($carrierId = $request->query('carrier_id')) {
            $query->where('carrier_id', (int) $carrierId);
        }

        if ($originId = $request->query('origin_id')) {
            $query->where('origin_location_id', (int) $originId);
        }

        if ($destId = $request->query('destination_id')) {
            $query->where('destination_location_id', (int) $destId);
        }

        if ($request->filled('delayed')) {
            $query->where('is_delayed', $request->query('delayed') === '1');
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

        $shipments = $query->orderBy($sortBy, $sortDir)->paginate(10)->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'carriers' => Carrier::query()->where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::query()->where('is_active', true)->orderBy('country_name')->orderBy('name')->get(),
            'statuses' => config('cargotrace.statuses'),
            'counts' => [
                'all' => $totalAll,
                'benchmark' => $totalBenchmark,
                'live' => $totalLive,
            ],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Shipment::class);

        return view('shipments.create', [
            'customers' => User::query()->where('role', User::ROLE_CUSTOMER)->where('is_active', true)->orderBy('company_name')->get(),
            'carriers' => Carrier::query()->where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::query()->where('is_active', true)->orderBy('country_name')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = $this->shipmentService->create($request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('status', "Shipment {$shipment->shipment_number} created successfully.");
    }

    public function show(Shipment $shipment): View
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'creator',
            'carrier',
            'originLocation',
            'destinationLocation',
            'currentLocation',
            'items',
            'trackingEvents.location',
            'trackingEvents.recorder',
            'exceptions.reporter',
            'exceptions.resolver',
        ]);

        $etaEvaluation = $this->etaService->evaluate($shipment);
        $waypoints = $this->maritimeRouteService->buildRouteWaypoints($shipment);
        $allowedNext = config('cargotrace.lifecycle_transitions')[$shipment->current_status] ?? [];

        return view('shipments.show', [
            'shipment' => $shipment,
            'etaEvaluation' => $etaEvaluation,
            'waypoints' => $waypoints,
            'allowedNextStatuses' => $allowedNext,
            'locations' => Location::query()->where('is_active', true)->orderBy('country_name')->orderBy('name')->get(),
            'carriers' => Carrier::query()->where('is_active', true)->orderBy('name')->get(),
            'exceptionTypes' => config('cargotrace.exception_types'),
        ]);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('update', $shipment);

        $this->shipmentService->update($shipment, $request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('status', "Shipment {$shipment->shipment_number} updated and ETA rules recalculated.");
    }

    public function destroy(Request $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('delete', $shipment);

        $number = $shipment->shipment_number;
        $this->shipmentService->delete($shipment, $request->user());

        return redirect()
            ->route('shipments.index')
            ->with('status', "Shipment {$number} archived.");
    }

    public function transitionStatus(TransitionStatusRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('update', $shipment);

        $data = $request->validated();
        $updated = $this->shipmentService->transitionStatus($shipment, $data['status'], $request->user(), $data);

        return redirect()
            ->route('shipments.show', $updated)
            ->with('status', "Lifecycle transitioned to {$updated->current_status}.");
    }

    public function storeTracking(StoreTrackingEventRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('appendTracking', $shipment);

        $this->trackingService->appendEvent($shipment, $request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('status', 'Chronological tracking event appended.');
    }

    public function storeException(StoreExceptionRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('manageExceptions', $shipment);

        $this->exceptionService->create($shipment, $request->validated(), $request->user());

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('status', 'Exception alert recorded and logged to timeline.');
    }

    public function updateException(UpdateExceptionRequest $request, ShipmentException $exception): RedirectResponse
    {
        $this->authorize('manageExceptions', $exception->shipment);

        $updated = $this->exceptionService->updateStatus($exception, $request->validated(), $request->user());

        return back()->with('status', "Exception #{$updated->id} updated to {$updated->status}.");
    }

    public function trackingHistory(Request $request): View
    {
        $user = $request->user();
        $query = TrackingEvent::query()
            ->with(['shipment:id,shipment_number,customer_id,current_status', 'location', 'recorder:id,name,role'])
            ->latest('event_time')
            ->latest('id');

        if ($user->isCustomer()) {
            $query->whereHas('shipment', static fn ($q) => $q->where('customer_id', $user->id));
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(static function ($sub) use ($search): void {
                $sub->where('location_name', 'like', "%{$search}%")
                    ->orWhere('vehicle_info', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('shipment', static fn ($sq) => $sq->where('shipment_number', 'like', "%{$search}%"));
            });
        }

        if ($mode = $request->query('mode')) {
            $query->where('transport_mode', (string) $mode);
        }

        return view('shipments.tracking-history', [
            'events' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function routeMap(Request $request): View
    {
        $user = $request->user();
        $query = Shipment::query()
            ->with(['originLocation', 'destinationLocation', 'currentLocation', 'carrier', 'customer', 'trackingEvents'])
            ->latest('updated_at');

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query->limit(25)->get();

        $mapRoutes = $shipments->map(fn (Shipment $s): array => [
            'id' => $s->id,
            'shipment_number' => $s->shipment_number,
            'status' => $s->current_status,
            'is_delayed' => $s->is_delayed,
            'delay_hours' => $s->delay_hours,
            'carrier' => $s->carrier?->name,
            'carrier_mode' => $s->carrier?->mode ?? 'SEA',
            'cargo_type' => $s->cargo_type,
            'customer' => $s->customer?->company_name ?? $s->customer?->name,
            'origin' => $s->originLocation?->name ?? $s->originLocation?->city ?? 'Origin',
            'destination' => $s->destinationLocation?->name ?? $s->destinationLocation?->city ?? 'Destination',
            'current_location' => $s->current_location_name,
            'expected_arrival' => $s->expected_arrival?->format('d M Y H:i'),
            'estimated_arrival' => $s->estimated_arrival?->format('d M Y H:i'),
            'is_demo_benchmark' => ($s->id <= 14),
            'waypoints' => $this->maritimeRouteService->buildRouteWaypoints($s),
            'events' => $s->trackingEvents->map(static fn (TrackingEvent $ev): array => [
                'lat' => $ev->latitude,
                'lng' => $ev->longitude,
                'location' => $ev->location_name,
                'status' => $ev->status_snapshot,
                'mode' => $ev->transport_mode ?? 'SEA',
                'vehicle' => $ev->vehicle_info,
                'time' => $ev->event_time?->format('Y-m-d H:i'),
                'is_exception' => $ev->is_exception,
            ])->values(),
        ])->values();

        $ports = Port::query()->where('is_strategic_hub', true)->get();

        return view('shipments.map', [
            'shipments' => $shipments,
            'mapRoutes' => $mapRoutes,
            'strategicPorts' => $ports,
        ]);
    }

    public function exceptionsIndex(Request $request): View
    {
        $user = $request->user();
        $query = ShipmentException::query()
            ->with(['shipment.customer', 'reporter', 'resolver'])
            ->latest('detected_at');

        if ($user->isCustomer()) {
            $query->whereHas('shipment', static fn ($q) => $q->where('customer_id', $user->id));
        }

        if ($status = $request->query('status')) {
            $query->where('status', (string) $status);
        }

        if ($type = $request->query('type')) {
            $query->where('exception_type', (string) $type);
        }

        return view('shipments.exceptions', [
            'exceptions' => $query->paginate(15)->withQueryString(),
            'exceptionTypes' => config('cargotrace.exception_types'),
        ]);
    }

    /**
     * Customer online cargo booking request + simulated confirmation email to Customer & Fizd Company Ops.
     */
    public function storeBookingRequest(
        Request $request,
        NotificationService $notificationService,
        AuditLogService $auditLogService,
    ): RedirectResponse {
        $validated = $request->validate([
            'cargo_type' => ['required', 'string', 'max:180'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => ['required', 'exists:locations,id', 'different:origin_location_id'],
            'preferred_mode' => ['required', 'in:SEA,AIR,LAND'],
            'weight_kg' => ['required', 'numeric', 'min:1', 'max:5000000'],
            'contact_email' => ['required', 'email', 'max:180'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $origin = Location::query()->findOrFail($validated['origin_location_id']);
        $destination = Location::query()->findOrFail($validated['destination_location_id']);
        $bookingRef = 'REQ-'.now()->format('Y').'-'.str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        $modeLabel = match ($validated['preferred_mode']) {
            'AIR' => 'Pesawat Kargo (Air Freight)',
            'LAND' => 'Truk Darat (Land Freight)',
            default => 'Kapal Kontainer (Sea Freight)',
        };

        $companyName = $user->company_name ?? $user->name;
        $emailSubject = "[FizdTrack Booking #{$bookingRef}] Konfirmasi Pesanan Kargo — {$companyName}";
        $emailBody = "Halo {$user->name} ({$companyName}),\n\n"
            ."Permintaan pemesanan kargo Anda telah diterima oleh tim operasional Fizd Company.\n\n"
            ."Rincian Pesanan:\n"
            ."- Kode Referensi: {$bookingRef}\n"
            ."- Jenis Muatan: {$validated['cargo_type']}\n"
            ."- Rute: {$origin->name} ({$origin->code}) -> {$destination->name} ({$destination->code})\n"
            ."- Moda Pilihan: {$modeLabel}\n"
            ."- Estimasi Berat: ".number_format((float) $validated['weight_kg'], 0)." kg\n"
            ."- Catatan: ".($validated['notes'] ?: '-') ."\n\n"
            ."Tim Staff / Operator Fizd Company akan segera memverifikasi dokumen dan menerbitkan Nomor Resi (CT-2026-xxxx) ke akun Anda.\n\n"
            ."Salam,\nND. Fizd — Fizd Company (FizdTrack)";

        try {
            Mail::raw($emailBody, static function ($message) use ($validated, $emailSubject): void {
                $message->to($validated['contact_email'])
                    ->cc('operator@cargotrace.id')
                    ->subject($emailSubject);
            });
        } catch (Throwable) {
            // Simulation continues cleanly even if external SMTP is unconfigured
        }

        // Notify Customer (in-app)
        $notificationService->notifyUser(
            user: $user,
            type: 'BOOKING_CONFIRMATION',
            title: "Email Konfirmasi Terkirim ({$bookingRef})",
            message: "Pesanan {$validated['cargo_type']} ({$origin->code} → {$destination->code}) telah dikirim ke {$validated['contact_email']} & tim Fizd Company.",
            severity: 'INFO',
            actionUrl: route('shipments.index'),
        );

        // Notify Admin & Operators with pre-filled Create Shipment link
        $staffActionUrl = route('shipments.create', [
            'customer_id' => $user->id,
            'cargo_type' => $validated['cargo_type'],
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'weight_kg' => $validated['weight_kg'],
        ]);

        User::query()
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])
            ->where('is_active', true)
            ->get()
            ->each(static function (User $staff) use ($notificationService, $bookingRef, $companyName, $validated, $origin, $destination, $staffActionUrl): void {
                $notificationService->notifyUser(
                    user: $staff,
                    type: 'BOOKING_REQUEST',
                    title: "Pesanan Baru {$bookingRef} — {$companyName}",
                    message: "Via Web & Email ({$validated['contact_email']}): {$validated['cargo_type']}, {$origin->code} → {$destination->code}, ".number_format((float) $validated['weight_kg'], 0).' kg.',
                    severity: 'INFO',
                    actionUrl: $staffActionUrl,
                );
            });

        $auditLogService->record(
            actor: $user,
            action: 'BOOKING_REQUESTED',
            entityType: 'BookingRequest',
            entityId: null,
            newValues: [
                'booking_ref' => $bookingRef,
                'contact_email' => $validated['contact_email'],
                'cargo_type' => $validated['cargo_type'],
                'route' => "{$origin->code} -> {$destination->code}",
            ],
            description: "Customer requested cargo booking {$bookingRef} via web & email simulation.",
        );

        return back()->with('booking_email_preview', [
            'ref' => $bookingRef,
            'from' => 'noreply@fizdtrack.local (Fizd Company)',
            'to' => $validated['contact_email'],
            'cc' => 'operator@cargotrace.id (Staff Fizd Company)',
            'subject' => $emailSubject,
            'body' => $emailBody,
            'sent_at' => now()->timezone('Asia/Jakarta')->format('d M Y, H:i:s').' WIB',
        ]);
    }
}
