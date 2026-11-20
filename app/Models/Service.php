<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'nama_layanan',
        'slug',
        'deskripsi',
        'persyaratan',
        'estimasi_hari',
        'biaya',
        'is_online',
        'is_active',
    ];

    protected $casts = [
        'estimasi_hari' => 'integer',
        'is_online'     => 'boolean',
        'is_active'     => 'boolean',
    ];

    public function requests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class, 'service_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOnline(Builder $query): Builder
    {
        return $query->active()->where('is_online', true);
    }
}
