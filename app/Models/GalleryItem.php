<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    use HasFactory;

    protected $table = 'gallery_items';

    protected $fillable = [
        'gallery_id',
        'path_foto',
        'caption',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->path_foto && Storage::disk('public')->exists($this->path_foto)) {
            return Storage::disk('public')->url($this->path_foto);
        }
        return asset('images/default-gallery.jpg');
    }
}
