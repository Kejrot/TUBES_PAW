<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan';
    public $timestamps = false;
    protected $fillable = ['nama_bahan', 'jenis_bahan', 'satuan', 'stok_ekor', 'stok_kg'];
}
