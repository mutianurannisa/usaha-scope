<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    protected $fillable = ['user_id', 'nama', 'jenis_usaha', 'kota', 'tanggal_mulai'];

    protected $casts = ['tanggal_mulai' => 'date'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function expenses(): HasMany { return $this->hasMany(Expense::class); }
    public function healthScores(): HasMany { return $this->hasMany(HealthScore::class); }
    public function recommendations(): HasMany { return $this->hasMany(Recommendation::class); }
    public function assessment(): HasOne { return $this->hasOne(OrgAssessment::class); }
    public function surveys(): HasMany { return $this->hasMany(OrgSurvey::class); }

    public function marginIdeal(): float
    {
        return (float) config("umkm.jenis_usaha.{$this->jenis_usaha}.margin_ideal", 0.15);
    }

    public function hppMaks(): float
    {
        return (float) config("umkm.jenis_usaha.{$this->jenis_usaha}.hpp_maks", 0.60);
    }
}
