<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BudgetReport extends Model
{
    use HasFactory;

    protected $table = 'budget_reports';

    protected $fillable = [
        'tahun_anggaran',
        'total_pendapatan',
        'total_belanja',
        'pembiayaan',
        'realisasi_persen',
        'file_pdf',
        'keterangan',
        'is_published',
    ];

    protected $casts = [
        'tahun_anggaran'   => 'integer',
        'total_pendapatan' => 'decimal:2',
        'total_belanja'    => 'decimal:2',
        'pembiayaan'       => 'decimal:2',
        'realisasi_persen' => 'decimal:2',
        'is_published'     => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('tahun_anggaran', 'desc');
    }

    public function getFilePdfUrlAttribute(): ?string
    {
        if ($this->file_pdf && Storage::disk('public')->exists($this->file_pdf)) {
            return Storage::disk('public')->url($this->file_pdf);
        }
        return null;
    }

    public function getFormattedPendapatanAttribute(): string
    {
        return 'Rp ' . number_format($this->total_pendapatan, 0, ',', '.');
    }

    public function getFormattedBelanjaAttribute(): string
    {
        return 'Rp ' . number_format($this->total_belanja, 0, ',', '.');
    }

    public function getFormattedPembiayaanAttribute(): string
    {
        return 'Rp ' . number_format($this->pembiayaan, 0, ',', '.');
    }
}
