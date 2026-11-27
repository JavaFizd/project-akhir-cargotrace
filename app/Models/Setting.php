<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        /** @var array{type: string, value: ?string}|null $cached */
        $cached = Cache::remember("cargotrace_setting_{$key}", 300, static function () use ($key): ?array {
            $row = self::query()->where('key', $key)->first(['type', 'value']);

            return $row === null ? null : ['type' => $row->type, 'value' => $row->value];
        });

        if ($cached === null) {
            return $default;
        }

        return match ($cached['type']) {
            'integer' => (int) $cached['value'],
            'float' => (float) $cached['value'],
            'boolean' => filter_var($cached['value'], FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode((string) $cached['value'], true),
            default => $cached['value'],
        };
    }

    public static function setValue(string $key, mixed $value, ?int $updatedBy = null): self
    {
        $storedValue = is_array($value) ? json_encode($value) : (string) $value;
        $setting = self::query()->firstOrNew(['key' => $key]);

        if (! $setting->exists) {
            $setting->type = is_int($value) ? 'integer' : (is_float($value) ? 'float' : (is_bool($value) ? 'boolean' : (is_array($value) ? 'json' : 'string')));
            $setting->group = 'general';
            $setting->label = ucwords(str_replace('_', ' ', $key));
        }

        $setting->value = $storedValue;
        $setting->updated_by = $updatedBy;
        $setting->save();

        Cache::forget("cargotrace_setting_{$key}");

        return $setting;
    }
}
