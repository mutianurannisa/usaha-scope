<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'business_id', 'product_id', 'tanggal', 'nama_item', 'qty',
        'harga_satuan', 'hpp_satuan', 'total', 'hpp_total', 'metode_bayar', 'catatan',
    ];

    protected $casts = ['tanggal' => 'date'];
}
