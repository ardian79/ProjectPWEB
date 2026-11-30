@extends('layouts.app')

@section('title', $barang->nama_barang . ' - FindIT UNEJ')

@section('content')
    <div class="mx-auto max-w-290 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-5">
            <a href="{{ route('landing') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-muted transition-colors hover:text-ink">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Katalog
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#e7ebf2] bg-white">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="bg-[#f3f5f8] lg:col-span-5">
                    <img src="{{ asset('storage/' . $barang->foto_barang) }}" alt="{{ $barang->nama_barang }}"
                        class="h-full max-h-[460px] w-full object-cover">
                </div>

                <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-7">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-lg bg-[#f3f5f8] px-2.5 py-1 text-xs font-medium text-[#3d4b60]">
                                {{ $barang->kategori->nama_kategori ?? '-' }}
                            </span>
                            @if ($barang->status === 'tersedia')
                                <span class="inline-flex items-center rounded-lg bg-[#e8eef6] px-2.5 py-1 text-xs font-medium text-ink-navy">
                                    Tersedia di Pos Keamanan
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-lg border border-amber-200/80 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800">
                                    Status: {{ ucfirst($barang->status) }}
                                </span>
                            @endif
                        </div>

                        <h1 class="mt-3 text-2xl font-semibold tracking-tight text-ink">{{ $barang->nama_barang }}</h1>

                        <dl class="mt-4 grid grid-cols-1 gap-3 rounded-xl border border-[#e7ebf2] bg-[#f7f8fb] p-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-medium text-ink-muted">Lokasi Ditemukan</dt>
                                <dd class="mt-0.5 text-sm font-medium text-ink">{{ $barang->lokasi_ditemukan }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-ink-muted">Tanggal Ditemukan</dt>
                                <dd class="mt-0.5 text-sm font-medium tabular-nums text-ink">{{ $barang->tanggal_ditemukan->format('d F Y') }}</dd>
                            </div>
                        </dl>

                        <div class="mt-5">
                            <h2 class="text-sm font-semibold text-ink">Deskripsi Barang</h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#3d4b60]">{{ $barang->deskripsi }}</p>
                        </div>

                        <div class="mt-5 rounded-xl border border-[#e7ebf2] bg-[#f7f8fb] p-4 text-xs leading-relaxed text-ink-muted">
                            <strong class="font-semibold text-ink">Informasi Pengambilan:</strong>
                            Seluruh barang temuan disimpan di <strong>Pos Keamanan Utama UNEJ</strong> (Gerbang Utama, 07.00 – 21.00 WIB). Siapkan KTM asli atau bukti kepemilikan saat pengambilan.
                        </div>
                    </div>

                    @php
                        $waText = urlencode("Halo Petugas Pos Keamanan UNEJ, saya ingin menanyakan barang temuan: {$barang->nama_barang} (ID #{$barang->id}).");
                    @endphp

                    <div class="mt-6 flex flex-wrap gap-3 border-t border-[#e7ebf2] pt-5">
                        @if ($barang->status === 'tersedia')
                            @auth
                                @if (auth()->user()->role === 'mahasiswa')
                                    <a href="#"
                                        class="inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 active:scale-[0.98]">
                                        Ajukan Klaim Kepemilikan
                                    </a>
                                @endif
                            @endauth
                            <a href="https://wa.me/6281234567890?text={{ $waText }}" target="_blank"
                                class="inline-flex items-center justify-center rounded-xl border border-[#d7dde7] bg-white px-4 py-2.5 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#f7f8fb] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink-navy/30">
                                Hubungi Pos via WhatsApp (Non-UNEJ)
                            </a>
                        @else
                            <span class="inline-flex items-center rounded-xl bg-[#f3f5f8] px-4 py-2.5 text-sm font-medium text-ink-muted">
                                Barang Sudah Tidak Tersedia
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
