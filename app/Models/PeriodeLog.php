<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeriodeLog extends Model
{
    public $timestamps = true;

    protected $fillable = ['periode_id', 'action', 'from', 'to'];

    public function periode()
    {
        return $this->belongsTo(PeriodeLaporan::class, 'periode_id');
    }
}
