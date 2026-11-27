<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Port extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'unlocode',
        'wpi_index',
        'name',
        'country_code',
        'country_name',
        'region',
        'harbor_size',
        'harbor_type',
        'latitude',
        'longitude',
        'timezone',
        'max_draft_m',
        'congestion_level',
        'is_strategic_hub',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'max_draft_m' => 'float',
            'is_strategic_hub' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_code', 'iso2');
    }
}
