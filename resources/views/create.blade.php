<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($alat) ? 'Edit Alat' : 'Tambah Alat' }} | AlatKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#16a34a',
                        darkgreen: '#166534',
                        lightgreen: '#f0fdf4',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-out',
                        'slide-up': 'slideUp 0.7s ease-out',
                        'float': 'float 3s ease-in-out infinite',
                        'pulse-soft': 'pulseSoft 2s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(25px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-8px)' }
                        },
                        pulseSoft: {
                            '0%, 100%': { transform: 'scale(1)', opacity: '1' },
                            '50%': { transform: 'scale(1.04)', opacity: '.8' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * { scroll-behavior: smooth; }
        body { font-family: 'Inter', Arial, sans-serif; background: #f8fafc; }
        .card-hover { transition: all .35s ease; }
        .card-hover:hover { transform: translateY(-7px); box-shadow: 0 20px 40px rgba(22, 163, 74, .12); }
        .sidebar-link { transition: all .3s ease; }
        .sidebar-link:hover { transform: translateX(5px); }
        .sidebar-link.active { background: rgba(255,255,255,.15); box-shadow: inset 3px 0 0 white; }
        .gradient-green {
            background: linear-gradient(135deg, #166534 0%, #16a34a 50%, #22c55e 100%);
        }
        .progress-bar { animation: progressAnimation 1.4s ease-out; }
        @keyframes progressAnimation { from { width: 0; } }
    </style>
</head>
<body>
<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="hidden lg:flex w-72 gradient-green text-white flex-col fixed left-0 top-0 bottom-0 z-50">
        <div class="h-24 flex items-center px-7 border-b border-white/10">
            <div class="w-12 h-12 rounded-2xl bg-white text-green-600 flex items-center justify-center shadow-lg animate-float">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5h6"/>
                </svg>
            </div>
            <div class="ml-4">
                <h1 class="font-bold text-lg">AlatKu</h1>
                <p class="text-xs text-green-100">Sistem Peminjaman</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-7 space-y-2">
            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mb-4">Menu Utama</p>

            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Data Alat -->
            <a href="{{ route('alat.index') }}"
               class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7h-9M14 17H5M18 12H5"/>
                </svg>
                <span class="font-medium">Data Alat</span>
            </a>

            <a href="{{ route('barcode.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5v14M7 5v14m4-14v14m3-14v14m3-14v14m3-14v14"/></svg><span>Barcode Barang</span></a>

            <!-- Peminjaman -->
            <a href="{{ route('peminjaman.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <span>Peminjaman</span>
            </a>

            <!-- Pengembalian -->
            <a href="{{ route('pengembalian.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-4l3 4M19 15a7 7 0 01-12 4l-3-4"/>
                </svg>
                <span>Pengembalian</span>
            </a>

            <!-- Anggota -->
            <a href="#"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8zm6 0a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
                <span>Anggota</span>
            </a>

            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mt-8 mb-4">Laporan</p>

            <a href="#"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-6m3 6v-4m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v10a2 2 0 01-2 2z"/>
                </svg>
                <span>Laporan</span>
            </a>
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
    <main class="flex-1 lg:ml-72">
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-5 md:px-8 sticky top-0 z-40">
            <div>
                <p class="text-sm text-gray-400">Sistem Peminjaman</p>
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">Tambah Alat</h2>
            </div>
            <div class="flex items-center gap-4">
                <button class="relative w-11 h-11 rounded-xl bg-green-50 text-green-600 hover:bg-green-100 transition">
                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/>
                    </svg>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                </button>
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl gradient-green text-white flex items-center justify-center font-bold shadow-lg">
                        {{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}
                    </div>
                    <div class="hidden md:block">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->nama ?? 'Administrator' }}</p>
                        <p class="text-xs text-gray-400">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</p>
                    </div>
                </div>
                @include('components.logout-button')
            </div>
        </header>

        <section class="p-5 md:p-8">

            <div class="mb-8 animate-fade-in">
                <a href="{{ route('alat.index') }}" class="text-sm text-green-600 font-semibold hover:underline">← Kembali ke Data Alat</a>
                <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ isset($alat) ? 'Edit Alat' : 'Tambah Alat Baru' }}</h1>
                <p class="text-sm text-gray-400 mt-1">Isi data alat yang akan dapat dipinjam.</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-sm text-red-600">
                    Data belum lengkap atau tidak valid. Periksa kembali isian di bawah.
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 max-w-3xl animate-slide-up">
                <form action="{{ isset($alat) ? route('alat.update', $alat->id_alat) : route('alat.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
                    @csrf
                    @if(isset($alat))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="kode_alat" class="block text-sm font-medium text-gray-700 mb-2">Kode Alat <span class="text-red-500">*</span></label>
                        <input type="text" id="kode_alat" name="kode_alat" maxlength="30" value="{{ old('kode_alat', $alat->kode_alat ?? '') }}" placeholder="Contoh: ALT-001"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('kode_alat') border-red-400 @enderror">
                        <div class="flex flex-wrap gap-2 mt-2">
                            <button type="button" id="generateKode" class="px-3 py-2 rounded-lg bg-green-50 text-green-700 text-xs font-semibold hover:bg-green-100">Buat kode otomatis</button>
                            <button type="button" id="printLabel" class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">Cetak label QR</button>
                        </div>
                        <div id="labelPreview" class="hidden mt-3 p-3 border border-dashed border-gray-300 rounded-xl bg-white w-fit text-center">
                            <img id="qrPreview" alt="QR kode alat" class="w-28 h-28 mx-auto">
                            <p id="qrCodeText" class="mt-1 text-xs font-bold text-gray-700"></p>
                        </div>
                        @error('kode_alat')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nama_alat" class="block text-sm font-medium text-gray-700 mb-2">Nama Alat <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat ?? '') }}" placeholder="Contoh: Proyektor Epson"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('nama_alat') border-red-400 @enderror">
                        @error('nama_alat')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $alat->kategori->nama_kategori ?? '') }}" placeholder="Contoh: Elektronik"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('kategori') border-red-400 @enderror">
                        @error('kategori')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-2">Jumlah / Stok <span class="text-red-500">*</span></label>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $alat->jumlah ?? '') }}" placeholder="0" min="0"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('jumlah') border-red-400 @enderror">
                        @error('jumlah')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    </div>

                    <div>
                        <label for="kondisi" class="block text-sm font-medium text-gray-700 mb-2">Kondisi <span class="text-red-500">*</span></label>
                        <select id="kondisi" name="kondisi" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm bg-white @error('kondisi') border-red-400 @enderror">
                            @php
                                $kondisiTerpilih = old('kondisi', isset($alat) ? ucwords(str_replace('_', ' ', $alat->kondisi)) : 'Baik');
                            @endphp
                            @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $k)
                                <option value="{{ $k }}" @selected($kondisiTerpilih === $k)>{{ $k }}</option>
                            @endforeach
                        </select>
                        @error('kondisi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $alat->lokasi ?? '') }}" placeholder="Contoh: Lab Komputer"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('lokasi') border-red-400 @enderror">
                        @error('lokasi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Keterangan tambahan (opsional)"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi', $alat->keterangan ?? '') }}</textarea>
                        @error('deskripsi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('alat.index') }}" class="px-5 py-3 rounded-xl border border-gray-200 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
                        <button type="submit" class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition">
                            {{ isset($alat) ? 'Perbarui Alat' : 'Simpan Alat' }}
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} AlatKu — Sistem Peminjaman Alat
            </div>
        </section>
    </main>
