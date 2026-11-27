<?php

namespace App\Services;

use App\Exceptions\DomainRuleException;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditLogService $auditLogService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor): ShipmentException {
            $detectedAt = Carbon::parse($data['detected_at'] ?? now());
            $locationName = $data['location_name'] ?? $shipment->current_location_name ?? 'Transit Checkpoint';

            $trackingEvent = TrackingEvent::query()->create([
                'shipment_id' => $shipment->id,
                'location_id' => $shipment->current_location_id,
                'location_name' => $locationName,
                'event_type' => 'EXCEPTION',
                'status_snapshot' => $shipment->current_status,
                'transport_mode' => $data['transport_mode'] ?? 'SEA',
                'vehicle_info' => $data['vehicle_info'] ?? null,
                'latitude' => $shipment->currentLocation?->latitude,
                'longitude' => $shipment->currentLocation?->longitude,
                'description' => "[{$data['exception_type']}] {$data['title']} - {$data['description']}",
                'is_exception' => true,
                'recorded_by' => $actor->id,
                'event_time' => $detectedAt,
            ]);

            $exception = ShipmentException::query()->create([
                'shipment_id' => $shipment->id,
                'tracking_event_id' => $trackingEvent->id,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? 'HIGH',
                'status' => 'OPEN',
                'title' => $data['title'],
                'description' => $data['description'],
                'reported_by' => $actor->id,
                'detected_at' => $detectedAt,
            ]);

            if (! empty($data['revised_estimated_arrival'])) {
                $shipment->estimated_arrival = Carbon::parse($data['revised_estimated_arrival']);
                $this->etaService->syncShipmentDelayState($shipment);
                $shipment->save();
            }

            $this->auditLogService->record(
                actor: $actor,
                action: 'EXCEPTION_REPORTED',
                entityType: 'ShipmentException',
                entityId: $exception->id,
                description: "Reported {$exception->exception_type} ({$exception->severity}) on shipment {$shipment->shipment_number}.",
                newValues: $exception->only(['exception_type', 'severity', 'status', 'title']),
            );

            $this->notificationService->notifyShipmentStakeholders(
                shipment: $shipment,
                type: 'EXCEPTION_REPORTED',
                title: "Exception Alert: {$shipment->shipment_number}",
                message: "{$exception->exception_type} ({$exception->severity}): {$exception->title}",
                severity: in_array($exception->severity, ['HIGH', 'CRITICAL'], true) ? 'CRITICAL' : 'WARNING',
                excludeUserId: $actor->id,
            );

            return $exception->load(['shipment', 'reporter', 'trackingEvent']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateStatus(ShipmentException $exception, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $actor): ShipmentException {
            $oldStatus = $exception->status;
            $newStatus = $data['status'];

            $allowedTransitions = [
                'OPEN' => ['INVESTIGATING', 'RESOLVED'],
                'INVESTIGATING' => ['RESOLVED'],
                'RESOLVED' => [],
            ];

            if ($oldStatus !== $newStatus && ! in_array($newStatus, $allowedTransitions[$oldStatus] ?? [], true)) {
                throw new DomainRuleException(
                    "Invalid exception status transition from {$oldStatus} to {$newStatus}.",
                    422,
                    ['status' => ["Exception cannot transition from {$oldStatus} to {$newStatus}."]],
                );
            }

            $exception->status = $newStatus;

            if (isset($data['severity'])) {
                $exception->severity = $data['severity'];
            }

            if (isset($data['resolution_notes'])) {
                $exception->resolution_notes = $data['resolution_notes'];
            }

            if ($newStatus === 'RESOLVED' && $exception->resolved_at === null) {
                $exception->resolved_at = now();
                $exception->resolved_by = $actor->id;
            }

            $exception->save();

            $this->auditLogService->record(
                actor: $actor,
                action: 'EXCEPTION_UPDATED',
                entityType: 'ShipmentException',
                entityId: $exception->id,
                description: "Updated exception #{$exception->id} on {$exception->shipment->shipment_number} from {$oldStatus} to {$newStatus}.",
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => $newStatus, 'resolved_at' => $exception->resolved_at?->toIso8601String()],
            );

            if ($newStatus === 'RESOLVED') {
                $this->notificationService->notifyShipmentStakeholders(
                    shipment: $exception->shipment,
                    type: 'EXCEPTION_RESOLVED',
                    title: "Exception Resolved: {$exception->shipment->shipment_number}",
                    message: "{$exception->title} has been marked RESOLVED.",
                    severity: 'INFO',
                    excludeUserId: $actor->id,
                );
            }

            return $exception->fresh(['shipment', 'reporter', 'resolver']);
        });
    }
}
