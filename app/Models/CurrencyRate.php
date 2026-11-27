<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyRate extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'base_currency',
        'target_currency',
        'rate',
        'previous_rate',
        'change_pct',
        'source',
        'history_30d',
        'recorded_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rate' => 'float',
            'previous_rate' => 'float',
            'change_pct' => 'float',
            'history_30d' => 'array',
            'recorded_at' => 'datetime',
        ];
    }
}
