<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Aspiration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aspirations';

    protected $fillable = [
        'nomor_referensi',
        'nama',
        'kontak',
        'kategori',
        'judul',
        'isi',
        'path_lampiran',
        'status',
        'respon_publik',
        'catatan_internal',
        'is_anonim',
        'ip_address',
    ];

    /**
     * Sembunyikan data internal dari representasi JSON
     */
    protected $hidden = [
        'catatan_internal',
        'ip_address',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
    ];

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePublishedResponse(Builder $query): Builder
    {
        return $query->whereNotNull('respon_publik');
    }

    /**
     * Generator nomor referensi unik format ASP-YYYYMM-XXXX
     */
    public static function generateReferenceNumber(): string
    {
        $prefix = 'ASP-' . date('Ym') . '-';

        do {
            $candidate = $prefix . strtoupper(Str::random(4));
        } while (static::where('nomor_referensi', $candidate)->exists());

        return $candidate;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'baru'      => 'Baru',
            'ditinjau'  => 'Ditinjau',
            'diproses'  => 'Sedang Diproses',
            'selesai'   => 'Selesai',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'baru'      => 'bg-blue-100 text-blue-800',
            'ditinjau'  => 'bg-yellow-100 text-yellow-800',
            'diproses'  => 'bg-indigo-100 text-indigo-800',
            'selesai'   => 'bg-green-100 text-green-800',
            default     => 'bg-gray-100 text-gray-800',
        };
    }

    public function getLampiranUrlAttribute(): ?string
    {
        if ($this->path_lampiran && Storage::disk('public')->exists($this->path_lampiran)) {
            return Storage::disk('public')->url($this->path_lampiran);
        }
        return null;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->is_anonim || empty($this->nama) ? 'Warga Anonim' : $this->nama;
    }
}
