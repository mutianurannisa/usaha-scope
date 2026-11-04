<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthScore extends Model
{
    protected $fillable = ['business_id', 'periode', 'skor_total', 'skor_dimensi', 'kelengkapan_data'];

    protected $casts = ['periode' => 'date', 'skor_dimensi' => 'array'];
}
