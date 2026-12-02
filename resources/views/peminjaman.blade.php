<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman | AlatKu</title>
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Inter', Arial, sans-serif; background: #f8fafc; }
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

            @if(Auth::user()->role !== 'peminjam')
            <a href="{{ route('barcode.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5v14M7 5v14m4-14v14m3-14v14m3-14v14m3-14v14"/></svg><span>Barcode Barang</span></a>
            @endif

            <a href="{{ route('peminjaman.index') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <span class="font-medium">Peminjaman</span>
            </a>

            @if(Auth::user()->role !== 'peminjam')<a href="{{ route('pengembalian.index') }}"
                 class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-4l3 4M19 15a7 7 0 01-12 4l-3-4"/>
                </svg>
                <span>Pengembalian</span>
            </a>
            @else
            <a href="{{ route('pengembalian.saya') }}"
                 class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-4l3 4M19 15a7 7 0 01-12 4l-3-4"/>
                </svg>
                <span>Pengembalian Saya</span>
            </a>
            @endif
            @include('components.admin-extra-links')
        </nav>

        <div class="p-5 border-t border-white/10">
            <div class="flex items-center gap-3 bg-white/10 p-3 rounded-2xl">
                <div class="w-10 h-10 rounded-xl bg-white text-green-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm truncate">{{ Auth::user()->nama ?? 'Administrator' }}</p>
                    <p class="text-xs text-green-200">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 lg:ml-0 min-w-0 lg:ml-72">
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-5 md:px-8 sticky top-0 z-40">
            <div class="flex items-center gap-3">
                <button id="open-mobile-sidebar" class="lg:hidden p-2 text-slate-600 hover:text-green-700 rounded-lg hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <p class="text-sm text-gray-400">Sistem Peminjaman</p>
                    <h2 class="text-xl md:text-2xl font-bold text-gray-800">Data Peminjaman</h2>
                </div>
            <div class="flex items-center gap-3">
            @if(Auth::user()->role === 'peminjam')<a href="{{ route('alat.index') }}" class="bg-white border border-green-600 text-green-700 px-4 py-2.5 rounded-xl text-sm font-semibold">Katalog alat</a>@endif
            @if(Auth::user()->role === 'peminjam')<a href="{{ route('peminjaman.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg transition">
                + Ajukan Peminjaman
            </a>@endif
            @include('components.logout-button')
            </div>
        </header>

        <section class="p-5 md:p-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Peminjam</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal Pinjam</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Rencana Kembali</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Alat</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($peminjaman as $item)
                                <tr class="hover:bg-green-50/40 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ $item->user->nama ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @foreach($item->detail as $d)
                                            <div>{{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }})</div>
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium
                                            @if($item->status == 'menunggu') bg-yellow-100 text-yellow-700
                                            @elseif($item->status == 'disetujui') bg-blue-100 text-blue-700
                                            @elseif($item->status == 'dikembalikan') bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            {{ ucfirst($item->status) }}
                                            @if($item->pengembalian)
                                                @if($item->pengembalian->denda > 0)
                                                    <span class="block mt-1 text-[11px] text-gray-600">Denda Rp{{ number_format($item->pengembalian->denda, 0, ',', '.') }}</span>
                                                    <span class="mt-1 inline-block rounded-full px-2 py-1 text-[10px] font-semibold {{ $item->pengembalian->status_pembayaran === 'lunas' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">{{ $item->pengembalian->status_pembayaran === 'lunas' ? 'Denda lunas' : 'Denda belum lunas' }}</span>
                                                @else
                                                    <span class="block mt-1 text-[11px] text-blue-700">Tidak ada denda</span>
                                                @endif
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2 flex-wrap">
                                            <a href="{{ route('peminjaman.struk', $item->id_peminjaman) }}" target="_blank"
                                               class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium hover:bg-blue-100">
                                                Struk
                                            </a>
                                            @if(Auth::user()->role !== 'peminjam' && $item->pengembalian && $item->pengembalian->denda > 0 && $item->pengembalian->status_pembayaran !== 'lunas')
                                                <form action="{{ route('pengembalian.lunas', $item->id_peminjaman) }}" method="POST" onsubmit="return confirm('Catat pembayaran denda sudah diterima?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium">Tandai lunas</button>
                                                </form>
                                            @endif
                                            @if(Auth::user()->role !== 'peminjam' && $item->status == 'menunggu')
                                                <form action="{{ route('peminjaman.status', $item->id_peminjaman) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="disetujui">
                                                    <button type="submit" class="px-3 py-1.5 bg-green-50 text-green-600 rounded-lg text-xs font-medium hover:bg-green-100">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('peminjaman.status', $item->id_peminjaman) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            @if(Auth::user()->role !== 'peminjam' && in_array($item->status, ['menunggu', 'ditolak']))<form action="{{ route('peminjaman.destroy', $item->id_peminjaman) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 bg-gray-50 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-100">
                                                    Hapus
                                                </button>
                                            </form>@endif

                                            @if(Auth::user()->role === 'peminjam' && (int) $item->id_user === (int) Auth::id() && in_array($item->status, ['menunggu', 'ditolak']))
                                                <form action="{{ route('peminjaman.destroy', $item->id_peminjaman) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 bg-gray-50 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-100">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif

                                            @if(Auth::user()->role === 'peminjam' && (int) $item->id_user === (int) Auth::id() && $item->status === 'disetujui' && is_null($item->pengembalian))
                                                <form action="{{ route('peminjaman.perpanjang', $item->id_peminjaman) }}" method="POST"
                                                      onsubmit="return confirm('Perpanjang tanggal kembali?')">
                                                    @csrf
                                                    <input type="date" name="tanggal_rencana_kembali_baru" min="{{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('Y-m-d') }}" class="px-2 py-1 rounded border border-slate-200 text-xs focus:ring-2 focus:ring-green-500 outline-none" required>
                                                    <button type="submit" class="px-3 py-1.5 bg-amber-50 text-amber-600 rounded-lg text-xs font-medium hover:bg-amber-100">
                                                        Perpanjang
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada data peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 p-4">{{ $peminjaman->links() }}</div>
            </div>
        </section>
    </main>

    <script>
        const openSidebar = document.getElementById('open-mobile-sidebar');
        const closeSidebar = document.getElementById('close-mobile-sidebar');
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            const isHidden = sidebar.classList.contains('hidden');
            if (isHidden) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex');
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex');
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            }
        }

        openSidebar?.addEventListener('click', toggleSidebar);
        closeSidebar?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);
    </script>
</div>
</body>
</html>
