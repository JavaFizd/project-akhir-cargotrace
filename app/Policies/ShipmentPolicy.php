<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Shipment $shipment): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin() || $user->isOperator()) {
            return true;
        }

        return (int) $shipment->customer_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isOperator());
    }

    public function update(User $user, Shipment $shipment): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isOperator());
    }

    public function delete(User $user, Shipment $shipment): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isOperator());
    }

    public function appendTracking(User $user, Shipment $shipment): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isOperator());
    }

    public function manageExceptions(User $user, Shipment $shipment): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isOperator());
    }
}
