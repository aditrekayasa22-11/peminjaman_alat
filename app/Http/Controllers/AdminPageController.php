<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use Illuminate\Http\Response;

class AdminPageController extends Controller
{
    public function laporan()
    {
        return view('laporan', $this->reportData());
    }

    public function laporanWord(): Response
    {
        return response()->view('laporan-word', $this->reportData(), 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-peminjaman-alat.doc"',
        ]);
    }

    public function logAktivitas()
    {
        $logs = LogAktivitas::with('user')->latest('waktu')->paginate(30);

        return view('log-aktivitas', compact('logs'));
    }

    public function pengaturan()
    {
        return view('pengaturan');
    }

    private function reportData(): array
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat', 'pengembalian'])
            ->latest('id_peminjaman')->get();

        return [
            'alat' => Alat::with('kategori')->orderBy('nama_alat')->get(),
            'peminjaman' => $peminjaman,
            'ringkasan' => [
                'jumlah_alat' => Alat::count(),
                'total_stok_tersedia' => Alat::sum('jumlah'),
                'menunggu' => $peminjaman->where('status', 'menunggu')->count(),
                'disetujui' => $peminjaman->where('status', 'disetujui')->count(),
                'dikembalikan' => $peminjaman->where('status', 'dikembalikan')->count(),
                'total_denda' => $peminjaman->sum(fn ($item) => $item->pengembalian?->denda ?? 0),
            ],
        ];
    }
}
