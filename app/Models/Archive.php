<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Archive extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'archive_type',
        'description',
        'creator',
        'source',
        'archive_date',
        'date_precision',
        'date_note',
        'rights_statement',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'archive_date' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function creatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(
            Media::class,
            'archives_media',
            'archive_id',
            'media_id'
        )->withPivot('role', 'sort_order', 'caption');
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(
            Article::class,
            'articles_archives',
            'archive_id',
            'article_id'
        )->withPivot('note');
    }
}
