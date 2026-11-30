<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';

    public $timestamps = false; // karena tabel alat tidak punya created_at & updated_at

    protected $fillable = [
        'id_kategori',
        'kode_alat',
        'nama_alat',
        'jumlah',
        'kondisi',
        'lokasi',
        'keterangan',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_alat');
    }
}
