<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam | AlatKu</title>
    @vite(['resources/css/app.css'])
    <style>
        body{font-family:Inter,Arial,sans-serif;background:#f8fafc}.gradient-green{background:linear-gradient(135deg,#166534 0%,#16a34a 50%,#22c55e 100%)}.sidebar-link{transition:all .25s ease}.sidebar-link:hover{transform:translateX(4px);background:#ffffff1c}.sidebar-link.active{background:#ffffff26;box-shadow:inset 3px 0 #fff}.card-hover{transition:all .25s ease}.card-hover:hover{transform:translateY(-4px);box-shadow:0 16px 32px #16653414}
    </style>
</head>
<body class="text-slate-800">
<div class="min-h-screen flex">
    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 hidden lg:hidden"></div>

    <aside id="mobile-sidebar" class="hidden lg:flex w-72 gradient-green text-white flex-col fixed inset-y-0 left-0 z-40 lg:static lg:inset-0 lg:z-0 lg:relative">
        <div class="h-24 flex items-center px-7 border-b border-white/10 lg:px-7">
            <div class="w-12 h-12 rounded-2xl bg-white text-green-600 flex items-center justify-center shadow-lg text-2xl">â–¤</div>
            <div class="ml-4"><h1 class="font-bold text-lg">AlatKu</h1><p class="text-xs text-green-100">Sistem Peminjaman</p></div>
            <button id="close-mobile-sidebar" class="ml-auto lg:hidden p-2 text-white hover:text-green-100 rounded-lg hover:bg-white/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="flex-1 px-4 py-7 space-y-2 overflow-y-auto lg:overflow-visible">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Menu Peminjam</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link active flex items-center px-4 py-3.5 rounded-xl"><span class="font-medium">Dashboard</span></a>
            <a href="{{ route('alat.index') }}" class="sidebar-link flex items-center px-4 py-3.5 rounded-xl text-green-50"><span>Katalog alat</span></a>
            <a href="{{ route('peminjaman.create') }}" class="sidebar-link flex items-center px-4 py-3.5 rounded-xl text-green-50"><span>Ajukan peminjaman</span></a>
            <a href="{{ route('peminjaman.index') }}" class="sidebar-link flex items-center px-4 py-3.5 rounded-xl text-green-50"><span>Riwayat saya</span></a>
        </nav>
        <div class="p-5 border-t border-white/10"><div class="flex items-center gap-3 bg-white/10 p-3 rounded-2xl">
            <div class="w-10 h-10 rounded-xl bg-white text-green-700 flex items-center justify-center font-bold">{{ strtoupper(substr(auth()->user()->nama,0,1)) }}</div>
            <div class="min-w-0 flex-1"><p class="font-semibold text-sm truncate">{{ auth()->user()->nama }}</p><p class="text-xs text-green-100">Peminjam</p></div>
        </div></div>
    </aside>

    <main class="flex-1 lg:ml-0 min-w-0 lg:ml-72">
        <header class="min-h-20 bg-white border-b border-slate-100 flex items-center justify-between gap-4 px-5 md:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="open-mobile-sidebar" class="lg:hidden p-2 text-slate-600 hover:text-green-700 rounded-lg hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div><p class="text-sm text-slate-400">Sistem Peminjaman</p><h2 class="text-xl md:text-2xl font-bold">Dashboard</h2></div>
            </div>
            <div class="flex items-center gap-3"><div class="hidden sm:block text-right"><p class="text-sm font-semibold">{{ auth()->user()->nama }}</p><p class="text-xs text-slate-400">Peminjam</p></div><div class="w-10 h-10 rounded-xl gradient-green text-white flex items-center justify-center font-bold">{{ strtoupper(substr(auth()->user()->nama,0,1)) }}</div>@include('components.logout-button')</div>
        </header>

        <section class="p-5 md:p-8 max-w-7xl mx-auto">
            <div class="gradient-green rounded-3xl p-7 md:p-9 text-white relative overflow-hidden mb-7 shadow-lg shadow-green-900/10">
                <div class="absolute -right-10 -top-20 w-64 h-64 bg-white/10 rounded-full"></div><div class="absolute right-32 -bottom-28 w-72 h-72 bg-white/5 rounded-full"></div>
                <div class="relative z-10"><p class="text-green-100 mb-2">Portal Peminjam</p><h1 class="text-2xl md:text-3xl font-bold mb-3">Halo, {{ auth()->user()->nama }}!</h1><p class="text-green-50 max-w-xl text-sm md:text-base">Cari alat yang tersedia, ajukan peminjaman, lalu pantau status dan denda dari sini.</p>
                    <a href="{{ route('peminjaman.create') }}" class="inline-flex mt-6 bg-white text-green-700 px-5 py-3 rounded-xl font-semibold text-sm shadow-lg hover:-translate-y-0.5 transition">+ Ajukan Peminjaman</a>
                </div>
            </div>

            @php
                $totalPengajuan = $ringkasanSaya['total'];
                $menungguSaya = $ringkasanSaya['menunggu'];
                $dipinjamSaya = $ringkasanSaya['dipinjam'];
                $totalDendaSaya = $ringkasanSaya['denda'];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
                <div class="card-hover bg-white rounded-2xl p-5 border border-slate-100"><p class="text-sm text-slate-500">Total pengajuan</p><p class="text-3xl font-bold mt-2">{{ $totalPengajuan }}</p><p class="text-xs text-slate-400 mt-3">Semua transaksi milikmu</p></div>
                <div class="card-hover bg-white rounded-2xl p-5 border border-slate-100"><p class="text-sm text-slate-500">Menunggu persetujuan</p><p class="text-3xl font-bold mt-2 text-amber-600">{{ $menungguSaya }}</p><p class="text-xs text-slate-400 mt-3">Sedang ditinjau petugas</p></div>
                <div class="card-hover bg-white rounded-2xl p-5 border border-slate-100"><p class="text-sm text-slate-500">Sedang dipinjam</p><p class="text-3xl font-bold mt-2 text-blue-600">{{ $dipinjamSaya }}</p><p class="text-xs text-slate-400 mt-3">Perlu dikembalikan sesuai jadwal</p></div>
                <div class="card-hover bg-white rounded-2xl p-5 border border-slate-100"><p class="text-sm text-slate-500">Total denda</p><p class="text-2xl font-bold mt-2 text-red-600">Rp{{ number_format($totalDendaSaya,0,',','.') }}</p><p class="text-xs text-slate-400 mt-3">Dari pengembalian yang tercatat</p></div>
            </div>

            <section class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
                <div class="px-5 md:px-6 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3"><div><h3 class="text-lg font-bold">Pengajuan terbaru</h3><p class="text-sm text-slate-500 mt-1">Riwayat status peminjamanmu</p></div><a href="{{ route('peminjaman.index') }}" class="text-sm font-semibold text-green-700 hover:text-green-800">Lihat semua â†’</a></div>
                <div class="divide-y divide-slate-100">
                    @forelse($peminjamanSaya->take(5) as $item)
                        <div class="px-5 md:px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                            <div><p class="font-semibold">Pengajuan #{{ str_pad($item->id_peminjaman,5,'0',STR_PAD_LEFT) }}</p><p class="mt-1 text-sm text-slate-500">Pinjam {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }} Â· {{ $item->detail->sum('jumlah') }} unit</p><p class="text-xs text-slate-400 mt-1">Rencana kembali {{ \Carbon\Carbon::parse($item->tanggal_rencana_kembali)->format('d M Y') }}</p></div>
                            <div class="flex items-center gap-3"><div class="text-right"><span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold @if($item->status==='menunggu') bg-amber-50 text-amber-700 @elseif($item->status==='disetujui') bg-blue-50 text-blue-700 @elseif($item->status==='dikembalikan') bg-green-50 text-green-700 @else bg-red-50 text-red-700 @endif">{{ ucfirst($item->status) }}</span>@if($item->pengembalian && $item->pengembalian->denda > 0)<p class="mt-1 text-xs text-slate-500">Denda Rp{{ number_format($item->pengembalian->denda,0,',','.') }}</p><p class="text-xs font-semibold {{ $item->pengembalian->status_pembayaran === 'lunas' ? 'text-blue-700' : 'text-amber-700' }}">{{ $item->pengembalian->status_pembayaran === 'lunas' ? 'Sudah lunas' : 'Belum lunas' }}</p>@elseif($item->pengembalian)<p class="mt-1 text-xs text-blue-700">Tidak ada denda</p>@endif</div><a href="{{ route('peminjaman.struk',$item->id_peminjaman) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Detail</a></div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center"><div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-green-50 text-green-700 flex items-center justify-center text-2xl">â–£</div><p class="font-semibold text-slate-700">Belum ada pengajuan peminjaman</p><p class="text-sm text-slate-500 mt-2">Pilih alat yang tersedia untuk memulai pengajuan pertamamu.</p><a href="{{ route('alat.index') }}" class="inline-flex mt-5 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">Lihat Katalog</a></div>
                    @endforelse
                </div>
            </section>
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
