<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $fillable = ['business_id', 'kode_aturan', 'judul', 'penyebab', 'langkah', 'prioritas', 'status'];
}
