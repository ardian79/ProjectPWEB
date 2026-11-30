@extends('layouts.petugas')

@section('title', 'Kelola Barang Temuan')
@section('header', 'Manajemen Barang Temuan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-2xl border border-[#e7ebf2] bg-white p-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-ink">Daftar Barang Temuan</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Kelola inventaris barang temuan yang diamankan di Pos Keamanan Utama UNEJ.</p>
            </div>
            <a href="{{ route('petugas.barang-temuan.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 active:scale-[0.98]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Barang Temuan
            </a>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('petugas.barang-temuan.index') }}"
            class="grid grid-cols-1 gap-3 rounded-2xl border border-[#e7ebf2] bg-white p-4 sm:grid-cols-12">
            <div class="sm:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau lokasi..."
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
            </div>
            <div class="sm:col-span-3">
                <select name="kategori_id"
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3">
                <select name="status"
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                    <option value="diklaim" @selected(request('status') === 'diklaim')>Diklaim</option>
                    <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-xl bg-ink-navy px-4 py-2.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-ink-deep">
                    Filter
                </button>
            </div>
        </form>

        {{-- Tabel Data --}}
        <div class="overflow-hidden rounded-2xl border border-[#e7ebf2] bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e7ebf2] text-left text-sm">
                    <thead class="bg-[#f7f8fb] text-xs font-medium text-ink-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3">Barang</th>
                            <th scope="col" class="px-5 py-3">Lokasi &amp; Tanggal</th>
                            <th scope="col" class="px-5 py-3 text-center">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e7ebf2] bg-white">
                        @forelse ($barangTemuan as $item)
                            <tr class="transition-colors duration-150 hover:bg-[#f7f8fb]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}"
                                            class="h-12 w-12 shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0">
                                            <p class="font-medium text-ink">{{ $item->nama_barang }}</p>
                                            <p class="text-xs text-ink-muted">{{ $item->kategori->nama_kategori ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-[#3d4b60]">
                                    <p class="font-medium text-ink">{{ $item->lokasi_ditemukan }}</p>
                                    <p class="text-xs tabular-nums text-ink-muted">{{ $item->tanggal_ditemukan->format('d M Y') }}</p>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    @if ($item->status === 'tersedia')
                                        <span class="inline-flex items-center rounded-lg bg-[#e8eef6] px-2.5 py-1 text-xs font-medium text-ink-navy">
                                            Tersedia
                                        </span>
                                    @elseif ($item->status === 'diklaim')
                                        <span class="inline-flex items-center rounded-lg border border-amber-200/80 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800">
                                            Diklaim
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-lg bg-[#f3f5f8] px-2.5 py-1 text-xs font-medium text-[#3d4b60]">
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if ($item->status !== 'dikembalikan')
                                            <form action="{{ route('petugas.barang-temuan.dikembalikan', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Tandai barang sudah dikembalikan langsung ke pemilik?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center rounded-lg bg-[#e8eef6] px-2.5 py-1.5 text-xs font-medium text-ink-navy transition-colors hover:bg-[#dce5f2]">
                                                    Selesai
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('petugas.barang-temuan.edit', $item->id) }}" title="Edit"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#d7dde7] bg-white text-ink transition-colors hover:bg-[#f3f5f8]">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zM19.5 7.125L16.862 4.487" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('petugas.barang-temuan.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus data barang temuan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#f3c3c0] bg-white text-[#b42318] transition-colors hover:border-brand hover:bg-[#fef3f2]">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center text-sm text-ink-muted">
                                    Belum ada data barang temuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $barangTemuan->links() }}
        </div>
    </div>
@endsection
