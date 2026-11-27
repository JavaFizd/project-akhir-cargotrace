<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsCache extends Model
{
    protected $table = 'news_cache';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'country_code',
        'topic',
        'title',
        'description',
        'url',
        'url_hash',
        'source_name',
        'image_url',
        'published_at',
        'sentiment_label',
        'sentiment_score',
        'positive_hits',
        'negative_hits',
        'fetched_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'fetched_at' => 'datetime',
            'sentiment_score' => 'integer',
            'positive_hits' => 'array',
            'negative_hits' => 'array',
        ];
    }
}