</div>
<script>
    (() => {
        const codeInput = document.getElementById('kode_alat');
        const preview = document.getElementById('labelPreview');
        const qr = document.getElementById('qrPreview');
        const codeText = document.getElementById('qrCodeText');
        const qrUrl = (code) => `https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=8&data=${encodeURIComponent(code)}`;

        function updateLabel() {
            const code = codeInput.value.trim();
            preview.classList.toggle('hidden', !code);
            if (!code) return;
            qr.src = qrUrl(code);
            codeText.textContent = code;
        }

        codeInput.addEventListener('input', updateLabel);
        document.getElementById('generateKode').addEventListener('click', () => {
            const stamp = Date.now().toString(36).toUpperCase();
            const random = Math.random().toString(36).slice(2, 6).toUpperCase();
            codeInput.value = `ALT-${stamp}-${random}`.slice(0, 30);
            updateLabel();
        });
        document.getElementById('printLabel').addEventListener('click', () => {
            const code = codeInput.value.trim();
            if (!code) { alert('Isi atau buat kode alat terlebih dahulu.'); codeInput.focus(); return; }
            const popup = window.open('', '_blank', 'width=420,height=520');
            if (!popup) { alert('Izinkan pop-up untuk mencetak label.'); return; }
            const name = (document.getElementById('nama_alat').value || 'Alat Laboratorium').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
            popup.document.write(`<!doctype html><html><head><title>Label ${code}</title><style>body{font-family:Arial,sans-serif;text-align:center;padding:25px}.label{width:260px;margin:auto;padding:18px;border:1px dashed #64748b;border-radius:12px}img{width:190px;height:190px}h2{font-size:18px;margin:8px 0}p{font-size:14px;font-weight:bold}</style></head><body><div class="label"><h2>${name}</h2><img src="${qrUrl(code)}" alt="QR"><p>${code}</p><small>AlatKu · Laboratorium RPL</small></div><script>window.onload=()=>setTimeout(()=>window.print(),400)<\/script></body></html>`);
            popup.document.close();
        });
        updateLabel();
    })();
</script>
</body>
</html>
