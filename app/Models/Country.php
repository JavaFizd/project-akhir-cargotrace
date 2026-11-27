<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Country extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'iso2',
        'iso3',
        'name',
        'official_name',
        'region',
        'subregion',
        'capital',
        'currency_code',
        'currency_name',
        'currency_symbol',
        'languages',
        'timezones',
        'primary_timezone',
        'latitude',
        'longitude',
        'flag_emoji',
        'flag_svg_url',
        'population',
        'gdp_usd',
        'inflation_pct',
        'exports_usd',
        'imports_usd',
        'interest_rate_pct',
        'macro_history',
        'weather_snapshot',
        'last_synced_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'languages' => 'array',
            'timezones' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'population' => 'integer',
            'gdp_usd' => 'float',
            'inflation_pct' => 'float',
            'exports_usd' => 'float',
            'imports_usd' => 'float',
            'interest_rate_pct' => 'float',
            'macro_history' => 'array',
            'weather_snapshot' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function riskScores(): HasMany
    {
        return $this->hasMany(RiskScore::class)->latest('calculated_at');
    }

    public function latestRiskScore(): HasOne
    {
        return $this->hasOne(RiskScore::class)->latestOfMany('calculated_at');
    }

    public function ports(): HasMany
    {
        return $this->hasMany(Port::class, 'country_code', 'iso2');
    }

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
