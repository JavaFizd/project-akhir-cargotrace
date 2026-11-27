<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExceptionRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(config('cargotrace.exception_statuses'))],
            'severity' => ['sometimes', 'string', 'in:LOW,MEDIUM,HIGH,CRITICAL'],
            'resolution_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
