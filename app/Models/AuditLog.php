<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'aksi',
        'model_type',
        'model_id',
        'deskripsi',
        'perubahan',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'perubahan' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper static untuk mencatat audit log
     */
    public static function record(string $aksi, ?Model $model = null, ?string $deskripsi = null, ?array $perubahan = null): self
    {
        return static::create([
            'user_id'    => Auth::id(),
            'aksi'       => $aksi,
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model?->getKey(),
            'deskripsi'  => $deskripsi,
            'perubahan'  => $perubahan,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
