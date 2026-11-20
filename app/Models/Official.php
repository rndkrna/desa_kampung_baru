<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Official extends Model
{
    use HasFactory;

    protected $table = 'officials';

    protected $fillable = [
        'nama',
        'jabatan',
        'kategori',
        'foto',
        'nip',
        'periode_mulai',
        'periode_selesai',
        'urutan_tampil',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan_tampil' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan_tampil', 'asc')->orderBy('id', 'asc');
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
        return asset('images/default-avatar.png');
    }
}
