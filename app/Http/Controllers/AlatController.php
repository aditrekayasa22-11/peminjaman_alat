<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\DetailPeminjaman;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    public function index()
    {
        $query = Alat::with('kategori')->orderBy('nama_alat');
        if (auth()->user()->role === 'peminjam') {
            $query->where('jumlah', '>', 0)->where('kondisi', 'baik');
        }
        $alat = $query->paginate(20)->withQueryString();

        return view('alat', compact('alat'));
    }

    public function barcode(\Illuminate\Http\Request $request)
    {
        $query = Alat::with('kategori')->orderBy('nama_alat');
        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(fn ($q) => $q->where('kode_alat', 'like', "%{$term}%")->orWhere('nama_alat', 'like', "%{$term}%"));
        }
        if ($request->filled('kategori')) $query->where('id_kategori', $request->kategori);
        if ($request->filled('kondisi')) $query->where('kondisi', $request->kondisi);
        $alat = $query->get();
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $dipinjam = DetailPeminjaman::whereHas('peminjaman', fn ($q) => $q->where('status', 'disetujui'))
            ->selectRaw('id_alat, SUM(jumlah) as total')->groupBy('id_alat')->pluck('total', 'id_alat');

        return view('barcode-admin', compact('alat', 'kategori', 'dipinjam'));
    }

    public function create()
    {
        abort_unless(in_array(auth()->user()->role, ['petugas', 'admin'], true), 403);
        return view('create');
    }

    public function store(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, ['petugas', 'admin'], true), 403);
        $data = $this->validateAlat($request);

        $alat = Alat::create($this->mapData($data));
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => "Alat {$alat->nama_alat} ditambahkan", 'waktu' => now()]);

        return redirect()
            ->route('alat.index')
            ->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        abort_unless(in_array(auth()->user()->role, ['petugas', 'admin'], true), 403);
        $alat = Alat::with('kategori')->findOrFail($id);

        return view('create', compact('alat'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(in_array(auth()->user()->role, ['petugas', 'admin'], true), 403);
        $alat = Alat::findOrFail($id);

        $data = $this->validateAlat($request, $alat->id_alat);

        $alat->update($this->mapData($data));
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => "Alat {$alat->nama_alat} diperbarui", 'waktu' => now()]);

        return redirect()
            ->route('alat.index')
            ->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        abort_unless(in_array(auth()->user()->role, ['petugas', 'admin'], true), 403);
        $alat = Alat::findOrFail($id);

        $alat->delete();
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => "Alat {$alat->nama_alat} dihapus", 'waktu' => now()]);

        return redirect()
            ->route('alat.index')
            ->with('success', 'Alat berhasil dihapus.');
    }

    private function validateAlat(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kode_alat' => [
                'required',
                'string',
                'max:30',
                Rule::unique('alat', 'kode_alat')->ignore($ignoreId, 'id_alat'),
            ],
            'nama_alat' => 'required|string|max:100',
            'kategori'  => 'required|string|max:100',
            'jumlah'    => 'required|integer|min:0',
            'kondisi'   => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi'    => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);
    }

    private function mapData(array $data): array
    {
        $kategori = Kategori::firstOrCreate([
            'nama_kategori' => $data['kategori'],
        ]);

        return [
            'id_kategori' => $kategori->id_kategori,
            'kode_alat'   => $data['kode_alat'],
            'nama_alat'   => $data['nama_alat'],
            'jumlah'      => $data['jumlah'],
            'kondisi'     => strtolower(str_replace(' ', '_', $data['kondisi'])),
            'lokasi'      => $data['lokasi'] ?? null,
            'keterangan'  => $data['deskripsi'] ?? null,
        ];
    }
}
