<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['business_id', 'nama', 'kategori', 'harga_jual', 'hpp', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function margin(): float
    {
        return $this->harga_jual > 0 ? ($this->harga_jual - $this->hpp) / $this->harga_jual : 0;
    }
}
