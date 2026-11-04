<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['business_id', 'tanggal', 'kategori', 'jumlah', 'catatan'];

    protected $casts = ['tanggal' => 'date'];
}
