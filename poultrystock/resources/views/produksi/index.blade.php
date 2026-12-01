@extends('layouts.app')
@section('content')
<h4 class="fw-bold mb-3">Transaksi Produksi, Yield & Kondisi Produk</h4>
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Input Sesi Produksi & Potongan</div>
        <div class="card-body">
            <form method="POST" action="{{ route('produksi.store') }}">
                @csrf
                <div class="row g-2 mb-2">
                    <div class="col"><label class="form-label">Kode Produksi</label><input type="text" name="kode_produksi" class="form-control" placeholder="PRD-001" required></div>
                    <div class="col"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                    <div class="col"><label class="form-label">Target (Kg)</label><input type="number" step="0.01" name="target_produksi" class="form-control" required></div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col"><label class="form-label">Bahan Baku</label>
                        <select name="id_bahan" class="form-select">@foreach($bahanBaku as $b)<option value="{{ $b->id_bahan }}">{{ $b->nama_bahan }} (Stok: {{ $b->stok_kg }} kg)</option>@endforeach</select>
                    </div>
                    <div class="col"><label class="form-label">Pakai (Ekor)</label><input type="number" name="jumlah_ekor" class="form-control" required></div>
                    <div class="col"><label class="form-label">Pakai (Kg)</label><input type="number" step="0.01" name="berat_kg" class="form-control" required></div>
                </div>
                <label class="form-label fw-bold">Hasil Potongan Aktual</label>
                @foreach($produks as $p)
                <div class="row g-2 mb-2">
                    <div class="col-5"><input type="hidden" name="id_produk[]" value="{{ $p->id_produk }}"><input type="text" class="form-control form-control-sm" value="{{ $p->nama_produk }}" readonly></div>
                    <div class="col-4"><input type="number" step="0.01" name="berat_hasil[]" class="form-control form-control-sm" placeholder="Berat (kg)"></div>
                    <div class="col-3"><select name="kualitas[]" class="form-select form-select-sm"><option value="normal">Normal</option><option value="menurun">Menurun</option></select></div>
                </div>
                @endforeach
                <button class="btn btn-primary btn-sm mt-2">Simpan Produksi & Hitung Yield</button>
            </form>
        </div></div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm mb-3"><div class="card-header bg-white fw-bold">Catat Produk Rusak / Turun Mutu</div>
        <div class="card-body">
            <form method="POST" action="{{ route('produksi.kondisi') }}">
                @csrf
                <div class="mb-2"><label class="form-label">Batch Hasil Produksi</label>
                    <select name="id_hasil" class="form-select form-select-sm">
                        @foreach($hasilProduksis as $h)
                            <option value="{{ $h->id_hasil }}">{{ $h->produksi->kode_produksi ?? '' }} - {{ $h->produk->nama_produk ?? '' }} ({{ $h->berat_hasil }} kg)</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col"><label class="form-label">Berat (Kg)</label><input type="number" step="0.01" name="berat_produk" class="form-control form-control-sm" required></div>
                    <div class="col"><label class="form-label">Kondisi</label><select name="kondisi" class="form-select form-select-sm"><option value="rusak">Rusak</option><option value="menurun">Menurun</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label">Tanggal</label><input type="date" name="tanggal_catat" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required></div>
                <div class="mb-2"><label class="form-label">Alasan Kerusakan</label><input type="text" name="alasan" class="form-control form-control-sm" placeholder="Gangguan suhu cold storage" required></div>
                <button class="btn btn-warning btn-sm">Simpan Kondisi Produk</button>
            </form>
        </div></div>

        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Pengolahan Ulang Produk Turun Mutu</div>
        <div class="card-body">
            <form method="POST" action="{{ route('produksi.ulang') }}">
                @csrf
                <div class="mb-2"><label class="form-label">Data Kondisi Menurun</label>
                    <select name="id_kondisi" class="form-select form-select-sm">
                        @foreach($kondisiProduks->where('kondisi', 'menurun')->where('status_penanganan', 'menunggu') as $k)
                            <option value="{{ $k->id_kondisi }}">#{{ $k->id_kondisi }} - {{ $k->hasil->produk->nama_produk ?? '' }} ({{ $k->berat_produk }} kg)</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2"><label class="form-label">Produk Tujuan</label>
                    <select name="id_produk_tujuan" class="form-select form-select-sm">
                        @foreach($produks as $p)<option value="{{ $p->id_produk }}">{{ $p->nama_produk }}</option>@endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col"><label class="form-label">Berat Awal (Kg)</label><input type="number" step="0.01" name="berat_awal" class="form-control form-control-sm" required></div>
                    <div class="col"><label class="form-label">Hasil Ulang (Kg)</label><input type="number" step="0.01" name="berat_hasil_ulang" class="form-control form-control-sm" required></div>
                </div>
                <div class="mb-2"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required></div>
                <button class="btn btn-success btn-sm">Proses Pengolahan Ulang</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
