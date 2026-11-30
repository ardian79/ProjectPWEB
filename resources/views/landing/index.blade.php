@extends('layouts.app')
@section('title', 'Katalog Barang Temuan')

@section('content')
<div class="p-4 p-md-5 mb-4 rounded-3 bg-white shadow-sm border">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-success mb-2">Lost & Found Universitas Jember</span>
            <h1 class="display-6 fw-bold">Kehilangan Barang di Area Kampus?</h1>
            <p class="lead text-muted mb-3">
                Cek katalog barang temuan yang diamankan di Pos Keamanan Utama UNEJ. Saat ini tersedia <strong>{{ $totalTersedia }}</strong> barang yang menunggu diambil pemiliknya.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-3 mb-lg-0">
                <a href="{{ route('mahasiswa.laporan.index') }}" class="btn btn-success">
                    + Buat Laporan Kehilangan
                </a>
                <a href="#katalog-temuan" class="btn btn-outline-secondary">
                    Lihat Katalog Temuan
                </a>
            </div>
        </div>
        <div class="col-lg-4 bg-light p-3 rounded border">
            <h6 class="fw-bold mb-2">Cara Kerja Singkat:</h6>
            <ol class="small text-muted mb-0 ps-3">
                <li>Cari barang pada katalog di bawah ini.</li>
                <li>Jika belum ditemukan, buat laporan kehilangan pada tombol di samping.</li>
                <li>Ajukan klaim (Mahasiswa) atau hubungi Pos Keamanan via WhatsApp (Non-UNEJ).</li>
            </ol>
        </div>
    </div>
</div>

<form id="katalog-temuan" method="GET" action="{{ route('landing') }}" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Cari nama barang, lokasi ditemukan, atau deskripsi..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="kategori_id" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-success">Cari</button>
    </div>
</form>

<div class="row g-4">
    @forelse($barangTemuan as $item)
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('storage/' . $item->foto_barang) }}" class="card-img-top" alt="{{ $item->nama_barang }}" style="height: 190px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary align-self-start mb-2">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                    <h5 class="card-title">{{ $item->nama_barang }}</h5>
                    <p class="card-text small text-muted mb-1">📍 {{ $item->lokasi_ditemukan }}</p>
                    <p class="card-text small text-muted mb-3">📅 {{ $item->tanggal_ditemukan->format('d M Y') }}</p>
                    <a href="{{ route('barang-temuan.show', $item->id) }}" class="btn btn-outline-success btn-sm mt-auto">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Belum ada barang temuan tersedia yang sesuai pencarian.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $barangTemuan->links('pagination::bootstrap-5') }}
</div>
@endsection
