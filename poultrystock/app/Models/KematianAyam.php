<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KematianAyam extends Model
{
    protected $table = 'kematian_ayam';
    protected $primaryKey = 'id_kematian';
    public $timestamps = false;
    protected $fillable = ['id_detail', 'jumlah_mati', 'tanggal_catat', 'keterangan'];

    public function detail() { return $this->belongsTo(DetailPenerimaan::class, 'id_detail', 'id_detail'); }
}
