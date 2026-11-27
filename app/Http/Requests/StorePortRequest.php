<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePortRequest extends FormRequest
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
        $portId = $this->route('port')?->id;

        return [
            'unlocode' => ['nullable', 'string', 'max:12', Rule::unique('ports', 'unlocode')->ignore($portId)],
            'wpi_index' => ['nullable', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:150'],
            'country_code' => ['required', 'string', 'size:2'],
            'country_name' => ['required', 'string', 'max:120'],
            'region' => ['required', 'string', 'max:80'],
            'harbor_size' => ['required', 'string', 'in:LARGE,MEDIUM,SMALL,VERY_SMALL'],
            'harbor_type' => ['required', 'string', 'max:40'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'timezone' => ['required', 'string', 'max:64'],
            'max_draft_m' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'congestion_level' => ['required', 'string', 'in:LOW,MODERATE,HIGH'],
            'is_strategic_hub' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
