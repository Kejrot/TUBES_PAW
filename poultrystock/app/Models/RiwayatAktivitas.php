<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatAktivitas extends Model
{
    protected $table = 'riwayat_aktivitas';
    protected $primaryKey = 'id_aktivitas';
    public $timestamps = false;
    protected $fillable = ['id_user', 'aktivitas'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
}
