<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian | AlatKu</title>
    @vite(['resources/css/app.css'])
    <style>
        body{font-family:Inter,Arial,sans-serif;background:#f8fafc}.gradient-green{background:linear-gradient(145deg,#166534,#16a34a 58%,#22c55e)}.sidebar-link{transition:.2s}.sidebar-link:hover{background:#ffffff18;transform:translateX(3px)}.sidebar-link.active{background:#ffffff24;box-shadow:inset 3px 0 #fff}.card{box-shadow:0 8px 24px #0f172a08}
    </style>
</head>
<body class="text-slate-800">
<div class="min-h-screen flex">
    <!-- MOBILE SIDEBAR OVERLAY -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 hidden lg:hidden"></div>
<aside id="mobile-sidebar" class="hidden lg:flex w-72 gradient-green text-white flex-col fixed inset-y-0 left-0 z-40 lg:static lg:inset-0 lg:z-0 lg:relative">
        <div class="h-24 flex items-center px-7 border-b border-white/10 lg:px-7">
            <div class="w-12 h-12 rounded-2xl bg-white text-green-600 flex items-center justify-center shadow-lg"><svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a3 3 0 0 0 6 0M9 5h6"/></svg></div>
            <div class="ml-4"><h1 class="font-bold text-lg">AlatKu</h1><p class="text-xs text-green-100">Sistem Peminjaman</p></div>
            <button id="close-mobile-sidebar" class="ml-auto lg:hidden p-2 text-white hover:text-green-100 rounded-lg hover:bg-white/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="flex-1 px-4 py-7 space-y-2">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Menu Utama</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>⌂</span>Dashboard</a>
            <a href="{{ route('alat.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▤</span>Data Alat</a>
            <a href="{{ route('barcode.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▥</span>Barcode Barang</a>
            <a href="{{ route('peminjaman.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▣</span>Peminjaman</a>
            <a href="{{ route('pengembalian.index') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl"><span>↻</span>Pengembalian</a>
            @include('components.admin-extra-links')
        </nav>
        <div class="p-5 border-t border-white/10"><div class="flex items-center gap-3 bg-white/10 p-3 rounded-2xl"><div class="w-10 h-10 rounded-xl bg-white text-green-700 flex items-center justify-center font-bold">{{ strtoupper(substr(Auth::user()->nama ?? 'A',0,1)) }}</div><div class="min-w-0"><p class="font-semibold text-sm truncate">{{ Auth::user()->nama ?? 'Administrator' }}</p><p class="text-xs text-green-100">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</p></div></div></div>
    </aside>

    <main class="flex-1 lg:ml-0 min-w-0 lg:ml-72">
        <header class="min-h-20 bg-white border-b border-slate-100 flex items-center justify-between gap-4 px-5 md:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="open-mobile-sidebar" class="lg:hidden p-2 text-slate-600 hover:text-green-700 rounded-lg hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div><p class="text-sm text-slate-400">Sistem Peminjaman</p><h2 class="text-xl md:text-2xl font-bold">Pengembalian Alat</h2></div>
            <div class="flex items-center gap-3"><a href="{{ route('peminjaman.index') }}" class="hidden sm:inline-flex px-4 py-2.5 rounded-xl bg-green-50 text-green-700 text-sm font-semibold hover:bg-green-100">Daftar Peminjaman</a>@include('components.logout-button')</div>
        </header>

        <section class="p-5 md:p-8 max-w-7xl mx-auto">
            @if(session('success'))<div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-7">
                <div class="card rounded-2xl border border-slate-100 bg-white p-5 flex items-center justify-between"><div><p class="text-sm text-slate-500">Menunggu pengembalian</p><p class="text-3xl font-bold mt-2">{{ $totalMenunggu }}</p></div><div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">↻</div></div>
                <div class="card rounded-2xl border border-slate-100 bg-white p-5 flex items-center justify-between"><div><p class="text-sm text-slate-500">Sudah terlambat</p><p class="text-3xl font-bold mt-2">{{ $terlambat }}</p></div><div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">◷</div></div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-4"><div><h3 class="text-lg font-bold">Daftar alat yang dipinjam</h3><p class="text-sm text-slate-500 mt-1">Catat pengembalian untuk mengembalikan stok alat.</p></div></div>
            <div class="card bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50"><tr><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Peminjam</th><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Tanggal</th><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Alat</th><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Status / Denda</th><th class="px-5 py-4 text-right text-[11px] font-bold uppercase tracking-wide text-slate-500">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($peminjaman as $item)
                        @php
                            $jatuhTempo = \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->startOfDay();
                            $hariTerlambat = max(0, (int) $jatuhTempo->diffInDays(now()->startOfDay(), false));
                            $totalUnit = $item->detail->sum('jumlah');
                            $estimasiDenda = $hariTerlambat * 2000 * $totalUnit;
                        @endphp
                        <tr class="hover:bg-green-50/40">
                            <td class="px-5 py-4"><p class="text-sm font-semibold">{{ $item->user->nama ?? $item->user->name ?? '-' }}</p><p class="text-xs text-slate-400 mt-1">#{{ str_pad($item->id_peminjaman,5,'0',STR_PAD_LEFT) }}</p></td>
                            <td class="px-5 py-4 text-sm"><p>Pinjam {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</p><p class="text-slate-500 mt-1">Kembali {{ $jatuhTempo->format('d M Y') }}</p></td>
                            <td class="px-5 py-4 text-sm"><div class="space-y-1">@foreach($item->detail as $detail)<p><span class="font-medium">{{ $detail->alat->nama_alat ?? 'Alat dihapus' }}</span><span class="text-slate-500"> · {{ $detail->jumlah }} unit</span></p>@endforeach</div></td>
                            <td class="px-5 py-4">@if($hariTerlambat > 0)<span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">Terlambat {{ $hariTerlambat }} hari</span><p class="text-xs text-slate-500 mt-2">Estimasi denda Rp{{ number_format($estimasiDenda,0,',','.') }}</p>@else<span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Sedang dipinjam</span>@endif</td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-2"><a target="_blank" href="{{ route('peminjaman.struk',$item->id_peminjaman) }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Struk</a><form method="POST" action="{{ route('pengembalian.kembalikan',$item->id_peminjaman) }}" onsubmit="return confirm('Catat alat sudah dikembalikan?')">@csrf
                                                <select name="kondisi_kembali" class="px-2 py-1 rounded border border-slate-200 text-xs focus:ring-2 focus:ring-green-500 outline-none">
                                                    <option value="baik">Baik</option>
                                                    <option value="rusak">Rusak</option>
                                                </select>
                                                <button class="px-3 py-2 rounded-lg bg-green-600 text-xs font-semibold text-white hover:bg-green-700 ml-2">Catat kembali</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center"><div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center text-2xl">✓</div><p class="font-semibold text-slate-700">Belum ada alat yang perlu dikembalikan</p><p class="text-sm text-slate-500 mt-2">Peminjaman akan muncul di sini setelah pengajuan disetujui.</p><a href="{{ route('peminjaman.index') }}" class="inline-flex mt-5 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">Lihat Peminjaman</a></td></tr>
                    @endforelse
                    </tbody>
                </table></div>
                <div class="border-t border-slate-100 p-4">{{ $peminjaman->links() }}</div>
            </div>
            <p class="text-center text-xs text-slate-400 mt-7">Denda keterlambatan dihitung Rp2.000 per hari untuk setiap unit alat.</p>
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
