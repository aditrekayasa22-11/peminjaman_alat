<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Barang | AlatKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body{font-family:Inter,Arial,sans-serif;background:#f8fafc}.gradient-green{background:linear-gradient(145deg,#166534,#16a34a 58%,#22c55e)}.sidebar-link{transition:.2s}.sidebar-link:hover{background:#ffffff18;transform:translateX(3px)}.sidebar-link.active{background:#ffffff24;box-shadow:inset 3px 0 #fff}.card{box-shadow:0 8px 24px #0f172a08}
        @media print{.no-print{display:none!important}body{background:white}.print-label{break-inside:avoid;border:1px dashed #64748b!important;box-shadow:none!important}}
    </style>
</head>
<body class="text-slate-800">
<div class="min-h-screen flex">
    <aside class="hidden lg:flex w-72 gradient-green text-white flex-col fixed inset-y-0 left-0 z-40">
        <div class="h-24 flex items-center px-7 border-b border-white/10"><div class="w-12 h-12 rounded-2xl bg-white text-green-600 flex items-center justify-center shadow-lg text-2xl">▤</div><div class="ml-4"><h1 class="font-bold text-lg">AlatKu</h1><p class="text-xs text-green-100">Sistem Peminjaman</p></div></div>
        <nav class="flex-1 px-4 py-7 space-y-2">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Menu Utama</p>
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>⌂</span>Dashboard</a>
            <a href="{{ route('alat.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▤</span>Data Alat</a>
            <a href="{{ route('barcode.index') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl"><span>▥</span>Barcode Barang</a>
            <a href="{{ route('peminjaman.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>▣</span>Peminjaman</a>
            <a href="{{ route('pengembalian.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>↻</span>Pengembalian</a>
            <a href="{{ route('kategori.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-green-50">Kategori Alat</a>
            <a href="{{ route('transaksi.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-green-50">Transaksi</a>
            <a href="{{ route('laporan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-green-50">Laporan PDF/Word</a>
            <a href="{{ route('log-aktivitas.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-green-50">Log Aktivitas</a>
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl text-green-50">Pengaturan</a>
        </nav>
        <div class="p-5 border-t border-white/10"><div class="flex items-center gap-3 bg-white/10 p-3 rounded-2xl"><div class="w-10 h-10 rounded-xl bg-white text-green-700 flex items-center justify-center font-bold">{{ strtoupper(substr(Auth::user()->nama ?? 'A',0,1)) }}</div><div class="min-w-0"><p class="font-semibold text-sm truncate">{{ Auth::user()->nama ?? 'Administrator' }}</p><p class="text-xs text-green-100">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</p></div></div></div>
    </aside>

    <main class="flex-1 lg:ml-72 min-w-0">
        <header class="min-h-20 bg-white border-b border-slate-100 flex items-center justify-between gap-4 px-5 md:px-8 sticky top-0 z-30">
            <div><p class="text-sm text-slate-400">Data Inventaris</p><h2 class="text-xl md:text-2xl font-bold">Barcode Barang</h2></div>
            <div class="flex items-center gap-3 no-print"><button id="printAll" type="button" class="px-4 py-2.5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700">Cetak Semua Label</button>@include('components.logout-button')</div>
        </header>
        <section class="p-5 md:p-8 max-w-7xl mx-auto">
            <div class="mb-6 rounded-2xl border border-blue-100 bg-blue-50 p-4 text-sm text-blue-800">Kode QR dibuat dari <b>kode_alat</b>. Tempelkan label pada barang, lalu scan kode tersebut dari halaman pengajuan peminjaman.</div>
            <form method="GET" action="{{ route('barcode.index') }}" class="no-print mb-5 grid md:grid-cols-[1fr_190px_190px_auto] gap-3 bg-white rounded-2xl border p-4">
                <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama alat" class="border rounded-xl px-4 py-2.5">
                <select name="kategori" class="border rounded-xl px-3 py-2.5"><option value="">Semua kategori</option>@foreach($kategori as $cat)<option value="{{ $cat->id_kategori }}" @selected(request('kategori') == $cat->id_kategori)>{{ $cat->nama_kategori }}</option>@endforeach</select>
                <select name="kondisi" class="border rounded-xl px-3 py-2.5"><option value="">Semua kondisi</option><option value="baik" @selected(request('kondisi')==='baik')>Baik</option><option value="rusak_ringan" @selected(request('kondisi')==='rusak_ringan')>Rusak Ringan</option><option value="rusak_berat" @selected(request('kondisi')==='rusak_berat')>Rusak Berat</option></select>
                <button class="rounded-xl bg-green-600 text-white font-semibold px-5">Filter</button>
            </form>
            <div class="no-print flex gap-2 mb-5"><input id="stockScan" class="flex-1 border rounded-xl bg-white px-4 py-3" placeholder="Scan barcode alat di sini untuk cek stok"><button id="checkStock" type="button" class="bg-slate-800 text-white rounded-xl px-5">Cek stok</button><span id="stockResult" class="self-center text-sm font-semibold text-green-700"></span></div>
            <div class="card bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between"><div><h3 class="font-bold">Tabel Barcode Inventaris</h3><p class="text-sm text-slate-500 mt-1">{{ $alat->count() }} barang terdaftar</p></div><a class="no-print text-sm font-semibold text-green-700 hover:underline" href="{{ route('alat.create') }}">+ Tambah barang</a></div>
                <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50"><tr><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Foto</th><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Kode / Barcode</th><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Nama Alat</th><th class="px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Kategori</th><th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wide text-slate-500">QR Code</th><th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wide text-slate-500">Kondisi</th><th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wide text-slate-500">Tersedia</th><th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wide text-slate-500">Dipinjam</th><th class="px-5 py-4 text-center text-[11px] font-bold uppercase tracking-wide text-slate-500">Total Aset</th><th class="no-print px-5 py-4 text-right text-[11px] font-bold uppercase tracking-wide text-slate-500">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($alat as $index => $item)
                        <tr class="barcode-row hover:bg-green-50/40" data-code="{{ $item->kode_alat }}" data-name="{{ $item->nama_alat }}" data-category="{{ $item->kategori->nama_kategori ?? 'Umum' }}">
                            <td class="px-5 py-4 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-5 py-4"><span class="font-mono text-sm font-bold text-slate-800">{{ $item->kode_alat }}</span></td>
                            <td class="px-5 py-4"><p class="text-sm font-semibold">{{ $item->nama_alat }}</p><p class="text-xs text-slate-500 mt-1">Stok: {{ $item->jumlah }} · {{ str_replace('_',' ',$item->kondisi) }}</p></td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-5 py-3 text-center"><img class="inline-block w-20 h-20 rounded-lg border border-slate-100" loading="lazy" src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&amp;margin=5&amp;data={{ rawurlencode($item->kode_alat) }}" alt="QR {{ $item->kode_alat }}"><p class="font-mono text-[10px] text-slate-500 mt-1">{{ $item->kode_alat }}</p></td>
                            <td class="no-print px-5 py-4 text-right"><button type="button" class="print-one px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">Cetak Label</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-14 text-center"><p class="font-semibold text-slate-700">Belum ada barang yang terdaftar</p><a href="{{ route('alat.create') }}" class="inline-flex mt-4 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white">Tambah barang pertama</a></td></tr>
                    @endforelse
                    </tbody>
                </table></div>
            </div>
        </section>
    </main>
</div>
<script>
    const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
    const qrImage = code => `https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=8&data=${encodeURIComponent(code)}`;
    function printLabels(items) {
        if (!items.length) { alert('Belum ada barang untuk dicetak.'); return; }
        const popup = window.open('', '_blank', 'width=760,height=700');
        if (!popup) { alert('Izinkan pop-up untuk mencetak label.'); return; }
        const labels = items.map(item => `<article class="label"><strong>AlatKu · Laboratorium RPL</strong><h2>${escapeHtml(item.name)}</h2><p>${escapeHtml(item.category || 'Inventaris')}</p><img src="${qrImage(item.code)}" alt="QR ${escapeHtml(item.code)}"><b>${escapeHtml(item.code)}</b></article>`).join('');
        popup.document.write(`<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Label Barcode Barang</title><style>body{font-family:Arial,sans-serif;margin:20px;color:#111}.labels{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.label{border:1px dashed #555;padding:12px;text-align:center;break-inside:avoid}.label strong{font-size:11px}.label h2{font-size:15px;margin:8px 0 3px}.label p{font-size:11px;margin:3px 0 8px;color:#555}.label img{display:block;width:150px;height:150px;margin:0 auto 7px}.label b{font-family:monospace;font-size:13px}@media print{body{margin:5mm}.labels{grid-template-columns:repeat(3,1fr)}.label{margin-bottom:4mm}}</style></head><body><main class="labels">${labels}</main><script>window.onload=()=>setTimeout(()=>window.print(),500)<\/script></body></html>`);
        popup.document.close();
    }
    document.querySelectorAll('.print-one').forEach(button => button.addEventListener('click', () => {
        const row = button.closest('.barcode-row');
        printLabels([{code: row.dataset.code, name: row.dataset.name, category: row.dataset.category}]);
    }));
    document.getElementById('printAll').addEventListener('click', () => {
        const items = [...document.querySelectorAll('.barcode-row')].map(row => ({code: row.dataset.code, name: row.dataset.name, category: row.dataset.category}));
        printLabels(items);
    });
</script>
</body>
</html>
