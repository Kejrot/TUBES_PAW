@extends('layouts.app')
@section('content')
<h4 class="fw-bold mb-3">Dashboard Operasional UMKM Dapot</h4>

@if($stokMenipis->count() > 0)
<div class="alert alert-warning">
    <strong>Peringatan Stok Minimum:</strong> Terdapat {{ $stokMenipis->count() }} item persediaan di bawah batas aman!
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <small class="text-muted">Stok Ayam Hidup</small>
            <h4 class="fw-bold mb-0">{{ number_format($bahanBaku->sum('stok_ekor')) }} ekor</h4>
            <small class="text-secondary">{{ number_format($bahanBaku->sum('stok_kg'), 2) }} kg</small>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <small class="text-muted">Stok Daging Normal</small>
            <h4 class="fw-bold text-success mb-0">{{ number_format($stokProduk->where('kualitas', 'normal')->sum('jumlah_kg'), 2) }} kg</h4>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <small class="text-muted">Stok Kualitas Menurun</small>
            <h4 class="fw-bold text-warning mb-0">{{ number_format($stokProduk->where('kualitas', 'menurun')->sum('jumlah_kg'), 2) }} kg</h4>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <small class="text-muted">Rata-Rata Yield Produksi</small>
            <h4 class="fw-bold text-primary mb-0">{{ number_format($produksiTerbaru->avg('yield_produksi') ?? 0, 2) }}%</h4>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Realisasi Produksi Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Target (kg)</th><th>Bahan (kg)</th><th>Hasil (kg)</th><th>Yield</th></tr></thead>
            <tbody>
            @forelse($produksiTerbaru as $p)
                <tr>
                    <td>{{ $p->kode_produksi }}</td>
                    <td>{{ $p->tanggal }}</td>
                    <td>{{ $p->target_produksi }}</td>
                    <td>{{ $p->total_bahan }}</td>
                    <td>{{ $p->total_hasil }}</td>
                    <td><span class="badge bg-info text-dark">{{ $p->yield_produksi }}%</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data produksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
