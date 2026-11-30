@extends('layouts.app')
@section('title', $barang->nama_barang)

@section('content')
<a href="{{ route('landing') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali ke Katalog</a>

<div class="card shadow-sm">
    <div class="row g-0">
        <div class="col-md-5">
            <img src="{{ asset('storage/' . $barang->foto_barang) }}" class="img-fluid rounded-start w-100 h-100" style="object-fit: cover; max-height: 420px;" alt="{{ $barang->nama_barang }}">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary">{{ $barang->kategori->nama_kategori ?? '-' }}</span>
                    <span class="badge {{ $barang->status === 'tersedia' ? 'bg-success' : 'bg-warning text-dark' }}">
                        Status: {{ ucfirst($barang->status) }}
                    </span>
                </div>
                <h3 class="fw-bold mb-3">{{ $barang->nama_barang }}</h3>
                <ul class="list-unstyled text-muted mb-3">
                    <li><strong>Lokasi Ditemukan:</strong> {{ $barang->lokasi_ditemukan }}</li>
                    <li><strong>Tanggal Ditemukan:</strong> {{ $barang->tanggal_ditemukan->format('d F Y') }}</li>
                </ul>
                <p class="card-text">{{ $barang->deskripsi }}</p>

                <hr>
                <div class="alert alert-light border small">
                    <strong>Informasi Pengambilan Barang:</strong><br>
                    Seluruh barang temuan diamankan di <strong>Pos Keamanan Utama UNEJ</strong> (Gerbang Utama). Siapkan bukti kepemilikan atau KTM asli saat pengambilan.
                </div>

                @php
                    $waText = urlencode("Halo Petugas Pos Keamanan UNEJ, saya ingin menanyakan barang temuan: {$barang->nama_barang} (ID #{$barang->id}).");
                @endphp

                <div class="d-flex flex-wrap gap-2 mt-3">
                    @if($barang->status === 'tersedia')
                        @auth
                            @if(auth()->user()->role === 'mahasiswa')
                                <a href="#" class="btn btn-success">Ajukan Klaim Kepemilikan</a>
                            @endif
                        @endauth
                        <a href="https://wa.me/6281234567890?text={{ $waText }}" target="_blank" class="btn btn-outline-success">
                            Hubungi Petugas via WhatsApp (Non-UNEJ / Info)
                        </a>
                    @else
                        <button class="btn btn-secondary" disabled>Barang Sudah Tidak Tersedia</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
