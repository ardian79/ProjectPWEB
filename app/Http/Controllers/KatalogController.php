<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangTemuan::with('kategori')
            ->where('status', 'tersedia')
            ->latest('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "\%{$search}%")
                    ->orWhere('lokasi_ditemukan', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangTemuan = $query->paginate(12)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $totalTersedia = BarangTemuan::where('status', 'tersedia')->count();

        return view('home.index', compact('barangTemuan', 'kategoris', 'totalTersedia'));
    }

    public function show($id)
    {
        $barang = BarangTemuan::with('kategori')->findOrFail($id);

        return view('landing.detail-barang', compact('barang'));
    }
}
