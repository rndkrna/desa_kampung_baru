<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequestFile extends Model
{
    use HasFactory;

    protected $table = 'service_request_files';

    protected $fillable = [
        'service_request_id',
        'nama_asli',
        'path_privat',
        'mime_type',
        'ukuran_byte',
    ];

    /**
     * Sembunyikan path absolut server dari JSON
     */
    protected $hidden = [
        'path_privat',
    ];

    protected $casts = [
        'ukuran_byte' => 'integer',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class, 'service_request_id');
    }

    /**
     * URL unduhan privat melalui controller berizin
     */
    public function downloadUrl(): string
    {
        return route('admin.service-requests.file.download', [
            'request' => $this->service_request_id,
            'file'    => $this->id,
        ]);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->ukuran_byte;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return number_format($bytes / 1024, 0) . ' KB';
    }
}
