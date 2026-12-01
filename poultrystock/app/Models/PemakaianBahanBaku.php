<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemakaianBahanBaku extends Model
{
    protected $table = 'pemakaian_bahan_baku';
    protected $primaryKey = 'id_pemakaian';
    public $timestamps = false;
    protected $fillable = ['id_produksi', 'id_bahan', 'jumlah_ekor', 'berat_kg'];

    public function bahan() { return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan'); }
}
