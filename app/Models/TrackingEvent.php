<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingEvent extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'shipment_id',
        'location_id',
        'location_name',
        'event_type',
        'status_snapshot',
        'transport_mode',
        'vehicle_info',
        'latitude',
        'longitude',
        'description',
        'is_exception',
        'recorded_by',
        'event_time',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_exception' => 'boolean',
            'event_time' => 'datetime',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
