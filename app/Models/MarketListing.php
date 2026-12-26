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
        'info_produk',
        'foto',
        'foto_usaha',
        'foto_produk',
        'harga_info',
        'kontak_wa',
        'alamat',
        'jam_buka',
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
            return asset('storage/' . ltrim($this->foto, '/'));
        }
        return asset('images/default-product.jpg');
    }

    public function getFotoUsahaListAttribute(): array
    {
        return $this->decodePhotoList($this->foto_usaha);
    }

    public function getFotoProdukListAttribute(): array
    {
        return $this->decodePhotoList($this->foto_produk);
    }

    public function getCoverPathAttribute(): ?string
    {
        if ($this->foto) {
            return $this->foto;
        }
        return $this->foto_usaha_list[0] ?? $this->foto_produk_list[0] ?? null;
    }

    public function getFotoUsahaUrlAttribute(): string
    {
        $first = $this->foto_usaha_list[0] ?? null;
        if ($first && Storage::disk('public')->exists($first)) {
            return asset('storage/' . ltrim($first, '/'));
        }
        return $this->foto_url;
    }

    public function getFotoProdukUrlAttribute(): string
    {
        $first = $this->foto_produk_list[0] ?? null;
        if ($first && Storage::disk('public')->exists($first)) {
            return asset('storage/' . ltrim($first, '/'));
        }
        return $this->foto_url;
    }

    private function decodePhotoList(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($p) => is_string($p) && trim($p) !== ''));
        }

        return [trim($value)];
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
