<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'jadwal_header_id',
        'dokter_id',
        'poli_id',
        'mulai',
        'selesai',
        'info',
    ];

    protected $casts = [
        'mulai' => 'datetime:H:i',
        'selesai' => 'datetime:H:i',
    ];

    public function header()
    {
        return $this->belongsTo(JadwalHeader::class, 'jadwal_header_id');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class);
    }

    public function poli()
    {
        return $this->belongsTo(Poliklinik::class, 'poli_id');
    }
}
