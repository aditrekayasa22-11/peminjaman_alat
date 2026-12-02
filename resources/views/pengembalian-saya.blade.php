<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Saya | AlatKu</title>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Inter', Arial, sans-serif; background: #f8fafc; }
        .sidebar-link { transition: all .3s ease; }
        .sidebar-link:hover { transform: translateX(5px); }
        .sidebar-link.active { background: rgba(255,255,255,.15); box-shadow: inset 3px 0 0 white; }
    </style>
</head>
<body>
<div class="min-h-screen flex">
    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 hidden lg:hidden"></div>
    <!-- SIDEBAR -->
    <aside id="mobile-sidebar" class="hidden lg:flex w-72 gradient-green text-white flex-col fixed left-0 top-0 bottom-0 z-50 lg:static lg:inset-0 lg:z-0 lg:relative">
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
            <button id="close-mobile-sidebar" class="ml-auto lg:hidden p-2 text-white hover:text-green-100 rounded-lg hover:bg-white/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-7 space-y-2">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Menu Peminjam</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span class="font-medium">Dashboard</span></a>
            <a href="{{ route('alat.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>Katalog alat</span></a>
            <a href="{{ route('peminjaman.create') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>Ajukan peminjaman</span></a>
            <a href="{{ route('peminjaman.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>Riwayat saya</span></a>
            <a href="{{ route('pengembalian.saya') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl"><span>Pengembalian saya</span></a>
        </nav>

        <div class="p-5 border-t border-white/10">
            <div class="flex items-center gap-3 bg-white/10 p-3 rounded-2xl">
                <div class="w-10 h-10 rounded-xl bg-white text-green-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm truncate">{{ Auth::user()->nama ?? 'Pengguna' }}</p>
                    <p class="text-xs text-green-200">{{ ucfirst(Auth::user()->role ?? 'Peminjam') }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 lg:ml-72">
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-5 md:px-8 sticky top-0 z-40">
            <div>
                <p class="text-sm text-gray-400">Sistem Peminjaman</p>
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">Pengembalian Saya</h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('peminjaman.index') }}" class="hidden sm:inline-flex px-4 py-2.5 rounded-xl bg-green-50 text-green-700 text-sm font-semibold hover:bg-green-100">Kembali ke Peminjaman</a>
                @include('components.logout-button')
            </div>
        </header>

        <section class="p-5 md:p-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-7">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold">Riwayat Pengembalian</h3>
                        <p class="text-sm text-slate-500 mt-1">Lihat status pengembalian dan denda dari peminjaman yang sudah dikembalikan.</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-slate-400">Total tagihan</div>
                        <div class="text-xl font-bold text-red-600">
                            Rp{{ number_format($pengembalian->sum(fn($p) => $p->denda), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Peminjaman</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal Pinjam</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal Kembali</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Alat</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Terlambat / Denda</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Pembayaran</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pengembalian as $item)
                                <tr class="hover:bg-green-50/40 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                        #{{ str_pad($item->peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pinjam)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <div class="space-y-1">
                                            @foreach($item->peminjaman->detail as $d)
                                                <div>{{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }} unit)</div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($item->terlambat > 0)
                                            <div class="text-red-600 font-semibold">Terlambat {{ $item->terlambat }} hari</div>
                                        @else
                                            <div class="text-green-600 font-semibold">Tepat waktu</div>
                                        @endif
                                        @if($item->denda > 0)
                                            <div class="mt-1 text-xs block font-semibold">Rp {{ number_format($item->denda, 0, ',', '.') }}</div>
                                        @else
                                            <div class="mt-1 text-xs block text-blue-600 font-semibold">Tidak ada denda</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium
                                            @if($item->status_pembayaran === 'lunas') bg-blue-100 text-blue-700
                                            @elseif($item->denda > 0) bg-amber-100 text-amber-700
                                            @else bg-green-100 text-green-700
                                            @endif">
                                            {{ ucfirst($item->status_pembayaran ?? '-') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('peminjaman.struk', $item->peminjaman->id_peminjaman) }}" target="_blank"
                                               class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium hover:bg-blue-100">
                                                Struk
                                            </a>
                                            @if($item->denda > 0 && $item->status_pembayaran !== 'lunas')
                                                <form action="{{ route('pengembalian.bayar-saya', $item->peminjaman->id_peminjaman) }}" method="POST" onsubmit="return confirm('Yakin ingin menandai denda ini sebagai lunas?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100">
                                                        Tandai Lunas
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center text-2xl">↻</div>
                                        <p class="font-semibold text-slate-700">Belum ada data pengembalian</p>
                                        <p class="text-sm text-slate-500 mt-2">Pengembalian akan muncul di sini setelah petugas mencatat pengembalian alat kamu.</p>
                                        <a href="{{ route('peminjaman.index') }}" class="inline-flex mt-5 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">Lihat Peminjaman Saya</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 p-4">{{ $pengembalian->links() }}</div>
            </div>

            <p class="text-center text-xs text-slate-400 mt-7">Denda keterlambatan dihitung Rp2.000 per hari untuk setiap unit alat. Silakan selesaikan pembayaran denda Anda.</p>
        </section>
    </main>
</div>
</body>
</html>