@extends('layouts.app')

@section('title', 'Katalog Barang Temuan - FindIT UNEJ')

@section('content')
    <div class="mx-auto max-w-290 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Hero Banner --}}
        <div class="mb-8 rounded-2xl border border-[#e7ebf2] bg-white p-6 sm:p-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-8">
                    <span class="inline-flex items-center rounded-lg bg-brand-soft px-2.5 py-1 text-xs font-medium text-brand">
                        Lost &amp; Found Universitas Jember
                    </span>
                    <h1 class="mt-3 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                        Kehilangan Barang di Area Kampus?
                    </h1>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted sm:text-base">
                        Cek katalog barang temuan yang diamankan di Pos Keamanan Utama UNEJ. Saat ini tersedia
                        <strong class="font-semibold text-ink tabular-nums">{{ $totalTersedia }}</strong> barang yang menunggu diambil pemiliknya.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-2.5">
                        <a href="{{ route('mahasiswa.laporan.index') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 active:scale-[0.98]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Buat Laporan Kehilangan
                        </a>
                        <a href="#katalog-temuan"
                            class="inline-flex items-center justify-center rounded-xl border border-[#d7dde7] bg-white px-4 py-2.5 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#f7f8fb] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink-navy/30">
                            Jelajahi Katalog
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#e7ebf2] bg-[#f7f8fb] p-5 lg:col-span-4">
                    <h2 class="text-sm font-semibold text-ink">Alur Pengambilan Barang</h2>
                    <ol class="mt-3 space-y-2.5 text-xs text-ink-muted">
                        <li class="flex items-start gap-2">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white text-[11px] font-semibold text-ink border border-[#d7dde7]">1</span>
                            <span>Cari barang pada katalog temuan di bawah ini.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white text-[11px] font-semibold text-ink border border-[#d7dde7]">2</span>
                            <span>Cocokkan ciri barang, lokasi, dan tanggal ditemukan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white text-[11px] font-semibold text-ink border border-[#d7dde7]">3</span>
                            <span>Ajukan klaim (Mahasiswa) atau hubungi Pos Keamanan via WhatsApp (Non-UNEJ).</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <form id="katalog-temuan" method="GET" action="{{ route('landing') }}"
            class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-[#e7ebf2] bg-white p-4 sm:grid-cols-12">
            <div class="sm:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama barang, lokasi ditemukan, atau deskripsi..."
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
            </div>
            <div class="sm:col-span-4">
                <select name="kategori_id"
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-ink-navy px-4 py-2.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-ink-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ink-navy/30">
                    Cari Barang
                </button>
            </div>
        </form>

        {{-- Grid Katalog --}}
        @if ($barangTemuan->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#d7dde7] bg-white px-6 py-16 text-center">
                <h2 class="text-base font-semibold text-ink">Barang temuan tidak ditemukan</h2>
                <p class="mt-1 text-sm text-ink-muted">Belum ada barang temuan tersedia yang sesuai kata kunci atau kategori pilihan Anda.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($barangTemuan as $item)
                    <div class="group flex flex-col overflow-hidden rounded-2xl border border-[#e7ebf2] bg-white transition duration-200 hover:-translate-y-0.5 hover:border-[#cfd6e2] hover:shadow-card">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#f3f5f8]">
                            <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}"
                                loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </div>
                        <div class="flex flex-1 flex-col p-4">
                            <span class="self-start rounded-lg bg-[#f3f5f8] px-2.5 py-1 text-xs font-medium text-[#3d4b60]">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </span>
                            <h3 class="mt-2.5 line-clamp-1 text-base font-semibold text-ink">
                                {{ $item->nama_barang }}
                            </h3>
                            <p class="mt-1.5 line-clamp-1 text-xs text-ink-muted">
                                Lokasi: {{ $item->lokasi_ditemukan }}
                            </p>
                            <p class="mt-0.5 text-xs tabular-nums text-ink-muted">
                                Ditemukan: {{ $item->tanggal_ditemukan->format('d M Y') }}
                            </p>
                            <div class="mt-4 pt-2">
                                <a href="{{ route('barang-temuan.show', $item->id) }}"
                                    class="inline-flex w-full items-center justify-center rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2 text-xs font-medium text-ink transition-colors duration-150 hover:border-ink-navy hover:bg-[#f7f8fb] hover:text-ink-navy">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $barangTemuan->links() }}
            </div>
        @endif
    </div>
@endsection
