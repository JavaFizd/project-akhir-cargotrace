<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentItem extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'shipment_id',
        'sku',
        'name',
        'hs_code',
        'category',
        'quantity',
        'unit',
        'weight_kg',
        'volume_cbm',
        'unit_value_usd',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'weight_kg' => 'float',
            'volume_cbm' => 'float',
            'unit_value_usd' => 'float',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
