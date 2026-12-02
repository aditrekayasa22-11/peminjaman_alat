<a href="{{ route('transaksi.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>⇄</span><span>Transaksi</span></a>
@if(Auth::user()->role === 'admin')
<a href="{{ route('kategori.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▦</span><span>Kategori Alat</span></a>
<a href="{{ route('pengguna.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>♙</span><span>Kelola Pengguna</span></a>
<a href="{{ route('laporan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▤</span><span>Laporan PDF/Word</span></a>
<a href="{{ route('log-aktivitas.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>◷</span><span>Log Aktivitas</span></a>
<a href="{{ route('pengaturan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>⚙</span><span>Pengaturan</span></a>
@endif
