<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShipmentRequest extends FormRequest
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
            'shipment_number' => ['nullable', 'string', 'max:40', 'unique:shipments,shipment_number'],
            'reference_number' => ['nullable', 'string', 'max:60'],
            'customer_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'CUSTOMER')],
            'carrier_id' => ['required', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['required', 'integer', 'exists:locations,id', 'different:origin_location_id'],
            'cargo_type' => ['required', 'string', 'max:80'],
            'cargo_description' => ['nullable', 'string', 'max:1000'],
            'incoterms' => ['nullable', 'string', 'in:EXW,FCA,FOB,CFR,CIF,DAP,DDP'],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:5000000'],
            'volume_cbm' => ['required', 'numeric', 'min:0.01', 'max:500000'],
            'declared_value_usd' => ['nullable', 'numeric', 'min:0'],
            'currency_code' => ['nullable', 'string', 'size:3'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date', 'after:expected_departure'],
            'delay_threshold_hours' => ['nullable', 'integer', 'min:1', 'max:168'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
            'items.*.name' => ['required_with:items', 'string', 'max:200'],
            'items.*.sku' => ['nullable', 'string', 'max:60'],
            'items.*.hs_code' => ['nullable', 'string', 'max:24'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:24'],
            'items.*.weight_kg' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'items.*.unit_value_usd' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
