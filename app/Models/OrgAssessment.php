<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrgAssessment extends Model
{
    protected $fillable = ['business_id', 'jawaban', 'skor'];

    protected $casts = ['jawaban' => 'array'];
}
