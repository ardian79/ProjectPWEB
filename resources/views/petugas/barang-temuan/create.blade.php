@extends('layouts.petugas')

@section('title', 'Tambah Barang Temuan')
@section('header', 'Tambah Barang Temuan Baru')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl border border-[#e7ebf2] bg-white p-6">
        <form action="{{ route('petugas.barang-temuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="nama_barang" class="mb-1.5 block text-sm font-medium text-ink">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required
                    placeholder="Contoh: Tumbler Corkcicle Hitam"
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                @error('nama_barang') <p class="mt-1 text-xs text-[#b42318]">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="kategori_id" class="mb-1.5 block text-sm font-medium text-ink">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required
                        class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <p class="mt-1 text-xs text-[#b42318]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal_ditemukan" class="mb-1.5 block text-sm font-medium text-ink">Tanggal Ditemukan</label>
                    <input type="date" id="tanggal_ditemukan" name="tanggal_ditemukan"
                        value="{{ old('tanggal_ditemukan', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                        class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm tabular-nums text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                    @error('tanggal_ditemukan') <p class="mt-1 text-xs text-[#b42318]">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="lokasi_ditemukan" class="mb-1.5 block text-sm font-medium text-ink">Lokasi Ditemukan</label>
                <input type="text" id="lokasi_ditemukan" name="lokasi_ditemukan" value="{{ old('lokasi_ditemukan') }}" required
                    placeholder="Contoh: Gedung CDAST Lantai 2"
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">
                @error('lokasi_ditemukan') <p class="mt-1 text-xs text-[#b42318]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi &amp; Ciri-Ciri</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" required
                    placeholder="Jelaskan warna, merek, atau ciri fisik barang temuan"
                    class="w-full rounded-xl border border-[#d7dde7] bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition-colors duration-150 focus:border-ink-navy focus:ring-4 focus:ring-ink-navy/10">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="mt-1 text-xs text-[#b42318]">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="foto_barang" class="mb-1.5 block text-sm font-medium text-ink">Foto Barang (Wajib)</label>
                <input type="file" id="foto_barang" name="foto_barang" accept=".jpg,.jpeg,.png,.webp" required
                    class="w-full rounded-xl border border-[#d7dde7] px-3 py-2 text-sm text-[#3d4b60] file:mr-3 file:rounded-lg file:border-0 file:bg-[#f3f5f8] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-ink hover:file:bg-[#e7ebf2]">
                <p class="mt-1 text-xs text-ink-muted">Format JPG, PNG, atau WEBP maksimal 2MB.</p>
                @error('foto_barang') <p class="mt-1 text-xs text-[#b42318]">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-2 border-t border-[#e7ebf2] pt-4">
                <a href="{{ route('petugas.barang-temuan.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#d7dde7] bg-white px-4 py-2.5 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#f7f8fb]">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2.5 text-sm font-medium text-white transition-colors duration-150 hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 active:scale-[0.98]">
                    Simpan Barang Temuan
                </button>
            </div>
        </form>
    </div>
@endsection
