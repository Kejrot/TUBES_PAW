<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $table = 'produksi';
    protected $primaryKey = 'id_produksi';
    public $timestamps = false;
    protected $fillable = [
        'kode_produksi', 'id_user', 'tanggal', 'target_produksi',
        'total_bahan', 'total_hasil', 'yield_produksi', 'keterangan'
    ];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function pemakaian() { return $this->hasMany(PemakaianBahanBaku::class, 'id_produksi', 'id_produksi'); }
    public function hasil() { return $this->hasMany(HasilProduksi::class, 'id_produksi', 'id_produksi'); }
}
