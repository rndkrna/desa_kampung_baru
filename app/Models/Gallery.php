<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';

    protected $fillable = [
        'nama_album',
        'slug',
        'deskripsi',
        'foto_sampul',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class, 'gallery_id')->orderBy('urutan', 'asc');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getFotoSampulUrlAttribute(): string
    {
        if ($this->foto_sampul && Storage::disk('public')->exists($this->foto_sampul)) {
            return Storage::disk('public')->url($this->foto_sampul);
        }
        // Fallback ke foto pertama di item jika sampul kosong (hindari N+1 bila relation sudah dimuat)
        $firstItem = $this->relationLoaded('items')
            ? $this->items->first()
            : $this->items()->first();
        if ($firstItem) {
            return $firstItem->foto_url;
        }
        return asset('images/default-gallery.jpg');
    }
}
