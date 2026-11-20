<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VillageProfile extends Model
{
    use HasFactory;

    protected $table = 'village_profiles';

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
        try {
            return static::first() ?? new static([
                'nama_desa' => 'Desa Kampung Baru',
                'latitude' => -6.2000000,
                'longitude' => 106.8000000,
                'zoom_level' => 15,
            ]);
        } catch (\Throwable $e) {
            return new static([
                'nama_desa' => 'Desa Kampung Baru',
                'latitude' => -6.2000000,
                'longitude' => 106.8000000,
                'zoom_level' => 15,
            ]);
        }
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return Storage::disk('public')->url($this->logo);
        }
        return asset('images/default-logo.png');
    }

    public function getFotoKantorUrlAttribute(): ?string
    {
        if ($this->foto_kantor && Storage::disk('public')->exists($this->foto_kantor)) {
            return Storage::disk('public')->url($this->foto_kantor);
        }
        return null;
    }

    public function getFotoKadesUrlAttribute(): ?string
    {
        if ($this->foto_kades && Storage::disk('public')->exists($this->foto_kades)) {
            return Storage::disk('public')->url($this->foto_kades);
        }
        return null;
    }
}
