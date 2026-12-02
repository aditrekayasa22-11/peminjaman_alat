<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    // Tabel pengembalian hanya punya kolom created_at.
    const UPDATED_AT = null;

    protected $fillable = [
        'id_peminjaman',
        'tanggal_kembali',
        'kondisi_kembali',
        'terlambat',
        'denda',
        'status_pembayaran',
        'tanggal_bayar',
        'keterangan',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }
}
