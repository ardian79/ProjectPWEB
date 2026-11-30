@extends('layouts.app')
@section('title', 'Edit Barang Temuan')

@section('content')
<div class="card shadow-sm col-lg-8 mx-auto">
    <div class="card-header bg-white fw-bold">Edit Barang Temuan</div>
    <div class="card-body">
        <form action="{{ route('petugas.barang-temuan.update', $barangTemuan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang', $barangTemuan->nama_barang) }}" required>
                @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $barangTemuan->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Ditemukan</label>
                    <input type="date" name="tanggal_ditemukan" class="form-control @error('tanggal_ditemukan') is-invalid @enderror" value="{{ old('tanggal_ditemukan', $barangTemuan->tanggal_ditemukan->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Lokasi Ditemukan</label>
                <input type="text" name="lokasi_ditemukan" class="form-control @error('lokasi_ditemukan') is-invalid @enderror" value="{{ old('lokasi_ditemukan', $barangTemuan->lokasi_ditemukan) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Barang</label>
                <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $barangTemuan->deskripsi) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Ganti Foto Barang (Opsional)</label><br>
                <img src="{{ asset('storage/' . $barangTemuan->foto_barang) }}" width="120" class="rounded mb-2 border">
                <input type="file" name="foto_barang" class="form-control @error('foto_barang') is-invalid @enderror" accept="image/*">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('petugas.barang-temuan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
