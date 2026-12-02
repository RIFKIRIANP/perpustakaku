<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PustakaKu') - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">PustakaKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @foreach ([
                    'dashboard' => 'Dashboard',
                    'kategori.index' => 'Kategori',
                    'buku.index' => 'Buku',
                    'anggota.index' => 'Anggota',
                    'peminjaman.index' => 'Peminjaman',
                ] as $rute => $label)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs(explode('.', $rute)[0] . '*') ? 'active fw-semibold' : '' }}"
                           href="{{ route($rute) }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex align-items-center text-white gap-3">
                <span class="small">{{ auth()->user()->name }}
                    <span class="badge bg-light text-primary">{{ auth()->user()->role }}</span></span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    {{-- Pesan flash disimpan di session (materi Session) --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
