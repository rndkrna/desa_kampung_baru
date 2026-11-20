<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopulationStatistic extends Model
{
    use HasFactory;

    protected $table = 'population_statistics';

    protected $fillable = [
        'periode',
        'total_penduduk',
        'total_kk',
        'laki_laki',
        'perempuan',
        'data_usia',
        'data_pendidikan',
        'data_pekerjaan',
        'data_agama',
        'sumber_data',
        'updated_by',
    ];

    protected $casts = [
        'total_penduduk'  => 'integer',
        'total_kk'        => 'integer',
        'laki_laki'       => 'integer',
        'perempuan'       => 'integer',
        'data_usia'       => 'array',
        'data_pendidikan' => 'array',
        'data_pekerjaan'  => 'array',
        'data_agama'      => 'array',
    ];

    public function scopeLatestRecord(Builder $query): Builder
    {
        return $query->orderBy('periode', 'desc');
    }
}
