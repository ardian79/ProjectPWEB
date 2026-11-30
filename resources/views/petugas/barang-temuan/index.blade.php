@extends('layouts.app')
@section('title', 'Kelola Barang Temuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Manajemen Barang Temuan</h4>
    <a href="{{ route('petugas.barang-temuan.create') }}" class="btn btn-success">+ Tambah Barang Temuan</a>
</div>

<form method="GET" action="{{ route('petugas.barang-temuan.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama atau lokasi..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="kategori_id" class="form-select">
            <option value="">-- Semua Kategori --</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">-- Semua Status --</option>
            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="diklaim" {{ request('status') == 'diklaim' ? 'selected' : '' }}>Diklaim</option>
            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi & Tanggal</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangTemuan as $item)
                <tr>
                    <td><img src="{{ asset('storage/' . $item->foto_barang) }}" width="60" height="60" class="rounded" style="object-fit: cover;"></td>
                    <td class="fw-semibold">{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td class="small">{{ $item->lokasi_ditemukan }}<br><span class="text-muted">{{ $item->tanggal_ditemukan->format('d M Y') }}</span></td>
                    <td>
                        @if($item->status === 'tersedia')
                            <span class="badge bg-success">Tersedia</span>
                        @elseif($item->status === 'diklaim')
                            <span class="badge bg-warning text-dark">Diklaim</span>
                        @else
                            <span class="badge bg-secondary">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($item->status !== 'dikembalikan')
                            <form action="{{ route('petugas.barang-temuan.dikembalikan', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai barang sudah dikembalikan langsung?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-primary">Tandai Dikembalikan</button>
                            </form>
                        @endif
                        <a href="{{ route('petugas.barang-temuan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('petugas.barang-temuan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data barang temuan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data barang temuan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $barangTemuan->links('pagination::bootstrap-5') }}
</div>
@endsection
