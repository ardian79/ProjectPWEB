<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangTemuan extends Model
{
    use HasFactory;

    protected $table = 'barang_temuan';

    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'lokasi_ditemukan',
        'tanggal_ditemukan',
        'deskripsi',
        'foto_barang',
        'status',
    ];

    protected $casts = [
        'tanggal_ditemukan' => 'date',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function klaim(): HasMany
    {
        return $this->hasMany(Klaim::class, 'barang_temuan_id');
    }
}
