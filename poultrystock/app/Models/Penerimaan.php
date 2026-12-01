<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';
    protected $primaryKey = 'id_penerimaan';
    public $timestamps = false;
    protected $fillable = ['kode_penerimaan', 'id_supplier', 'id_user', 'tanggal', 'keterangan'];

    public function supplier() { return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier'); }
    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function details() { return $this->hasMany(DetailPenerimaan::class, 'id_penerimaan', 'id_penerimaan'); }
}
