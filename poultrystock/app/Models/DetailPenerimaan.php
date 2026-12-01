<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenerimaan extends Model
{
    protected $table = 'detail_penerimaan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;
    protected $fillable = ['id_penerimaan', 'id_bahan', 'jumlah_diterima', 'berat_diterima'];

    public function penerimaan() { return $this->belongsTo(Penerimaan::class, 'id_penerimaan', 'id_penerimaan'); }
    public function bahan() { return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan'); }
    public function kematian() { return $this->hasMany(KematianAyam::class, 'id_detail', 'id_detail'); }
}
