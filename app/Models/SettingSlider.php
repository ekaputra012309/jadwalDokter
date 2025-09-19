<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingSlider extends Model
{
    protected $fillable = [
        'user_id',
        'jadwal_time',
        'other_time',
        'group_per_dokter',
        'group_per_promo',
        'group_per_info',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
