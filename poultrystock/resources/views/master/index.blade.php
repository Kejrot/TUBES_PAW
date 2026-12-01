@extends('layouts.app')
@section('content')
<h4 class="fw-bold mb-3">Pengelolaan Data Master</h4>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Tambah Supplier</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.supplier') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label">Nama Supplier</label><input type="text" name="nama_supplier" class="form-control form-control-sm" required></div>
                    <div class="mb-2"><label class="form-label">No. Telepon</label><input type="text" name="no_telepon" class="form-control form-control-sm"></div>
                    <div class="mb-2"><label class="form-label">Alamat</label><input type="text" name="alamat" class="form-control form-control-sm"></div>
                    <button class="btn btn-primary btn-sm">Simpan Supplier</button>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Supplier</div>
            <ul class="list-group list-group-flush">
                @foreach($suppliers as $s)
                    <li class="list-group-item small"><strong>{{ $s->nama_supplier }}</strong><br><span class="text-muted">{{ $s->no_telepon ?? '-' }} | {{ $s->alamat ?? '-' }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Tambah Bahan Baku</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.bahan') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label">Nama Bahan</label><input type="text" name="nama_bahan" class="form-control form-control-sm" required></div>
                    <div class="row g-2 mb-2">
                        <div class="col"><label class="form-label">Jenis</label><input type="text" name="jenis_bahan" class="form-control form-control-sm" value="Utama" required></div>
                        <div class="col"><label class="form-label">Satuan</label><input type="text" name="satuan" class="form-control form-control-sm" value="ekor / kg" required></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col"><label class="form-label">Stok Awal (Ekor)</label><input type="number" name="stok_ekor" class="form-control form-control-sm" value="0" required></div>
                        <div class="col"><label class="form-label">Stok Awal (Kg)</label><input type="number" step="0.01" name="stok_kg" class="form-control form-control-sm" value="0" required></div>
                    </div>
                    <button class="btn btn-primary btn-sm">Simpan Bahan Baku</button>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Bahan Baku</div>
            <ul class="list-group list-group-flush">
                @foreach($bahanBaku as $b)
                    <li class="list-group-item small d-flex justify-content-between">
                        <span><strong>{{ $b->nama_bahan }}</strong></span>
                        <span>{{ $b->stok_ekor }} ekor ({{ $b->stok_kg }} kg)</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Tambah Jenis Produk</div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.produk') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label">Nama Produk</label><input type="text" name="nama_produk" class="form-control form-control-sm" required></div>
                    <div class="row g-2 mb-2">
                        <div class="col"><label class="form-label">Kategori</label><input type="text" name="kategori" class="form-control form-control-sm" value="Potongan" required></div>
                        <div class="col"><label class="form-label">Satuan</label><input type="text" name="satuan" class="form-control form-control-sm" value="kg" required></div>
                    </div>
                    <button class="btn btn-primary btn-sm">Simpan Produk</button>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Jenis Produk</div>
            <ul class="list-group list-group-flush">
                @foreach($produks as $p)
                    <li class="list-group-item small d-flex justify-content-between">
                        <span><strong>{{ $p->nama_produk }}</strong> ({{ $p->kategori }})</span>
                        <span class="badge bg-secondary">{{ $p->satuan }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
