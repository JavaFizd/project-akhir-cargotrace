<?php

namespace App\Services;

use App\Exceptions\DomainRuleException;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TrackingService
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly EtaService $etaService,
        private readonly AuditLogService $auditLogService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Append a chronological tracking event without mutating historical events.
     *
     * @param  array<string, mixed>  $data
     */
    public function appendEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor): TrackingEvent {
            $eventTime = Carbon::parse($data['event_time'] ?? now());
            $latestEvent = $shipment->trackingEvents()->latest('event_time')->latest('id')->first();

            if ($latestEvent !== null && $eventTime->lt($latestEvent->event_time)) {
                throw new DomainRuleException(
                    "Tracking event timestamp ({$eventTime->toDateTimeString()}) cannot be earlier than the latest recorded event ({$latestEvent->event_time->toDateTimeString()}).",
                    422,
                    ['event_time' => ['Event timestamp must be chronological and cannot precede the latest tracking event.']],
                );
            }

            $location = ! empty($data['location_id'])
                ? Location::query()->find($data['location_id'])
                : null;

            $targetStatus = $data['status_snapshot'] ?? $shipment->current_status;

            if ($targetStatus !== $shipment->current_status) {
                $this->shipmentService->assertValidTransition($shipment->current_status, $targetStatus);
                $shipment->current_status = $targetStatus;

                if ($targetStatus === Shipment::STATUS_IN_TRANSIT && $shipment->actual_departure === null) {
                    $shipment->actual_departure = $eventTime;
                }

                if ($targetStatus === Shipment::STATUS_DELIVERED && $shipment->actual_arrival === null) {
                    $shipment->actual_arrival = $eventTime;
                }
            }

            $locationName = $data['location_name'] ?? $location?->name ?? $shipment->current_location_name ?? 'Transit Checkpoint';

            if (! empty($data['estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['estimated_arrival']);
            }

            if ($location !== null) {
                $shipment->current_location_id = $location->id;
            }

            $shipment->current_location_name = $locationName;
            $this->etaService->syncShipmentDelayState($shipment);
            $shipment->save();

            $event = TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'location_id' => $location?->id,
                'location_name' => $locationName,
                'event_type' => $data['event_type'] ?? ($data['is_exception'] ?? false ? 'EXCEPTION' : 'CHECKPOINT'),
                'status_snapshot' => $shipment->current_status,
                'transport_mode' => $data['transport_mode'] ?? 'SEA',
                'vehicle_info' => $data['vehicle_info'] ?? null,
                'latitude' => $data['latitude'] ?? $location?->latitude,
                'longitude' => $data['longitude'] ?? $location?->longitude,
                'description' => $data['description'],
                'is_exception' => (bool) ($data['is_exception'] ?? false),
                'recorded_by' => $actor->id,
                'event_time' => $eventTime,
            ]);

            $this->auditLogService->record(
                actor: $actor,
                action: 'TRACKING_EVENT_APPENDED',
                entityType: 'TrackingEvent',
                entityId: $event->id,
                description: "Appended {$event->transport_mode} tracking event for {$shipment->shipment_number} at {$locationName}.",
                newValues: $event->only(['status_snapshot', 'transport_mode', 'location_name', 'event_time', 'vehicle_info']),
            );

            $this->notificationService->notifyShipmentStakeholders(
                shipment: $shipment,
                type: 'TRACKING_UPDATED',
                title: "Tracking Update: {$shipment->shipment_number}",
                message: "{$locationName} ({$event->transport_mode}): {$event->description}",
                severity: $event->is_exception ? 'WARNING' : 'INFO',
                excludeUserId: $actor->id,
            );

            return $event->load(['location', 'recorder']);
        });
    }
}
