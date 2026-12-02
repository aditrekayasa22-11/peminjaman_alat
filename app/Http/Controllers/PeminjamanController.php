<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\LogAktivitas;

class PeminjamanController extends Controller
{
    public function index()
    {
        $query = Peminjaman::with(['user', 'detail.alat', 'pengembalian']);
        if (Auth::user()->role === 'peminjam') {
            $query->where('id_user', Auth::id());
        }
        $peminjaman = $query
            ->latest('id_peminjaman')
            ->paginate(20);

        return view('peminjaman', compact('peminjaman'));
    }

    public function create()
    {
        $alat = Alat::select(['id_alat', 'kode_alat', 'nama_alat', 'jumlah'])
            ->where('jumlah', '>', 0)->where('kondisi', 'baik')->orderBy('nama_alat')->get();
        $alatCatalog = $alat->map(function (Alat $item) {
            return [
                'id' => (string) $item->id_alat,
                'code' => $item->kode_alat,
                'name' => $item->nama_alat,
                'stock' => (int) $item->jumlah,
            ];
        })->values()->all();

        return view('peminjaman-create', compact('alat', 'alatCatalog'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal_pinjam'          => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan'              => 'nullable|string',
            'alat'                    => 'required|array|min:1',
            'alat.*.id_alat'          => 'required|exists:alat,id_alat|distinct',
            'alat.*.jumlah'           => 'required|integer|min:1',
        ]);
        abort_unless(Auth::user()->role === 'peminjam', 403);
        abort_if(Peminjaman::where('id_user', Auth::id())->whereIn('status', ['menunggu', 'disetujui'])->count() >= 3, 422, 'Maksimal 3 peminjaman aktif.');
        DB::transaction(function () use ($data) {
            $peminjaman = Peminjaman::create([
                'id_user' => Auth::id(), 'tanggal_pinjam' => $data['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $data['tanggal_rencana_kembali'], 'status' => 'menunggu',
                'keterangan' => $data['keterangan'] ?? null,
            ]);
            foreach ($data['alat'] as $item) $peminjaman->detail()->create($item);
            LogAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => "Pengajuan peminjaman #{$peminjaman->id_peminjaman} dibuat", 'waktu' => now()]);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])->findOrFail($id);
        return view('peminjaman-show', compact('peminjaman'));
    }

    public function struk($id)
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat', 'pengembalian'])
            ->findOrFail($id);
        abort_unless(Auth::user()->role !== 'peminjam' || (int) $peminjaman->id_user === (int) Auth::id(), 403);

        return view('peminjaman-struk', compact('peminjaman'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);
        abort_unless(in_array(Auth::user()->role, ['petugas', 'admin'], true), 403);
        DB::transaction(function () use ($request, $id) {
            $peminjaman = Peminjaman::with('detail')->lockForUpdate()->findOrFail($id);
            abort_unless($peminjaman->status === 'menunggu', 422, 'Status hanya dapat diubah dari menunggu.');
            if ($request->status === 'disetujui') {
                foreach ($peminjaman->detail as $detail) {
                    $alat = Alat::whereKey($detail->id_alat)->lockForUpdate()->firstOrFail();
                    abort_if($alat->kondisi !== 'baik' || $alat->jumlah < $detail->jumlah, 422, 'Stok alat tidak mencukupi.');
                    $alat->decrement('jumlah', $detail->jumlah);
                }
                $peminjaman->tanggal_disetujui = now()->toDateString();
            }
            $peminjaman->status = $request->status;
            $peminjaman->save();
            LogAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => "Status peminjaman #{$id} berubah menjadi {$request->status}", 'waktu' => now()]);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Status peminjaman berhasil diubah.');
    }

    public function pengembalianSaya()
    {
        $pengembalian = Pengembalian::with(['peminjaman.detail.alat', 'peminjaman.user'])
            ->whereHas('peminjaman', fn ($q) => $q->where('id_user', Auth::id()))
            ->latest('id_pengembalian')
            ->paginate(20);

        return view('pengembalian-saya', compact('pengembalian'));
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (Auth::user()->role === 'peminjam') {
            abort_unless((int) $peminjaman->id_user === (int) Auth::id(), 403, 'Anda hanya dapat membatalkan pengajuan sendiri.');
            abort_unless(in_array($peminjaman->status, ['menunggu', 'ditolak'], true), 422, 'Hanya pengajuan yang menunggu atau ditolak yang dapat dibatalkan.');
            $action = 'membatalkan';
        } else {
            abort_unless(in_array(Auth::user()->role, ['petugas', 'admin'], true), 403);
            abort_unless($peminjaman->status === 'menunggu' || $peminjaman->status === 'ditolak', 422, 'Peminjaman aktif tidak dapat dihapus.');
            $action = 'menghapus';
        }

        // Kembalikan stok jika status disetujui (jika sebelumnya pernah disetujui lalu dibatalkan)
        if ($peminjaman->status === 'disetujui') {
            foreach ($peminjaman->detail as $detail) {
                Alat::whereKey($detail->id_alat)->increment('jumlah', $detail->jumlah);
            }
        }

        DB::transaction(function () use ($peminjaman, $action) {
            LogAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => "Pengajuan peminjaman #{$peminjaman->id_peminjaman} {$action} oleh " . Auth::user()->nama, 'waktu' => now()]);
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil ' . $action . '.');
    }

    public function perpanjang(Request $request, $id)
    {
        abort_unless(Auth::user()->role === 'peminjam', 403);

        $peminjaman = Peminjaman::where('id_user', Auth::id())->findOrFail($id);
        abort_unless($peminjaman->status === 'disetujui', 422, 'Hanya peminjaman yang disetujui yang dapat diperpanjang.');
        abort_unless(is_null($peminjaman->pengembalian), 422, 'Peminjaman yang sudah dikembalikan tidak dapat diperpanjang.');

        $request->validate([
            'tanggal_rencana_kembali_baru' => 'required|date|after:tanggal_rencana_kembali',
        ]);

        $peminjaman->update([
            'tanggal_rencana_kembali' => $request->tanggal_rencana_kembali_baru,
        ]);

        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => "Permintaan perpanjangan peminjaman #{$peminjaman->id_peminjaman} ke {$request->tanggal_rencana_kembali_baru}",
            'waktu' => now(),
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Tanggal pengembalian berhasil diperpanjang.');
    }
}
