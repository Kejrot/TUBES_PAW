@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Persediaan, Produksi & Riwayat Aktivitas</h4>
    <div>
        <a href="{{ route('laporan.csv', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-success btn-sm">Unduh CSV</a>
        <button onclick="window.print()" class="btn btn-secondary btn-sm">Cetak PDF</button>
    </div>
</div>

<form method="GET" class="row g-2 mb-4">
    <div class="col-auto"><input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm"></div>
    <div class="col-auto"><input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm"></div>
    <div class="col-auto"><button class="btn btn-primary btn-sm">Filter Tanggal</button></div>
</form>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Rekapitulasi Produksi & Yield</div>
    <table class="table table-bordered mb-0">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Target (kg)</th><th>Bahan (kg)</th><th>Hasil (kg)</th><th>Yield (%)</th></tr></thead>
        <tbody>
        @forelse($produksis as $p)
            <tr><td>{{ $p->kode_produksi }}</td><td>{{ $p->tanggal }}</td><td>{{ $p->target_produksi }}</td><td>{{ $p->total_bahan }}</td><td>{{ $p->total_hasil }}</td><td>{{ $p->yield_produksi }}%</td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Tidak ada data pada rentang tanggal ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Laporan Produk Rusak & Turun Mutu</div>
    <table class="table table-bordered mb-0">
        <thead><tr><th>Tanggal</th><th>Produk</th><th>Berat (kg)</th><th>Kondisi</th><th>Alasan</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($kondisis as $k)
            <tr><td>{{ $k->tanggal_catat }}</td><td>{{ $k->hasil->produk->nama_produk ?? '-' }}</td><td>{{ $k->berat_produk }}</td><td>{{ strtoupper($k->kondisi) }}</td><td>{{ $k->alasan }}</td><td>{{ $k->status_penanganan }}</td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Tidak ada catatan kerusakan pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Log Riwayat Aktivitas Pengguna</div>
    <table class="table table-sm mb-0">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th></tr></thead>
        <tbody>
        @foreach($aktivitas as $a)
            <tr><td>{{ $a->tanggal_aktivitas }}</td><td>{{ $a->user->nama ?? 'Sistem' }}</td><td>{{ $a->aktivitas }}</td></tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
