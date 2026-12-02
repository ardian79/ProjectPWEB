<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use App\Models\LaporanKehilangan;
use App\Models\User;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->query('tab') === 'hilang' ? 'hilang' : 'temuan';
        $isHilang = $activeTab === 'hilang';

        $isPetugas = auth()->check() && auth()->user()->role === 'petugas';
        $laporUrl = auth()->check() ? route('mahasiswa.laporan.index') : route('login');

        if ($isHilang) {
            $query = LaporanKehilangan::with(['kategori', 'pengguna'])
                ->where('status', 'dicari')
                ->latest('id');
        } else {
            $query = BarangTemuan::with('kategori')
                ->where('status', 'tersedia')
                ->latest('id');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search, $isHilang) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere($isHilang ? 'lokasi_hilang' : 'lokasi_ditemukan', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $items = $query->paginate(6)->withQueryString();

        if ($isHilang) {
            $items->getCollection()->transform(function ($item) {
                $noHp = $item->pengguna?->no_hp;
                if ($noHp) {
                    $cleanHp = preg_replace('/[^0-9]/', '', $noHp);
                    if (str_starts_with($cleanHp, '0')) {
                        $cleanHp = '62' . substr($cleanHp, 1);
                    }
                    $pesan = urlencode("Halo {$item->pengguna->nama}, saya melihat laporan kehilangan *{$item->nama_barang}* di FindIT UNEJ.");
                    $item->wa_url = "https://wa.me/{$cleanHp}?text={$pesan}";
                } else {
                    $item->wa_url = null;
                }
                return $item;
            });
        }

        $petugas = User::where('role', 'petugas')->whereNotNull('no_hp')->first();
        $waPetugas = null;
        if ($petugas && $petugas->no_hp) {
            $cleanPetugasHp = preg_replace('/[^0-9]/', '', $petugas->no_hp);
            $waPetugas = str_starts_with($cleanPetugasHp, '0')
                ? '62' . substr($cleanPetugasHp, 1)
                : $cleanPetugasHp;
        }

        $temuanUrl = route('home', array_merge($request->except(['tab', 'page']), ['tab' => 'temuan']));
        $hilangUrl = route('home', array_merge($request->except(['tab', 'page']), ['tab' => 'hilang']));
        $resetUrl = route('home', ['tab' => $activeTab]);

        $currentPage = $items->currentPage();
        $lastPage = $items->lastPage();
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $currentPage + 2);

        $pages = [];
        for ($i = $startPage; $i <= $endPage; $i++) {
            $pages[] = [
                'number' => $i,
                'url' => $items->url($i),
                'active' => $i === $currentPage,
            ];
        }

        $prevUrl = $items->previousPageUrl();
        $nextUrl = $items->nextPageUrl();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('home.index', compact(
            'activeTab',
            'isHilang',
            'isPetugas',
            'laporUrl',
            'items',
            'kategori',
            'waPetugas',
            'temuanUrl',
            'hilangUrl',
            'resetUrl',
            'lastPage',
            'startPage',
            'endPage',
            'pages',
            'prevUrl',
            'nextUrl'
        ));
    }

    public function show($id)
    {
        $barang = BarangTemuan::with('kategori')->findOrFail($id);

        return view('home.detail-barang', compact('barang'));
    }
}
