<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PoultryStock - UMKM Dapot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
    <div class="bg-dark text-white p-3 min-vh-100" style="width: 250px;">
        <h5 class="fw-bold mb-1">POULTRYSTOCK</h5>
        <small class="text-secondary d-block mb-4">UMKM Dapot | {{ strtoupper(auth()->user()->role) }}</small>
        <ul class="nav nav-pills flex-column gap-1">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            @if(auth()->user()->role === 'admin')
                <li class="nav-item"><a href="{{ route('master.index') }}" class="nav-link text-white {{ request()->routeIs('master.*') ? 'active' : '' }}">Data Master</a></li>
                <li class="nav-item"><a href="{{ route('penerimaan.index') }}" class="nav-link text-white {{ request()->routeIs('penerimaan.*') ? 'active' : '' }}">Penerimaan & Ayam Mati</a></li>
            @endif
            @if(auth()->user()->role === 'produksi')
                <li class="nav-item"><a href="{{ route('produksi.index') }}" class="nav-link text-white {{ request()->routeIs('produksi.*') ? 'active' : '' }}">Produksi & Kualitas</a></li>
            @endif
            @if(in_array(auth()->user()->role, ['owner', 'admin']))
                <li class="nav-item"><a href="{{ route('laporan.index') }}" class="nav-link text-white {{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan & Audit</a></li>
            @endif
        </ul>
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button class="btn btn-outline-danger btn-sm w-100">Logout</button>
        </form>
    </div>

    <div class="flex-grow-1 p-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </div>
</div>
</body>
</html>
