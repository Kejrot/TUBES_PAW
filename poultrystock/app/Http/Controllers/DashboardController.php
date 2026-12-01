<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\KondisiProduk;
use App\Models\Produksi;
use App\Models\StokProduk;

class DashboardController extends Controller
{
    public function index()
    {
        $bahanBaku = BahanBaku::all();
        $stokProduk = StokProduk::with('produk')->get();
        $produksiTerbaru = Produksi::with('user')->orderByDesc('tanggal')->limit(5)->get();
        $produkRusak = KondisiProduk::with('hasil.produk')->orderByDesc('tanggal_catat')->limit(5)->get();

        $stokMenipis = $bahanBaku->where('stok_kg', '<', 200)
            ->merge($stokProduk->where('jumlah_kg', '<', 50));

        return view('dashboard', compact(
            'bahanBaku', 'stokProduk', 'produksiTerbaru', 'produkRusak', 'stokMenipis'
        ));
    }
}
