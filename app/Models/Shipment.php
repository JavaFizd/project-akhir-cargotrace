<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use SoftDeletes;

    public const STATUS_CREATED = 'CREATED';

    public const STATUS_BOOKED = 'BOOKED';

    public const STATUS_PICKED_UP = 'PICKED_UP';

    public const STATUS_IN_TRANSIT = 'IN_TRANSIT';

    public const STATUS_DELIVERED = 'DELIVERED';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'shipment_number',
        'reference_number',
        'customer_id',
        'created_by',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'current_location_id',
        'current_location_name',
        'cargo_type',
        'cargo_description',
        'incoterms',
        'weight_kg',
        'volume_cbm',
        'declared_value_usd',
        'currency_code',
        'current_status',
        'expected_departure',
        'actual_departure',
        'expected_arrival',
        'estimated_arrival',
        'actual_arrival',
        'is_delayed',
        'delay_hours',
        'delay_severity',
        'delay_reason',
        'delay_threshold_hours',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight_kg' => 'float',
            'volume_cbm' => 'float',
            'declared_value_usd' => 'float',
            'expected_departure' => 'datetime',
            'actual_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'actual_arrival' => 'datetime',
            'is_delayed' => 'boolean',
            'delay_hours' => 'integer',
            'delay_threshold_hours' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function originLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('event_time')->orderBy('id');
    }

    public function latestTrackingEvent(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(TrackingEvent::class)->latestOfMany('event_time');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->latest('detected_at');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function isTerminal(): bool
    {
        return $this->current_status === self::STATUS_DELIVERED;
    }

    public function isDemoBenchmark(): bool
    {
        // 14 benchmark scenarios seeded from UAS seed dataset
        return $this->id <= 14;
    }
}
