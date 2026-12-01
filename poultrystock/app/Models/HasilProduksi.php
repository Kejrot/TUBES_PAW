<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilProduksi extends Model
{
    protected $table = 'hasil_produksi';
    protected $primaryKey = 'id_hasil';
    public $timestamps = false;
    protected $fillable = ['id_produksi', 'id_produk', 'berat_hasil', 'kualitas'];

    public function produksi() { return $this->belongsTo(Produksi::class, 'id_produksi', 'id_produksi'); }
    public function produk() { return $this->belongsTo(Produk::class, 'id_produk', 'id_produk'); }
}
