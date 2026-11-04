<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrgSurvey extends Model
{
    protected $fillable = [
        'business_id', 'jawaban', 'skor_faktor', 'total_skor', 'skor100',
        'status', 'label', 'rekomendasi', 'sumber', 'catatan',
    ];

    protected $casts = [
        'jawaban' => 'array',
        'skor_faktor' => 'array',
        'total_skor' => 'float',
    ];
}
