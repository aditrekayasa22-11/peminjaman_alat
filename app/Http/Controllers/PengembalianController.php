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
        $query = Peminjaman::with(['user', 'detail.alat'])->where('status', 'disetujui');
        $totalMenunggu = (clone $query)->count();
        $terlambat = (clone $query)->whereDate('tanggal_rencana_kembali', '<', now()->toDateString())->count();
        $peminjaman = $query->latest('id_peminjaman')->paginate(20);

        return view('pengembalian', compact('peminjaman', 'totalMenunggu', 'terlambat'));
    }

    public function kembalikan(Request $request, $id)
    {
        abort_unless(in_array(Auth::user()->role, ['petugas', 'admin'], true), 403);
        $request->validate([
            'kondisi_kembali' => 'required|in:baik,rusak',
        ]);
        DB::transaction(function () use ($id, $request) {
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
                'terlambat' => $hariTerlambat, 'denda' => $denda, 'kondisi_kembali' => $request->kondisi_kembali,
            ]);
            $peminjaman->update(['status' => 'dikembalikan']);
            LogAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => "Peminjaman #{$id} dikembalikan (kondisi: {$request->kondisi_kembali}); denda Rp{$denda}", 'waktu' => now()]);
        });

        return redirect()
            ->route('pengembalian.index')
            ->with('success', 'Alat berhasil dikembalikan.');
    }

    public function bayarDendaSaya($id)
    {
        abort_unless(Auth::user()->role === 'peminjam', 403);

        $pengembalian = Pengembalian::with('peminjaman')
            ->whereHas('peminjaman', fn ($q) => $q->where('id_user', Auth::id()))
            ->where('id_peminjaman', $id)
            ->firstOrFail();

        abort_unless((int) $pengembalian->denda > 0, 422, 'Transaksi ini tidak memiliki denda.');
        abort_unless($pengembalian->status_pembayaran !== 'lunas', 422, 'Denda sudah ditandai lunas.');

        $pengembalian->update([
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => now(),
        ]);

        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => "Peminjam membayar denda peminjaman #{$id}",
            'waktu' => now(),
        ]);

        return redirect()->route('pengembalian.saya')->with('success', 'Pembayaran denda berhasil dicatat.');
    }

    public function tandaiLunas($id)
    {
        abort_unless(in_array(Auth::user()->role, ['petugas', 'admin'], true), 403);

        DB::transaction(function () use ($id) {
            $pengembalian = Pengembalian::where('id_peminjaman', $id)->lockForUpdate()->firstOrFail();
            abort_if((int) $pengembalian->denda <= 0, 422, 'Transaksi ini tidak memiliki denda.');

            if ($pengembalian->status_pembayaran !== 'lunas') {
                $pengembalian->update([
                    'status_pembayaran' => 'lunas',
                    'tanggal_bayar' => now(),
                ]);
                LogAktivitas::create([
                    'id_user' => Auth::id(),
                    'aktivitas' => "Denda peminjaman #{$id} ditandai lunas",
                    'waktu' => now(),
                ]);
            }
        });

        return redirect()->route('transaksi.index')->with('success', 'Pembayaran denda berhasil dicatat sebagai lunas.');
    }
};
