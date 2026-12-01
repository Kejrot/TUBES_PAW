<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\RiwayatAktivitas;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasterController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'suppliers' => Supplier::all(),
            'bahanBaku' => BahanBaku::all(),
            'produks'   => Produk::all(),
        ]);
    }

    public function storeSupplier(Request $request)
    {
        $data = $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat'        => 'nullable|string',
            'no_telepon'    => 'nullable|string|max:20',
        ]);
        Supplier::create($data);
        RiwayatAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => 'Menambah supplier: ' . $data['nama_supplier']]);
        return back()->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function storeBahan(Request $request)
    {
        $data = $request->validate([
            'nama_bahan'  => 'required|string|max:100',
            'jenis_bahan' => 'required|string|max:50',
            'satuan'      => 'required|string|max:20',
            'stok_ekor'   => 'required|integer|min:0',
            'stok_kg'     => 'required|numeric|min:0',
        ]);
        BahanBaku::create($data);
        RiwayatAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => 'Menambah bahan baku: ' . $data['nama_bahan']]);
        return back()->with('success', 'Data bahan baku berhasil ditambahkan.');
    }

    public function storeProduk(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'kategori'    => 'required|string|max:50',
            'satuan'      => 'required|string|max:20',
        ]);
        Produk::create($data);
        RiwayatAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => 'Menambah jenis produk: ' . $data['nama_produk']]);
        return back()->with('success', 'Data produk berhasil ditambahkan.');
    }
}
