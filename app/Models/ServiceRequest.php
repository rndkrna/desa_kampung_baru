<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'service_requests';

    protected $fillable = [
        'nomor_tiket',
        'service_id',
        'user_id',
        'nama_pemohon',
        'nik',
        'nomor_kk',
        'kontak',
        'alamat',
        'keperluan',
        'status',
        'catatan_operator',
        'file_surat_selesai',
        'completed_at',
    ];

    /**
     * Perlindungan data pribadi warga — jangan pernah tampilkan di serialisasi JSON/Array
     */
    protected $hidden = [
        'nik',
        'nomor_kk',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ServiceRequestFile::class, 'service_request_id');
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diajukan'        => 'Diajukan',
            'verifikasi'      => 'Dalam Verifikasi',
            'diproses'        => 'Sedang Diproses',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'selesai'         => 'Selesai',
            'ditolak'         => 'Ditolak',
            default           => ucfirst($this->status),
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'diajukan'        => 'bg-blue-100 text-blue-800',
            'verifikasi'      => 'bg-indigo-100 text-indigo-800',
            'diproses'        => 'bg-yellow-100 text-yellow-800',
            'perlu_perbaikan' => 'bg-orange-100 text-orange-800',
            'selesai'         => 'bg-green-100 text-green-800',
            'ditolak'         => 'bg-red-100 text-red-800',
            default           => 'bg-gray-100 text-gray-800',
        };
    }
}
