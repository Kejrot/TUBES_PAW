<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokProduk extends Model
{
    protected $table = 'stok_produk';
    protected $primaryKey = 'id_stok';
    public $timestamps = false;
    protected $fillable = ['id_produk', 'kualitas', 'jumlah_kg'];

    public function produk() { return $this->belongsTo(Produk::class, 'id_produk', 'id_produk'); }
}
