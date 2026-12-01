<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\DetailPenerimaan;
use App\Models\KematianAyam;
use App\Models\Penerimaan;
use App\Models\RiwayatAktivitas;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        return view('penerimaan.index', [
            'suppliers'   => Supplier::all(),
            'bahanBaku'   => BahanBaku::all(),
            'penerimaans' => Penerimaan::with(['supplier', 'details.bahan', 'details.kematian'])->orderByDesc('id_penerimaan')->get(),
            'details'     => DetailPenerimaan::with(['penerimaan', 'bahan', 'kematian'])->orderByDesc('id_detail')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_penerimaan' => 'required|string|max:30|unique:penerimaan,kode_penerimaan',
            'id_supplier'     => 'required|exists:suppliers,id_supplier',
            'tanggal'         => 'required|date',
            'id_bahan'        => 'required|exists:bahan_baku,id_bahan',
            'jumlah_diterima' => 'required|integer|min:1',
            'berat_diterima'  => 'required|numeric|min:0.1',
            'keterangan'      => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $penerimaan = Penerimaan::create([
                'kode_penerimaan' => $request->kode_penerimaan,
                'id_supplier'     => $request->id_supplier,
                'id_user'         => Auth::id(),
                'tanggal'         => $request->tanggal,
                'keterangan'      => $request->keterangan,
            ]);

            DetailPenerimaan::create([
                'id_penerimaan'   => $penerimaan->id_penerimaan,
                'id_bahan'        => $request->id_bahan,
                'jumlah_diterima' => $request->jumlah_diterima,
                'berat_diterima'  => $request->berat_diterima,
            ]);

            $bahan = BahanBaku::findOrFail($request->id_bahan);
            $bahan->increment('stok_ekor', $request->jumlah_diterima);
            $bahan->increment('stok_kg', $request->berat_diterima);

            RiwayatAktivitas::create([
                'id_user'   => Auth::id(),
                'aktivitas' => "Mencatat penerimaan {$request->kode_penerimaan} ({$request->jumlah_diterima} ekor / {$request->berat_diterima} kg)",
            ]);
        });

        return back()->with('success', 'Penerimaan bahan baku berhasil dicatat dan stok diperbarui.');
    }

    public function storeKematian(Request $request)
    {
        $request->validate([
            'id_detail'     => 'required|exists:detail_penerimaan,id_detail',
            'jumlah_mati'   => 'required|integer|min:1',
            'tanggal_catat' => 'required|date',
            'keterangan'    => 'nullable|string',
        ]);

        $detail = DetailPenerimaan::findOrFail($request->id_detail);
        $sudahMati = KematianAyam::where('id_detail', $detail->id_detail)->sum('jumlah_mati');

        if (($sudahMati + $request->jumlah_mati) > $detail->jumlah_diterima) {
            return back()->withErrors([
                'jumlah_mati' => "Jumlah kumulatif ayam mati (" . ($sudahMati + $request->jumlah_mati) . " ekor) melebihi jumlah diterima ({$detail->jumlah_diterima} ekor).",
            ]);
        }

        DB::transaction(function () use ($request, $detail) {
            KematianAyam::create([
                'id_detail'     => $detail->id_detail,
                'jumlah_mati'   => $request->jumlah_mati,
                'tanggal_catat' => $request->tanggal_catat,
                'keterangan'    => $request->keterangan,
            ]);

            $rataBobot = $detail->jumlah_diterima > 0 ? ($detail->berat_diterima / $detail->jumlah_diterima) : 0;
            $susutKg = round($rataBobot * $request->jumlah_mati, 2);

            $bahan = BahanBaku::findOrFail($detail->id_bahan);
            $bahan->stok_ekor = max(0, $bahan->stok_ekor - $request->jumlah_mati);
            $bahan->stok_kg   = max(0, $bahan->stok_kg - $susutKg);
            $bahan->save();

            RiwayatAktivitas::create([
                'id_user'   => Auth::id(),
                'aktivitas' => "Mencatat {$request->jumlah_mati} ekor ayam mati pada detail penerimaan #{$detail->id_detail}",
            ]);
        });

        return back()->with('success', 'Data kematian ayam berhasil dicatat dan stok ayam hidup disesuaikan.');
    }
}
