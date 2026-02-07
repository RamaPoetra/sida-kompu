<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeLaporan extends Model
{
    protected $table = 'periode_laporan';

    protected $fillable = [
        'bulan',
        'tahun',
        'is_locked'
    ];

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'periode_id');
    }

    public function logs()
    {
        return $this->hasMany(PeriodeLog::class, 'periode_id');
    }
}
