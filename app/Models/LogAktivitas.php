<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';

    public $timestamps = false; // pakai kolom 'waktu' sendiri

    protected $fillable = [
        'id_user',
        'aktivitas',
        'waktu',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
