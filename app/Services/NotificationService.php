<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Shipment;
use App\Models\User;

class NotificationService
{
    public function notifyUser(
        User|int $user,
        string $type,
        string $title,
        string $message,
        string $severity = 'INFO',
        ?Shipment $shipment = null,
        ?string $actionUrl = null,
    ): AppNotification {
        $userId = $user instanceof User ? $user->id : $user;

        return AppNotification::query()->create([
            'user_id' => $userId,
            'shipment_id' => $shipment?->id,
            'type' => $type,
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl ?? ($shipment ? "/shipments/{$shipment->id}" : null),
        ]);
    }

    public function notifyShipmentStakeholders(
        Shipment $shipment,
        string $type,
        string $title,
        string $message,
        string $severity = 'INFO',
        ?int $excludeUserId = null,
    ): void {
        $recipientIds = collect([$shipment->customer_id, $shipment->created_by])
            ->merge(
                User::query()
                    ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])
                    ->where('is_active', true)
                    ->pluck('id')
            )
            ->unique()
            ->filter(fn (?int $id): bool => $id !== null && $id !== $excludeUserId);

        foreach ($recipientIds as $recipientId) {
            $this->notifyUser(
                user: $recipientId,
                type: $type,
                title: $title,
                message: $message,
                severity: $severity,
                shipment: $shipment,
            );
        }
    }
}
