<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskScore extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'country_id',
        'weather_risk',
        'inflation_risk',
        'political_news_risk',
        'currency_risk',
        'total_risk',
        'risk_level',
        'breakdown',
        'calculated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weather_risk' => 'float',
            'inflation_risk' => 'float',
            'political_news_risk' => 'float',
            'currency_risk' => 'float',
            'total_risk' => 'float',
            'breakdown' => 'array',
            'calculated_at' => 'datetime',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
