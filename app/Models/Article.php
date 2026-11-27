<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Article extends Model
{
    protected $fillable = [
        'category_id',
        'created_by',
        'cover_media_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'historical_date_label',
        'location',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(
            Media::class,
            'articles_media',
            'article_id',
            'media_id'
        )->withPivot('caption', 'sort_order');
    }

    public function archives(): BelongsToMany
    {
        return $this->belongsToMany(
            Archive::class,
            'articles_archives',
            'article_id',
            'archive_id'
        )->withPivot('note');
    }
}
