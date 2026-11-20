<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'news';

    protected $fillable = [
        'news_category_id',
        'user_id',
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'foto_utama',
        'views',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->published()->orderBy('published_at', 'desc');
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->foto_utama && Storage::disk('public')->exists($this->foto_utama)) {
            return Storage::disk('public')->url($this->foto_utama);
        }
        return asset('images/default-news.jpg');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'published' => 'bg-green-100 text-green-800',
            'draft'     => 'bg-yellow-100 text-yellow-800',
            'archived'  => 'bg-gray-100 text-gray-800',
            default     => 'bg-gray-100 text-gray-800',
        };
    }
}
