<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class VillageProfile extends Model
{
    use HasFactory;

    protected $table = 'village_profiles';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('village_profile_current'));
        static::deleted(fn () => Cache::forget('village_profile_current'));
    }

    protected $fillable = [
        'nama_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'logo',
        'foto_kantor',
        'sejarah',
        'visi',
        'misi',
        'kondisi_geografis',
        'potensi_desa',
        'program_kerja',
        'nama_kades',
        'periode_kades',
        'foto_kades',
        'sambutan_kades',
        'alamat_kantor',
        'telepon',
        'whatsapp',
        'email',
        'jam_pelayanan',
        'latitude',
        'longitude',
        'zoom_level',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'zoom_level' => 'integer',
    ];

    /**
     * Singleton instance helper (tahan terhadap kondisi DB belum termigrasi/testing)
     */
    public static function current(): self
    {
        $defaults = [
            'nama_desa'     => 'Kampung Baru',
            'kecamatan'     => 'Singkil Utara',
            'kabupaten'     => 'Aceh Singkil',
            'provinsi'      => 'Aceh',
            'kode_pos'      => '24787',
            'alamat_kantor' => 'Ketapang Indah, Kec. Singkil Utara, Kab. Aceh Singkil, Aceh 24787',
            'latitude'      => 2.2805100,
            'longitude'     => 97.9631350,
            'zoom_level'    => 15,
            'logo'          => 'logo/logo-aceh-singkil.png',
        ];

        try {
            return Cache::remember('village_profile_current', 300, function () {
                return static::first();
            }) ?? new static($defaults);
        } catch (\Throwable $e) {
            return new static($defaults);
        }
    }

    public function getLogoUrlAttribute(): string
    {
        // 1. Jika ada logo custom yang diupload admin (bukan logo default aceh singkil)
        if ($this->logo && $this->logo !== 'logo/logo-aceh-singkil.png' && $this->logo !== 'images/logo-desa.png') {
            if (file_exists(public_path('storage/' . $this->logo)) || Storage::disk('public')->exists($this->logo)) {
                return asset('storage/' . ltrim($this->logo, '/'));
            }
        }

        // 2. Prioritaskan aset statis resmi Desa Aceh Singkil di public/images/logo-desa.png
        if (file_exists(public_path('images/logo-desa.png'))) {
            return asset('images/logo-desa.png');
        }

        // 3. Fallback jika ada di storage public
        if ($this->logo && (file_exists(public_path('storage/' . $this->logo)) || Storage::disk('public')->exists($this->logo))) {
            return asset('storage/' . ltrim($this->logo, '/'));
        }

        return asset('images/default-logo.png');
    }

    public function getFotoKantorUrlAttribute(): ?string
    {
        if ($this->foto_kantor && (file_exists(public_path('storage/' . $this->foto_kantor)) || Storage::disk('public')->exists($this->foto_kantor))) {
            return asset('storage/' . ltrim($this->foto_kantor, '/'));
        }
        return null;
    }

    public function getFotoKadesUrlAttribute(): ?string
    {
        if ($this->foto_kades && (file_exists(public_path('storage/' . $this->foto_kades)) || Storage::disk('public')->exists($this->foto_kades))) {
            return asset('storage/' . ltrim($this->foto_kades, '/'));
        }
        return null;
    }
}
