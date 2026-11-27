<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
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
        return [
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:LOGISTICS,MACRO,GEOPOLITICS,MARITIME,CURRENCY'],
            'risk_outlook' => ['required', 'string', 'in:LOW,MEDIUM,HIGH'],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
