<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarrierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $carrierId = $this->route('carrier')?->id;

        return [
            'code' => ['required', 'string', 'max:24', Rule::unique('carriers', 'code')->ignore($carrierId)],
            'name' => ['required', 'string', 'max:150'],
            'mode' => ['required', 'string', 'in:SEA,LAND,AIR,MULTIMODAL'],
            'service_level' => ['required', 'string', 'max:60'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url', 'max:200'],
            'country_name' => ['required', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
