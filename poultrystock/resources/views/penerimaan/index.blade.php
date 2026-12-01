@extends('layouts.app')
@section('content')
<h4 class="fw-bold mb-3">Penerimaan Bahan Baku & Pencatatan Ayam Mati</h4>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Form Penerimaan Ayam Hidup</div>
        <div class="card-body">
            <form method="POST" action="{{ route('penerimaan.store') }}">
                @csrf
                <div class="mb-2"><label class="form-label">Kode Penerimaan</label><input type="text" name="kode_penerimaan" class="form-control" placeholder="TRM-001" required></div>
                <div class="mb-2"><label class="form-label">Supplier</label>
                    <select name="id_supplier" class="form-select">@foreach($suppliers as $s)<option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>@endforeach</select>
                </div>
                <div class="mb-2"><label class="form-label">Bahan Baku</label>
                    <select name="id_bahan" class="form-select">@foreach($bahanBaku as $b)<option value="{{ $b->id_bahan }}">{{ $b->nama_bahan }}</option>@endforeach</select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                    <div class="col"><label class="form-label">Jumlah (Ekor)</label><input type="number" name="jumlah_diterima" class="form-control" required></div>
                    <div class="col"><label class="form-label">Berat (Kg)</label><input type="number" step="0.01" name="berat_diterima" class="form-control" required></div>
                </div>
                <button class="btn btn-primary btn-sm">Simpan Penerimaan</button>
            </form>
        </div></div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Form Ayam Mati Sebelum Produksi</div>
        <div class="card-body">
            <form method="POST" action="{{ route('penerimaan.kematian') }}">
                @csrf
                <div class="mb-2"><label class="form-label">Referensi Penerimaan</label>
                    <select name="id_detail" class="form-select">
                        @foreach($details as $d)
                            <option value="{{ $d->id_detail }}">{{ $d->penerimaan->kode_penerimaan ?? '' }} - Diterima {{ $d->jumlah_diterima }} ekor (Mati: {{ $d->kematian->sum('jumlah_mati') }} ekor)</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col"><label class="form-label">Jumlah Mati (Ekor)</label><input type="number" name="jumlah_mati" class="form-control" required></div>
                    <div class="col"><label class="form-label">Tanggal Catat</label><input type="date" name="tanggal_catat" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                </div>
                <div class="mb-2"><label class="form-label">Keterangan</label><input type="text" name="keterangan" class="form-control" placeholder="Mati saat bongkar muat"></div>
                <button class="btn btn-danger btn-sm">Catat Kematian Ayam</button>
            </form>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Riwayat Penerimaan & Selisih Ayam Mati</div>
    <table class="table table-striped mb-0">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Supplier</th><th>Diterima (Ekor)</th><th>Berat (Kg)</th><th>Ayam Mati (Ekor)</th></tr></thead>
        <tbody>
        @forelse($penerimaans as $p)
            @foreach($p->details as $d)
            <tr>
                <td>{{ $p->kode_penerimaan }}</td>
                <td>{{ $p->tanggal }}</td>
                <td>{{ $p->supplier->nama_supplier ?? '-' }}</td>
                <td>{{ $d->jumlah_diterima }}</td>
                <td>{{ $d->berat_diterima }}</td>
                <td class="text-danger fw-bold">{{ $d->kematian->sum('jumlah_mati') }}</td>
            </tr>
            @endforeach
        @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi penerimaan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
