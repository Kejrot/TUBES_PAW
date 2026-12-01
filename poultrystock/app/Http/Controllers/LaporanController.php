<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\KondisiProduk;
use App\Models\Produksi;
use App\Models\RiwayatAktivitas;
use App\Models\StokProduk;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->dari ?? now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();

        $produksis = Produksi::with('user')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderByDesc('tanggal')
            ->get();

        $kondisis = KondisiProduk::with('hasil.produk')
            ->whereBetween('tanggal_catat', [$dari, $sampai])
            ->orderByDesc('tanggal_catat')
            ->get();

        $bahanBaku = BahanBaku::all();
        $stokProduk = StokProduk::with('produk')->get();
        $aktivitas = RiwayatAktivitas::with('user')->orderByDesc('id_aktivitas')->limit(25)->get();

        return view('laporan.index', compact(
            'dari', 'sampai', 'produksis', 'kondisis', 'bahanBaku', 'stokProduk', 'aktivitas'
        ));
    }

    public function exportCsv(Request $request)
    {
        $dari = $request->dari ?? now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();
        $produksis = Produksi::with('user')->whereBetween('tanggal', [$dari, $sampai])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=laporan_produksi_{$dari}_{$sampai}.csv",
        ];

        $callback = function () use ($produksis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Produksi', 'Tanggal', 'Petugas', 'Target (kg)', 'Bahan (kg)', 'Hasil (kg)', 'Yield (%)']);
            foreach ($produksis as $p) {
                fputcsv($file, [
                    $p->kode_produksi,
                    $p->tanggal,
                    $p->user->nama ?? '-',
                    $p->target_produksi,
                    $p->total_bahan,
                    $p->total_hasil,
                    $p->yield_produksi,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
