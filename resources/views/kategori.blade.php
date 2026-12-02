<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Alat | AlatKu</title>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Inter', Arial, sans-serif; background: #f8fafc; }
        .card-hover { transition: all .3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(22,163,74,.1); }
        .sidebar-link { transition: all .3s ease; }
        .sidebar-link:hover { transform: translateX(5px); }
        .sidebar-link.active { background: rgba(255,255,255,.15); box-shadow: inset 3px 0 0 white; }
        .gradient-green {
            background: linear-gradient(135deg, #166534 0%, #16a34a 50%, #22c55e 100%);
        }
    </style>
</head>
<body>
<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-72 gradient-green text-white flex-col fixed left-0 top-0 bottom-0 z-50">
        <div class="h-24 flex items-center px-7 border-b border-white/10">
            <div class="w-12 h-12 rounded-2xl bg-white text-green-600 flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5h6"/>
                </svg>
            </div>
            <div class="ml-4">
                <h1 class="font-bold text-lg">AlatKu</h1>
                <p class="text-xs text-green-100">Sistem Peminjaman</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-7 space-y-2 overflow-y-auto">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Menu Utama</p>

            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('alat.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7h-9M14 17H5M18 12H5"/>
                </svg>
                <span>Data Alat</span>
            </a>

            <a href="{{ route('kategori.index') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                </svg>
                <span class="font-medium">Kategori Alat</span>
            </a>

            <a href="{{ route('barcode.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5v14M7 5v14m4-14v14m3-14v14m3-14v14m3-14v14"/>
                </svg>
                <span>Barcode Barang</span>
            </a>

            <a href="{{ route('peminjaman.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <span>Peminjaman</span>
            </a>

            <a href="{{ route('pengembalian.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-4l3 4M19 15a7 7 0 01-12 4l-3-4"/>
                </svg>
                <span>Pengembalian</span>
            </a>

            <a href="{{ route('transaksi.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V9m4 8V5m4 12v-5M5 20h14"/>
                </svg>
                <span>Transaksi</span>
            </a>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('pengguna.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>â™™</span><span>Kelola Pengguna</span></a>
            <a href="{{ route('laporan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Laporan PDF/Word</span>
            </a>

            <a href="{{ route('log-aktivitas.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Log Aktivitas</span>
            </a>

            <a href="{{ route('pengaturan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Pengaturan</span>
            </a>
            <a href="{{ route('backup.download') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>â‡©</span><span>Backup Database</span></a>
            @endif
        </nav>

        <div class="p-5 border-t border-white/10">
            <div class="flex items-center gap-3 bg-white/10 p-3 rounded-2xl">
                <div class="w-10 h-10 rounded-xl bg-white text-green-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-xs text-green-200">{{ ucfirst(Auth::user()->role) }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 lg:ml-72">
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-5 md:px-8 sticky top-0 z-40">
            <div>
                <p class="text-sm text-gray-400">Sistem Peminjaman</p>
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">Kategori Alat</h2>
            </div>
            @include('components.logout-button')
        </header>

        <section class="p-5 md:p-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800">Daftar Kategori</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola kategori inventaris laboratorium.</p>
            </div>

            <!-- FORM TAMBAH KATEGORI -->
            <form method="POST" action="{{ route('kategori.store') }}"
                  class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm mb-6">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="nama_kategori" required maxlength="100"
                           value="{{ old('nama_kategori') }}"
                           placeholder="Nama kategori baru"
                           class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl px-5 py-3 text-sm shadow-lg transition">
                        + Tambah Kategori
                    </button>
                </div>
            </form>

            <!-- TABEL KATEGORI -->
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Nama Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah Alat</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($kategori as $item)
                                <tr class="hover:bg-green-50/40 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $item->nama_kategori }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            {{ $item->alat_count }} alat
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada kategori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
