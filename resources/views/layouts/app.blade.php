<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt UNEJ — @yield('title', 'Barang Hilang & Ditemukan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('landing') }}">🔍 FindIt UNEJ</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto gap-1">
                    <a class="nav-link {{ request()->routeIs('landing') ? 'active fw-semibold' : '' }}" href="{{ route('landing') }}">
                        Katalog Temuan
                    </a>
                    <a class="nav-link {{ request()->routeIs('mahasiswa.laporan.*') ? 'active fw-semibold' : '' }}" href="{{ route('mahasiswa.laporan.index') }}">
                        Laporan Kehilangan Saya
                    </a>
                    <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.dashboard') }}">
                        Dashboard Petugas
                    </a>
                    <a class="nav-link {{ request()->routeIs('petugas.laporan-kehilangan.*') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.laporan-kehilangan.index') }}">
                        Kelola Laporan
                    </a>
                    <a class="nav-link {{ request()->routeIs('petugas.barang-temuan.*') ? 'active fw-semibold' : '' }}" href="{{ route('petugas.barang-temuan.index') }}">
                        Kelola Temuan
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <small>Pos Keamanan Utama Universitas Jember (UNEJ) • Jam Operasional: 07.00 – 21.00 WIB</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
