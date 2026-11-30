<?php

namespace App\Models;

<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> 8ae673d6a8b3dd7d7800a2a0491a0460a7d0d0a7
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
<<<<<<< HEAD
    protected $table = 'kategori';
    protected $fillable = ['nama_kategori'];
}
=======
    use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
    ];

// TODO-MERGE: aktifkan setelah model BarangTemuan (Modul 3) dan LaporanKehilangan (Modul 2) digabung
//     public function barangTemuan()
//     {
//         return $this->hasMany(BarangTemuan::class, 'kategori_id');
//     }

//     public function laporanKehilangan()
//     {
//         return $this->hasMany(LaporanKehilangan::class, 'kategori_id');
//     }
}
>>>>>>> 8ae673d6a8b3dd7d7800a2a0491a0460a7d0d0a7
