<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MarketListing extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'market_listings';

    protected $fillable = [
        'nama_usaha',
        'nama_pemilik',
        'kategori',
        'deskripsi',
        'foto',
        'harga_info',
        'kontak_wa',
        'alamat',
        'is_published',
        'moderasi_catatan',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('created_at', 'desc');
    }

    public function scopeByKategori(Builder $query, string $kategori): Builder
    {
        return $query->where('kategori', $kategori);
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::disk('public')->url($this->foto);
        }
        return asset('images/default-product.jpg');
    }

    public function getWhatsappUrlAttribute(): string
    {
        // Bersihkan format nomor WA untuk wa.me link
        $cleanNumber = preg_replace('/[^0-9]/', '', $this->kontak_wa);
        if (str_starts_with($cleanNumber, '0')) {
            $cleanNumber = '62' . substr($cleanNumber, 1);
        }

        $text = urlencode("Halo {$this->nama_usaha}, saya tertarik dengan produk/jasa yang tertera di Website Desa Kampung Baru.");
        return "https://wa.me/{$cleanNumber}?text={$text}";
    }
}
