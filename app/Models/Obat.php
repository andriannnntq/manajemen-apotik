<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Obat extends Model
{
    use SoftDeletes;

    protected $table = 'obat';
    protected $guarded = [];
    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function penjualanDetails()
    {
        return $this->hasMany(PenjualanDetail::class, 'obat_id');
    }

    public function mutasiDetails()
    {
        return $this->hasMany(MutasiDetail::class, 'obat_id');
    }

    // Scope untuk obat dengan stok rendah
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stok <= min_stok');
    }

    // Scope untuk obat yang sudah expired
    public function scopeExpired($query)
    {
        return $query->whereDate('expiry_date', '<', now()->toDateString());
    }
}
