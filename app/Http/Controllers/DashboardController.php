<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_alat'        => Alat::sum('jumlah'),
            'total_kategori'    => Kategori::count(),
            'total_user'        => User::count(),
            'menunggu'          => Peminjaman::where('status', 'menunggu')->count(),
            'dipinjam'          => Peminjaman::where('status', 'disetujui')->count(),
            'selesai'           => Peminjaman::where('status', 'dikembalikan')->count(),
            'peminjaman_terbaru'=> Peminjaman::with('user')->latest()->take(5)->get(),
            'aktivitas_terbaru' => LogAktivitas::with('user')->latest('waktu')->take(5)->get(),
        ];

        return view('dashboard', $data);
    }
}
