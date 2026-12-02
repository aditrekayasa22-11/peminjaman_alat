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
        if (auth()->user()->role === 'peminjam') {
            $peminjamanSaya = Peminjaman::with(['detail.alat', 'pengembalian'])
                ->where('id_user', auth()->id())->latest('id_peminjaman')->take(5)->get();
            $ringkasanSaya = [
                'total' => Peminjaman::where('id_user', auth()->id())->count(),
                'menunggu' => Peminjaman::where('id_user', auth()->id())->where('status', 'menunggu')->count(),
                'dipinjam' => Peminjaman::where('id_user', auth()->id())->where('status', 'disetujui')->count(),
                'denda' => \App\Models\Pengembalian::whereHas('peminjaman', fn ($query) => $query->where('id_user', auth()->id()))->sum('denda'),
            ];
            return view('dashboard-peminjam', compact('peminjamanSaya', 'ringkasanSaya'));
        }

        if (auth()->user()->role === 'admin') {
            return view('dashboard-admin', [
                'total_alat' => Alat::sum('jumlah'),
                'total_user' => User::count(),
                'total_petugas' => User::where('role', 'petugas')->count(),
                'total_peminjam' => User::where('role', 'peminjam')->count(),
                'blocked_user' => User::where('is_active', false)->count(),
                'menunggu' => Peminjaman::where('status', 'menunggu')->count(),
                'total_denda' => \App\Models\Pengembalian::sum('denda'),
                'log_terbaru' => LogAktivitas::with('user')->latest('waktu')->take(6)->get(),
            ]);
        }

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
