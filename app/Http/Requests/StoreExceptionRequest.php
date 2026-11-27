<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExceptionRequest extends FormRequest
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
            'exception_type' => ['required', 'string', Rule::in(config('cargotrace.exception_types'))],
            'severity' => ['required', 'string', 'in:LOW,MEDIUM,HIGH,CRITICAL'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:2000'],
            'location_name' => ['nullable', 'string', 'max:200'],
            'transport_mode' => ['nullable', 'string', 'in:LAND,SORTING,SEA,AIR'],
            'vehicle_info' => ['nullable', 'string', 'max:120'],
            'detected_at' => ['nullable', 'date'],
            'revised_estimated_arrival' => ['nullable', 'date'],
        ];
    }
}
