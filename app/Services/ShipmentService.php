<?php

namespace App\Services;

use App\Exceptions\DomainRuleException;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditLogService $auditLogService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($data, $actor): Shipment {
            $origin = Location::query()->findOrFail($data['origin_location_id']);
            $destination = Location::query()->findOrFail($data['destination_location_id']);

            if ($origin->id === $destination->id) {
                throw new DomainRuleException(
                    'Origin and destination locations cannot be the same.',
                    422,
                    ['destination_location_id' => ['Origin and destination locations must be different.']],
                );
            }

            $shipment = new Shipment();
            $shipment->fill([
                'shipment_number' => $data['shipment_number'] ?? $this->generateShipmentNumber(),
                'reference_number' => $data['reference_number'] ?? ('REF-'.strtoupper(Str::random(6))),
                'customer_id' => $data['customer_id'],
                'created_by' => $actor->id,
                'carrier_id' => $data['carrier_id'],
                'origin_location_id' => $origin->id,
                'destination_location_id' => $destination->id,
                'current_location_id' => $origin->id,
                'current_location_name' => $origin->name,
                'cargo_type' => $data['cargo_type'],
                'cargo_description' => $data['cargo_description'] ?? null,
                'incoterms' => $data['incoterms'] ?? 'CIF',
                'weight_kg' => $data['weight_kg'] ?? 0,
                'volume_cbm' => $data['volume_cbm'] ?? 0,
                'declared_value_usd' => $data['declared_value_usd'] ?? 0,
                'currency_code' => $data['currency_code'] ?? 'USD',
                'current_status' => Shipment::STATUS_CREATED,
                'expected_departure' => $data['expected_departure'],
                'expected_arrival' => $data['expected_arrival'],
                'estimated_arrival' => $data['estimated_arrival'] ?? $data['expected_arrival'],
                'delay_threshold_hours' => $data['delay_threshold_hours'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->etaService->syncShipmentDelayState($shipment);
            $shipment->save();

            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $shipment->items()->create([
                        'sku' => $item['sku'] ?? null,
                        'name' => $item['name'],
                        'hs_code' => $item['hs_code'] ?? null,
                        'category' => $item['category'] ?? $shipment->cargo_type,
                        'quantity' => $item['quantity'] ?? 1,
                        'unit' => $item['unit'] ?? 'PCS',
                        'weight_kg' => $item['weight_kg'] ?? 0,
                        'volume_cbm' => $item['volume_cbm'] ?? 0,
                        'unit_value_usd' => $item['unit_value_usd'] ?? 0,
                    ]);
                }
            }

            TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'location_id' => $origin->id,
                'location_name' => $origin->name,
                'event_type' => 'STATUS_UPDATE',
                'status_snapshot' => Shipment::STATUS_CREATED,
                'transport_mode' => $data['initial_transport_mode'] ?? 'LAND',
                'vehicle_info' => $data['initial_vehicle_info'] ?? 'Origin Dispatch Order',
                'latitude' => $origin->latitude,
                'longitude' => $origin->longitude,
                'description' => "Shipment {$shipment->shipment_number} registered at {$origin->name} ({$origin->city}, {$origin->country_name}).",
                'is_exception' => false,
                'recorded_by' => $actor->id,
                'event_time' => now(),
            ]);

            $this->auditLogService->record(
                actor: $actor,
                action: 'SHIPMENT_CREATED',
                entityType: 'Shipment',
                entityId: $shipment->id,
                description: "Created shipment {$shipment->shipment_number} from {$origin->code} to {$destination->code}.",
                newValues: $shipment->only(['shipment_number', 'current_status', 'carrier_id', 'expected_arrival', 'estimated_arrival']),
            );

            $this->notificationService->notifyUser(
                user: $shipment->customer_id,
                type: 'SHIPMENT_CREATED',
                title: "New Shipment {$shipment->shipment_number}",
                message: "Your shipment from {$origin->city} to {$destination->city} has been created.",
                severity: 'INFO',
                shipment: $shipment,
            );

            return $shipment->load(['customer', 'carrier', 'originLocation', 'destinationLocation', 'currentLocation', 'items']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Shipment $shipment, array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $actor): Shipment {
            $oldSnapshot = $shipment->only([
                'carrier_id',
                'origin_location_id',
                'destination_location_id',
                'expected_departure',
                'expected_arrival',
                'estimated_arrival',
                'actual_arrival',
                'current_status',
                'delay_threshold_hours',
            ]);

            if (isset($data['current_status']) && $data['current_status'] !== $shipment->current_status) {
                $this->assertValidTransition($shipment->current_status, $data['current_status']);
            }

            $originId = $data['origin_location_id'] ?? $shipment->origin_location_id;
            $destinationId = $data['destination_location_id'] ?? $shipment->destination_location_id;

            if ((int) $originId === (int) $destinationId) {
                throw new DomainRuleException(
                    'Origin and destination locations cannot be the same.',
                    422,
                    ['destination_location_id' => ['Origin and destination locations must be different.']],
                );
            }

            $fillableData = collect($data)->except(['current_status', 'shipment_number'])->toArray();
            $shipment->fill($fillableData);

            if (isset($data['current_status']) && $data['current_status'] !== $shipment->current_status) {
                $shipment->current_status = $data['current_status'];

                if ($shipment->current_status === Shipment::STATUS_IN_TRANSIT && $shipment->actual_departure === null) {
                    $shipment->actual_departure = now();
                }

                if ($shipment->current_status === Shipment::STATUS_DELIVERED && $shipment->actual_arrival === null) {
                    $shipment->actual_arrival = now();
                }
            }

            $wasDelayed = $shipment->is_delayed;
            $this->etaService->syncShipmentDelayState($shipment);
            $shipment->save();

            $this->auditLogService->record(
                actor: $actor,
                action: 'SHIPMENT_UPDATED',
                entityType: 'Shipment',
                entityId: $shipment->id,
                description: "Updated shipment {$shipment->shipment_number}.",
                oldValues: $oldSnapshot,
                newValues: $shipment->only(array_keys($oldSnapshot)),
            );

            if (! $wasDelayed && $shipment->is_delayed) {
                $this->notificationService->notifyShipmentStakeholders(
                    shipment: $shipment,
                    type: 'DELAY_DETECTED',
                    title: "Delay Detected: {$shipment->shipment_number}",
                    message: $shipment->delay_reason ?? 'Shipment ETA exceeds expected arrival.',
                    severity: $shipment->delay_severity === 'HIGH' ? 'CRITICAL' : 'WARNING',
                    excludeUserId: $actor->id,
                );
            }

            return $shipment->fresh(['customer', 'carrier', 'originLocation', 'destinationLocation', 'currentLocation', 'items']);
        });
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    public function transitionStatus(Shipment $shipment, string $newStatus, User $actor, array $meta = []): Shipment
    {
        return DB::transaction(function () use ($shipment, $newStatus, $actor, $meta): Shipment {
            $oldStatus = $shipment->current_status;
            $this->assertValidTransition($oldStatus, $newStatus);

            $shipment->current_status = $newStatus;

            if ($newStatus === Shipment::STATUS_IN_TRANSIT && $shipment->actual_departure === null) {
                $shipment->actual_departure = $meta['event_time'] ?? now();
            }

            if ($newStatus === Shipment::STATUS_DELIVERED) {
                $shipment->actual_arrival = $meta['actual_arrival'] ?? ($meta['event_time'] ?? now());
                $shipment->current_location_id = $shipment->destination_location_id;
                $shipment->loadMissing('destinationLocation');
                $shipment->current_location_name = $shipment->destinationLocation?->name ?? $shipment->current_location_name;
            }

            if (! empty($meta['estimated_arrival'])) {
                $shipment->estimated_arrival = $meta['estimated_arrival'];
            }

            $this->etaService->syncShipmentDelayState($shipment);
            $shipment->save();

            $location = ! empty($meta['location_id'])
                ? Location::query()->find($meta['location_id'])
                : ($newStatus === Shipment::STATUS_DELIVERED ? $shipment->destinationLocation : $shipment->currentLocation);

            TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'location_id' => $location?->id,
                'location_name' => $meta['location_name'] ?? $location?->name ?? $shipment->current_location_name ?? 'Transit Hub',
                'event_type' => $newStatus === Shipment::STATUS_DELIVERED ? 'DELIVERY' : 'STATUS_UPDATE',
                'status_snapshot' => $newStatus,
                'transport_mode' => $meta['transport_mode'] ?? ($newStatus === Shipment::STATUS_IN_TRANSIT ? 'SEA' : 'LAND'),
                'vehicle_info' => $meta['vehicle_info'] ?? null,
                'latitude' => $meta['latitude'] ?? $location?->latitude,
                'longitude' => $meta['longitude'] ?? $location?->longitude,
                'description' => $meta['description'] ?? "Lifecycle transitioned from {$oldStatus} to {$newStatus}.",
                'is_exception' => false,
                'recorded_by' => $actor->id,
                'event_time' => $meta['event_time'] ?? now(),
            ]);

            $this->auditLogService->record(
                actor: $actor,
                action: 'SHIPMENT_STATUS_TRANSITION',
                entityType: 'Shipment',
                entityId: $shipment->id,
                description: "Transitioned {$shipment->shipment_number} from {$oldStatus} to {$newStatus}.",
                oldValues: ['current_status' => $oldStatus],
                newValues: ['current_status' => $newStatus],
            );

            $this->notificationService->notifyShipmentStakeholders(
                shipment: $shipment,
                type: 'STATUS_CHANGED',
                title: "{$shipment->shipment_number}: {$newStatus}",
                message: "Shipment status updated from {$oldStatus} to {$newStatus}.",
                severity: 'INFO',
                excludeUserId: $actor->id,
            );

            return $shipment->fresh(['customer', 'carrier', 'originLocation', 'destinationLocation', 'currentLocation']);
        });
    }

    public function delete(Shipment $shipment, User $actor): void
    {
        DB::transaction(function () use ($shipment, $actor): void {
            $shipmentNumber = $shipment->shipment_number;
            $shipmentId = $shipment->id;
            $shipment->delete();

            $this->auditLogService->record(
                actor: $actor,
                action: 'SHIPMENT_DELETED',
                entityType: 'Shipment',
                entityId: $shipmentId,
                description: "Soft-deleted shipment {$shipmentNumber}.",
            );
        });
    }

    public function assertValidTransition(string $currentStatus, string $newStatus): void
    {
        if ($currentStatus === Shipment::STATUS_DELIVERED) {
            throw new DomainRuleException(
                'Shipment is already in terminal status DELIVERED and cannot transition back or forward.',
                422,
                ['status' => ['Terminal status DELIVERED cannot be changed.']],
            );
        }

        /** @var array<string, list<string>> $transitions */
        $transitions = config('cargotrace.lifecycle_transitions', []);
        $allowedNext = $transitions[$currentStatus] ?? [];

        if (! in_array($newStatus, $allowedNext, true)) {
            $allowedText = empty($allowedNext) ? 'none' : implode(', ', $allowedNext);

            throw new DomainRuleException(
                "Invalid status transition from {$currentStatus} to {$newStatus}. Allowed next status: {$allowedText}.",
                422,
                ['status' => ["Transition from {$currentStatus} to {$newStatus} is not permitted."]],
            );
        }
    }

    public function generateShipmentNumber(): string
    {
        $prefix = 'CT-'.now()->format('Y').'-';
        $latest = Shipment::withTrashed()
            ->where('shipment_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('shipment_number');

        $nextSeq = 1001;

        if ($latest !== null && preg_match('/(\d+)$/', (string) $latest, $matches)) {
            $nextSeq = (int) $matches[1] + 1;
        }

        return $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }
}
