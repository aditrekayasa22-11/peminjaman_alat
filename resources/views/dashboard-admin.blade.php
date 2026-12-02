<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | AlatKu</title>@vite(['resources/css/app.css'])
    <style>body{font-family:Inter,Arial,sans-serif;background:#f8fafc}.gradient-green{background:linear-gradient(135deg,#14532d,#16a34a 55%,#22c55e)}.sidebar-link{transition:.2s}.sidebar-link:hover{transform:translateX(4px);background:#ffffff1c}.sidebar-link.active{background:#ffffff26;box-shadow:inset 3px 0 #fff}.card-hover{transition:.2s}.card-hover:hover{transform:translateY(-4px);box-shadow:0 16px 32px #16653414}</style>
</head>
<body class="text-slate-800">
<div class="min-h-screen flex">
    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 hidden lg:hidden"></div>
    <aside id="mobile-sidebar" class="hidden lg:flex w-72 gradient-green text-white flex-col fixed inset-y-0 left-0 z-40 lg:static lg:inset-0 lg:z-0 lg:relative">
        <div class="h-24 flex items-center gap-4 px-7 border-b border-white/10 lg:px-7"><div class="w-12 h-12 rounded-2xl bg-white text-green-700 grid place-items-center"><svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 7 9-4 9 4-9 4-9-4Z"/><path d="M3 7v10l9 4 9-4V7M12 11v10"/></svg></div><div><h1 class="font-bold text-lg">AlatKu</h1><p class="text-xs text-green-100">Administrator</p></div><button id="close-mobile-sidebar" class="ml-auto lg:hidden p-2 text-white hover:text-green-100 rounded-lg hover:bg-white/20"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
        <nav class="flex-1 px-4 py-7 space-y-2 overflow-y-auto lg:overflow-visible">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Administrasi</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></svg><span>Dashboard Admin</span></a>
            <a href="{{ route('pengguna.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0M19 8v6m-3-3h6"/></svg><span>Kelola Pengguna</span></a>
            <a href="{{ route('log-aktivitas.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>Log Aktivitas</span></a>
            <a href="{{ route('backup.download') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg><span>Backup Database</span></a>
<a href="{{ route('backup.restore') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg><span>Restore Database</span></a>
            <a href="{{ route('laporan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 3h8l5 5v13H7zM15 3v5h5M10 13h7m-7 4h7"/></svg><span>Laporan</span></a>
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.2 1-1.2 2-1.5-.6a8 8 0 0 1-1.5.9l-.3 1.6h-2.4l-.3-1.6a8 8 0 0 1-1.5-.9l-1.5.6-1.2-2 1.2-1a8 8 0 0 1 0-1.8l-1.2-1 1.2-2 1.5.6a8 8 0 0 1 1.5-.9l.3-1.6h2.4l.3 1.6a8 8 0 0 1 1.5.9l1.5-.6 1.2 2-1.2 1a8 8 0 0 1 0 1.8Z"/></svg><span>Pengaturan</span></a>
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mt-7 mb-3">Operasional</p>
            <a href="{{ route('alat.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16v13H4zM8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg><span>Data Alat</span></a>
            <a href="{{ route('kategori.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10H3z"/></svg><span>Kategori</span></a>
            <a href="{{ route('transaksi.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18M8 14h3m-3 3h7"/></svg><span>Transaksi</span></a>
            <a href="{{ route('pengembalian.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl"><svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7v5h5M20 17v-5h-5M5 12a7 7 0 0 1 12-5l2 2m0 3a7 7 0 0 1-12 5l-2-2"/></svg><span>Pengembalian</span></a>
        </nav>
        <div class="p-5 border-t border-white/10"><div class="bg-white/10 p-3 rounded-2xl flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-white text-green-700 grid place-items-center font-bold">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div><div><p class="font-semibold text-sm">{{ Auth::user()->nama }}</p><p class="text-xs text-green-100">Administrator</p></div></div></div>
    </aside>
    <main class="flex-1 lg:ml-0 min-w-0 lg:ml-72">
        <header class="min-h-20 bg-white border-b border-slate-100 flex items-center justify-between gap-4 px-5 md:px-8 sticky top-0 z-30"><div class="flex items-center gap-3"><button id="open-mobile-sidebar" class="lg:hidden p-2 text-slate-600 hover:text-green-700 rounded-lg hover:bg-slate-100"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button><div><p class="text-sm text-slate-400">AlatKu &middot; Administrasi Sistem</p><h2 class="text-xl md:text-2xl font-bold">Dashboard Admin</h2></div></div><div class="flex items-center gap-3"><span class="hidden sm:block text-sm font-semibold">{{ Auth::user()->nama }}</span><div class="w-10 h-10 rounded-xl gradient-green text-white grid place-items-center font-bold">{{ strtoupper(substr(Auth::user()->nama,0,1)) }}</div>@include('components.logout-button')</div></header>
        <section class="p-5 md:p-8 max-w-7xl mx-auto">
            <div class="gradient-green rounded-3xl p-7 md:p-9 text-white relative overflow-hidden mb-7"><div class="absolute -right-10 -top-16 w-64 h-64 rounded-full bg-white/10"></div><div class="relative"><p class="text-green-100 mb-2">Administrator &middot; Akses penuh</p><h1 class="text-2xl md:text-3xl font-bold">Kontrol sistem AlatKu</h1><p class="mt-3 max-w-2xl text-sm md:text-base text-green-50">Kelola akun dan hak akses, pantau aktivitas sistem, serta siapkan backup database.</p><div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('pengguna.index') }}" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-green-800 shadow">Kelola Pengguna</a><a href="{{ route('backup.download') }}" class="rounded-xl border border-white/50 bg-white/10 px-5 py-3 text-sm font-semibold text-white">Unduh Backup Database</a><a href="{{ route('backup.restore') }}" class="rounded-xl border border-white/50 bg-white/10 px-5 py-3 text-sm font-semibold text-white">Restore Database</a></div></div></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5"><p class="text-sm text-slate-500">Total akun</p><p class="mt-2 text-3xl font-bold">{{ $total_user }}</p><a class="mt-3 inline-block text-xs font-semibold text-green-700" href="{{ route('pengguna.index') }}">Kelola akun â†’</a></article>
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5"><p class="text-sm text-slate-500">Petugas</p><p class="mt-2 text-3xl font-bold">{{ $total_petugas }}</p><p class="mt-3 text-xs text-slate-400">Akun operasional</p></article>
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5"><p class="text-sm text-slate-500">Peminjam</p><p class="mt-2 text-3xl font-bold">{{ $total_peminjam }}</p><p class="mt-3 text-xs text-slate-400">Akun peminjam terdaftar</p></article>
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5"><p class="text-sm text-slate-500">Akun diblokir</p><p class="mt-2 text-3xl font-bold {{ $blocked_user ? 'text-red-600' : '' }}">{{ $blocked_user }}</p><p class="mt-3 text-xs text-slate-400">Dari {{ $total_user }} akun</p></article>
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5"><p class="text-sm text-slate-500">Stok alat</p><p class="mt-2 text-3xl font-bold">{{ $total_alat }}</p><a class="mt-3 inline-block text-xs font-semibold text-green-700" href="{{ route('alat.index') }}">Lihat inventaris â†’</a></article>
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5"><p class="text-sm text-slate-500">Menunggu persetujuan</p><p class="mt-2 text-3xl font-bold text-amber-600">{{ $menunggu }}</p><a class="mt-3 inline-block text-xs font-semibold text-green-700" href="{{ route('transaksi.index') }}">Lihat transaksi â†’</a></article>
                <article class="card-hover rounded-2xl border border-slate-100 bg-white p-5 sm:col-span-2"><p class="text-sm text-slate-500">Total denda tercatat</p><p class="mt-2 text-3xl font-bold">Rp{{ number_format($total_denda,0,',','.') }}</p><a class="mt-3 inline-block text-xs font-semibold text-green-700" href="{{ route('laporan.index') }}">Buka laporan â†’</a></article>
            </div>
            <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white"><div class="flex items-center justify-between border-b border-slate-100 px-5 py-4"><div><h3 class="font-bold">Log aktivitas terbaru</h3><p class="mt-1 text-xs text-slate-500">Catatan perubahan yang dilakukan pengguna</p></div><a href="{{ route('log-aktivitas.index') }}" class="text-sm font-semibold text-green-700">Lihat semua â†’</a></div>
                <div class="divide-y divide-slate-100">@forelse($log_terbaru as $log)<div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4"><div><p class="text-sm font-semibold">{{ $log->aktivitas }}</p><p class="mt-1 text-xs text-slate-500">{{ $log->user->nama ?? 'Sistem' }}</p></div><time class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i') }}</time></div>@empty<div class="px-5 py-9 text-center text-sm text-slate-500">Belum ada aktivitas tercatat.</div>@endforelse</div>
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
