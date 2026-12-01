<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KondisiProduk extends Model
{
    protected $table = 'kondisi_produk';
    protected $primaryKey = 'id_kondisi';
    public $timestamps = false;
    protected $fillable = ['id_hasil', 'berat_produk', 'kondisi', 'alasan', 'status_penanganan', 'tanggal_catat'];

    public function hasil() { return $this->belongsTo(HasilProduksi::class, 'id_hasil', 'id_hasil'); }
}
