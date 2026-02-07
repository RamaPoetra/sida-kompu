<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
    
    protected $fillable = [
        'user_id',
        'periode_id',
        'nama_kegiatan',
        'deskripsi',
        'tanggal_kegiatan',
    ];

    public function dokumentasis()
    {
        return $this->hasMany(Dokumentasi::class);
    }
    
    public function getPlatformsUploadedAttribute()
    {
        return $this->dokumentasis
            ->pluck('platform')   
            ->flatten()           
            ->unique()           
            ->values()
            ->toArray();
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function periode()
    {
        return $this->belongsTo(PeriodeLaporan::class, 'periode_id');
    }
}
