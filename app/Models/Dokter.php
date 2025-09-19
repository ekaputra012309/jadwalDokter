<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dokter',
        'nama_singkat',
        'poli_id',
        'keterangan',
        'status',
        'user_id',
        'foto',
    ];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poliklinik::class, 'poli_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jadwals()
    {
        return $this->hasMany(JadwalDetail::class);
    }
}
