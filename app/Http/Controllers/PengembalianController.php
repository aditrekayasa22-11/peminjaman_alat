<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])
            ->where('status', 'disetujui')->latest('id_peminjaman')->get();

        return view('pengembalian', compact('peminjaman'));
    }

    public function kembalikan($id)
    {
        abort_unless(Auth::user()->role === 'admin', 403);
        DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::with('detail')->lockForUpdate()->findOrFail($id);
            abort_unless($peminjaman->status === 'disetujui', 422, 'Peminjaman tidak berstatus disetujui.');
            $today = Carbon::today();
            $hariTerlambat = max(0, (int) Carbon::parse($peminjaman->tanggal_rencana_kembali)->diffInDays($today, false));
            $denda = 0;
            foreach ($peminjaman->detail as $detail) {
                Alat::whereKey($detail->id_alat)->lockForUpdate()->firstOrFail()->increment('jumlah', $detail->jumlah);
                $denda += $hariTerlambat * 2000 * $detail->jumlah;
            }
            Pengembalian::create([
                'id_peminjaman' => $peminjaman->id_peminjaman, 'tanggal_kembali' => $today->toDateString(),
                'terlambat' => $hariTerlambat, 'denda' => $denda, 'kondisi_kembali' => 'baik',
            ]);
            $peminjaman->update(['status' => 'dikembalikan']);
            LogAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => "Peminjaman #{$id} dikembalikan; denda Rp{$denda}", 'waktu' => now()]);
        });

        return redirect()
            ->route('pengembalian.index')
            ->with('success', 'Alat berhasil dikembalikan.');
    }
};
