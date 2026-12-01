<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengolahanUlang extends Model
{
    protected $table = 'pengolahan_ulang';
    protected $primaryKey = 'id_pengolahan';
    public $timestamps = false;
    protected $fillable = ['id_kondisi', 'id_produk_tujuan', 'berat_awal', 'berat_hasil_ulang', 'tanggal', 'keterangan'];

    public function kondisi() { return $this->belongsTo(KondisiProduk::class, 'id_kondisi', 'id_kondisi'); }
    public function produkTujuan() { return $this->belongsTo(Produk::class, 'id_produk_tujuan', 'id_produk'); }
}
