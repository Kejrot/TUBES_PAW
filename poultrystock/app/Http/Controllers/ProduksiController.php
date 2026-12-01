<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\HasilProduksi;
use App\Models\KondisiProduk;
use App\Models\PemakaianBahanBaku;
use App\Models\PengolahanUlang;
use App\Models\Produk;
use App\Models\Produksi;
use App\Models\RiwayatAktivitas;
use App\Models\StokProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProduksiController extends Controller
{
    public function index()
    {
        return view('produksi.index', [
            'bahanBaku'      => BahanBaku::all(),
            'produks'        => Produk::all(),
            'produksis'      => Produksi::with(['hasil.produk', 'pemakaian.bahan'])->orderByDesc('id_produksi')->get(),
            'hasilProduksis' => HasilProduksi::with(['produksi', 'produk'])->orderByDesc('id_hasil')->get(),
            'kondisiProduks' => KondisiProduk::with('hasil.produk')->orderByDesc('id_kondisi')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produksi'   => 'required|string|max:30|unique:produksi,kode_produksi',
            'tanggal'         => 'required|date',
            'target_produksi' => 'required|numeric|min:0',
            'id_bahan'        => 'required|exists:bahan_baku,id_bahan',
            'jumlah_ekor'     => 'required|integer|min:1',
            'berat_kg'        => 'required|numeric|min:0.1',
            'id_produk'       => 'required|array|min:1',
            'berat_hasil'     => 'required|array|min:1',
            'berat_hasil.*'   => 'nullable|numeric|min:0',
            'kualitas'        => 'required|array|min:1',
        ]);

        $bahan = BahanBaku::findOrFail($request->id_bahan);
        if ($request->jumlah_ekor > $bahan->stok_ekor || $request->berat_kg > $bahan->stok_kg) {
            return back()->withErrors(['berat_kg' => 'Stok bahan baku tidak mencukupi untuk produksi ini.']);
        }

        $totalHasil = 0;
        foreach ($request->berat_hasil as $b) {
            $totalHasil += (float) $b;
        }
        $yield = $request->berat_kg > 0 ? round(($totalHasil / $request->berat_kg) * 100, 2) : 0;

        DB::transaction(function () use ($request, $bahan, $totalHasil, $yield) {
            $produksi = Produksi::create([
                'kode_produksi'   => $request->kode_produksi,
                'id_user'         => Auth::id(),
                'tanggal'         => $request->tanggal,
                'target_produksi' => $request->target_produksi,
                'total_bahan'     => $request->berat_kg,
                'total_hasil'     => $totalHasil,
                'yield_produksi'  => $yield,
                'keterangan'      => $request->keterangan,
            ]);

            PemakaianBahanBaku::create([
                'id_produksi' => $produksi->id_produksi,
                'id_bahan'    => $bahan->id_bahan,
                'jumlah_ekor' => $request->jumlah_ekor,
                'berat_kg'    => $request->berat_kg,
            ]);

            $bahan->decrement('stok_ekor', $request->jumlah_ekor);
            $bahan->decrement('stok_kg', $request->berat_kg);

            foreach ($request->id_produk as $idx => $idProduk) {
                $berat = (float) ($request->berat_hasil[$idx] ?? 0);
                $kualitas = $request->kualitas[$idx] ?? 'normal';
                if ($berat <= 0) continue;

                HasilProduksi::create([
                    'id_produksi' => $produksi->id_produksi,
                    'id_produk'   => $idProduk,
                    'berat_hasil' => $berat,
                    'kualitas'    => $kualitas,
                ]);

                $stok = StokProduk::firstOrCreate(
                    ['id_produk' => $idProduk, 'kualitas' => $kualitas],
                    ['jumlah_kg' => 0]
                );
                $stok->increment('jumlah_kg', $berat);
            }

            RiwayatAktivitas::create([
                'id_user'   => Auth::id(),
                'aktivitas' => "Mencatat produksi {$request->kode_produksi} (Yield: {$yield}%)",
            ]);
        });

        return back()->with('success', "Produksi berhasil disimpan dengan yield {$yield}%.");
    }

    public function storeKondisi(Request $request)
    {
        $request->validate([
            'id_hasil'      => 'required|exists:hasil_produksi,id_hasil',
            'berat_produk'  => 'required|numeric|min:0.1',
            'kondisi'       => 'required|in:rusak,menurun',
            'alasan'        => 'required|string',
            'tanggal_catat' => 'required|date',
        ]);

        $hasil = HasilProduksi::findOrFail($request->id_hasil);
        $stokAsal = StokProduk::where('id_produk', $hasil->id_produk)
            ->where('kualitas', $hasil->kualitas)
            ->first();

        if (!$stokAsal || $stokAsal->jumlah_kg < $request->berat_produk) {
            return back()->withErrors(['berat_produk' => 'Jumlah berat melebihi stok produk yang tersedia.']);
        }

        DB::transaction(function () use ($request, $hasil, $stokAsal) {
            KondisiProduk::create([
                'id_hasil'          => $hasil->id_hasil,
                'berat_produk'      => $request->berat_produk,
                'kondisi'           => $request->kondisi,
                'alasan'            => $request->alasan,
                'status_penanganan' => $request->kondisi === 'rusak' ? 'tidak_dapat_diolah' : 'menunggu',
                'tanggal_catat'     => $request->tanggal_catat,
            ]);

            $stokAsal->decrement('jumlah_kg', $request->berat_produk);

            if ($request->kondisi === 'menurun') {
                $stokMenurun = StokProduk::firstOrCreate(
                    ['id_produk' => $hasil->id_produk, 'kualitas' => 'menurun'],
                    ['jumlah_kg' => 0]
                );
                $stokMenurun->increment('jumlah_kg', $request->berat_produk);
            }

            RiwayatAktivitas::create([
                'id_user'   => Auth::id(),
                'aktivitas' => "Mencatat produk {$request->kondisi} ({$request->berat_produk} kg) - {$request->alasan}",
            ]);
        });

        return back()->with('success', 'Kondisi produk berhasil dicatat dan stok diperbarui.');
    }

    public function storePengolahanUlang(Request $request)
    {
        $request->validate([
            'id_kondisi'        => 'required|exists:kondisi_produk,id_kondisi',
            'id_produk_tujuan'  => 'required|exists:produk,id_produk',
            'berat_awal'        => 'required|numeric|min:0.1',
            'berat_hasil_ulang' => 'required|numeric|min:0.1',
            'tanggal'           => 'required|date',
            'keterangan'        => 'nullable|string',
        ]);

        $kondisi = KondisiProduk::with('hasil')->findOrFail($request->id_kondisi);

        DB::transaction(function () use ($request, $kondisi) {
            PengolahanUlang::create([
                'id_kondisi'        => $kondisi->id_kondisi,
                'id_produk_tujuan'  => $request->id_produk_tujuan,
                'berat_awal'        => $request->berat_awal,
                'berat_hasil_ulang' => $request->berat_hasil_ulang,
                'tanggal'           => $request->tanggal,
                'keterangan'        => $request->keterangan,
            ]);

            $kondisi->update(['status_penanganan' => 'selesai']);

            $stokMenurun = StokProduk::where('id_produk', $kondisi->hasil->id_produk)
                ->where('kualitas', 'menurun')
                ->first();
            if ($stokMenurun) {
                $stokMenurun->jumlah_kg = max(0, $stokMenurun->jumlah_kg - $request->berat_awal);
                $stokMenurun->save();
            }

            $stokTujuan = StokProduk::firstOrCreate(
                ['id_produk' => $request->id_produk_tujuan, 'kualitas' => 'normal'],
                ['jumlah_kg' => 0]
            );
            $stokTujuan->increment('jumlah_kg', $request->berat_hasil_ulang);

            RiwayatAktivitas::create([
                'id_user'   => Auth::id(),
                'aktivitas' => "Pengolahan ulang kondisi #{$kondisi->id_kondisi} menghasilkan {$request->berat_hasil_ulang} kg",
            ]);
        });

        return back()->with('success', 'Pengolahan ulang berhasil dicatat.');
    }
}
