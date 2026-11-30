<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\BarangTemuan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangTemuanController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangTemuan::with('kategori')->latest('id');

        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "\%{$search}%")
                  ->orWhere('lokasi_ditemukan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id',$request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }

        $barangTemuan = $query->paginate(10)->withQueryString();$kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('petugas.barang-temuan.index', compact('barangTemuan', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('petugas.barang-temuan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'kategori_id'       => 'required|exists:kategori,id',
            'nama_barang'       => 'required|string|max:255',
            'lokasi_ditemukan'  => 'required|string|max:150',
            'tanggal_ditemukan' => 'required|date',
            'deskripsi'         => 'required|string',
            'foto_barang'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['foto_barang'] = $request->file('foto_barang')->store('barang-temuan', 'public');$validated['status'] = 'tersedia';

        BarangTemuan::create($validated);

        return redirect()->route('petugas.barang-temuan.index')
            ->with('success', 'Data barang temuan berhasil ditambahkan.');
    }

    public function edit(BarangTemuan $barangTemuan)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('petugas.barang-temuan.edit', compact('barangTemuan', 'kategoris'));
    }

    public function update(Request $request, BarangTemuan$barangTemuan)
    {
        $validated =$request->validate([
            'kategori_id'       => 'required|exists:kategori,id',
            'nama_barang'       => 'required|string|max:255',
            'lokasi_ditemukan'  => 'required|string|max:150',
            'tanggal_ditemukan' => 'required|date',
            'deskripsi'         => 'required|string',
            'foto_barang'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_barang')) {
            if ($barangTemuan->foto_barang && Storage::disk('public')->exists($barangTemuan->foto_barang)) {
                Storage::disk('public')->delete($barangTemuan->foto_barang);
            }
            $validated['foto_barang'] =$request->file('foto_barang')->store('barang-temuan', 'public');
        }

        $barangTemuan->update($validated);

        return redirect()->route('petugas.barang-temuan.index')
            ->with('success', 'Data barang temuan berhasil diperbarui.');
    }

    public function markDikembalikan(BarangTemuan $barangTemuan)
    {
        $barangTemuan->update(['status' => 'dikembalikan']);

        return back()->with('success', 'Status barang diubah menjadi dikembalikan.');
    }

    public function destroy(BarangTemuan $barangTemuan)
    {
        if ($barangTemuan->foto_barang && Storage::disk('public')->exists($barangTemuan->foto_barang)) {
            Storage::disk('public')->delete($barangTemuan->foto_barang);
        }

        $barangTemuan->delete();

        return redirect()->route('petugas.barang-temuan.index')
            ->with('success', 'Data barang temuan berhasil dihapus.');
    }
}
