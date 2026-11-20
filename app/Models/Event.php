<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'judul',
        'deskripsi',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'penyelenggara',
        'foto',
        'is_published',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->published()
            ->where('tanggal_mulai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai', 'asc');
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::disk('public')->url($this->foto);
        }
        return asset('images/default-event.jpg');
    }

    public function getFormattedDateAttribute(): string
    {
        if ($this->tanggal_selesai && $this->tanggal_selesai->ne($this->tanggal_mulai)) {
            return $this->tanggal_mulai->translatedFormat('d M') . ' - ' . $this->tanggal_selesai->translatedFormat('d M Y');
        }
        return $this->tanggal_mulai->translatedFormat('d F Y');
    }

    public function getIsPastAttribute(): bool
    {
        $end = $this->tanggal_selesai ?? $this->tanggal_mulai;
        return $end->lt(now()->toDateString());
    }
}
