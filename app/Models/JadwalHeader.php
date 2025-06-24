<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalHeader extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'template',
        'nama_template',
        'holiday',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'template' => 'boolean',
        'holiday' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(JadwalDetail::class);
    }
}
