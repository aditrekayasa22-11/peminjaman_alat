<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $kategori = Kategori::withCount('alat')->orderBy('nama_kategori')->get();

        return view('kategori', compact('kategori'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori', 'nama_kategori')],
        ]);

        Kategori::create($data);
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => "Kategori {$data['nama_kategori']} ditambahkan", 'waktu' => now()]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $kategori = Kategori::findOrFail($id);
        if ($kategori->alat()->exists()) {
            return redirect()->route('kategori.index')->with('error', 'Kategori yang masih digunakan alat tidak dapat dihapus.');
        }

        $kategori->delete();
        LogAktivitas::create(['id_user' => auth()->id(), 'aktivitas' => "Kategori {$kategori->nama_kategori} dihapus", 'waktu' => now()]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
