<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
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
            'reference_number' => ['sometimes', 'nullable', 'string', 'max:60'],
            'customer_id' => ['sometimes', 'integer', Rule::exists('users', 'id')->where('role', 'CUSTOMER')],
            'carrier_id' => ['sometimes', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['sometimes', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['sometimes', 'integer', 'exists:locations,id'],
            'cargo_type' => ['sometimes', 'string', 'max:80'],
            'cargo_description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'incoterms' => ['sometimes', 'string', 'in:EXW,FCA,FOB,CFR,CIF,DAP,DDP'],
            'weight_kg' => ['sometimes', 'numeric', 'min:0.1'],
            'volume_cbm' => ['sometimes', 'numeric', 'min:0.01'],
            'declared_value_usd' => ['sometimes', 'numeric', 'min:0'],
            'current_status' => ['sometimes', 'string', Rule::in(config('cargotrace.statuses'))],
            'expected_departure' => ['sometimes', 'date'],
            'expected_arrival' => ['sometimes', 'date'],
            'estimated_arrival' => ['sometimes', 'date'],
            'actual_arrival' => ['sometimes', 'nullable', 'date'],
            'delay_threshold_hours' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:168'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
