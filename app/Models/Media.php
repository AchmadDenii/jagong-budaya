<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    protected $fillable = [
        'uploaded_by',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size_bytes',
        'alt_text',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(
            Article::class,
            'articles_media',
            'media_id',
            'article_id'
        )->withPivot('caption', 'sort_order');
    }

    public function archives(): BelongsToMany
    {
        return $this->belongsToMany(
            Archive::class,
            'archives_media',
            'media_id',
            'archive_id'
        )->withPivot('role', 'sort_order', 'caption');
    }
}
