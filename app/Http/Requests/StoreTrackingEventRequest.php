<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTrackingEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isOperator();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'location_name' => ['required_without:location_id', 'nullable', 'string', 'max:200'],
            'event_type' => ['nullable', 'string', 'in:STATUS_UPDATE,CHECKPOINT,CUSTOMS,EXCEPTION,DELIVERY'],
            'status_snapshot' => ['nullable', 'string', Rule::in(config('cargotrace.statuses'))],
            'transport_mode' => ['required', 'string', 'in:LAND,SORTING,SEA,AIR'],
            'vehicle_info' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['required', 'string', 'max:1000'],
            'is_exception' => ['nullable', 'boolean'],
            'event_time' => ['required', 'date'],
            'estimated_arrival' => ['nullable', 'date'],
        ];
    }
}
