<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Peminjaman Alat</title>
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
               class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4"/>
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>

            <!-- Data Alat -->
            <a href="{{ route('alat.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7h-9M14 17H5M18 12H5"/>
                </svg>
                <span>Data Alat</span>
            </a>

            <a href="{{ route('barcode.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5v14M7 5v14m4-14v14m3-14v14m3-14v14m3-14v14"/></svg>
                <span>Alat &amp; Barcode</span>
            </a>

            <!-- Peminjaman -->
            <a href="{{ route('peminjaman.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <span>Transaksi</span>
            </a>

            <!-- Pengembalian -->
            <a href="{{ route('pengembalian.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0112-4l3 4M19 15a7 7 0 01-12 4l-3-4"/>
                </svg>
                <span>Pengembalian</span>
            </a>

            <!-- Kategori Alat -->
            <a href="{{ route('kategori.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8zm6 0a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
                <span>Kategori Alat</span>
            </a>

            <p class="text-[11px] uppercase tracking-widest text-green-200 px-4 mt-8 mb-4">Laporan</p>

            <a href="{{ route('laporan.index') }}"
               class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-6m3 6v-4m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v10a2 2 0 01-2 2z"/>
                </svg>
                <span>Laporan PDF/Word</span>
            </a>
            <a href="{{ route('log-aktivitas.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>◷</span><span>Log Aktivitas</span></a>
            <a href="{{ route('pengaturan.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl text-green-50"><span>⚙</span><span>Pengaturan</span></a>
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
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">Dashboard</h2>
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
            <!-- Welcome -->
            <div class="gradient-green rounded-3xl p-7 md:p-9 text-white relative overflow-hidden animate-fade-in mb-8">
                <div class="absolute -right-10 -top-20 w-64 h-64 bg-white/10 rounded-full"></div>
                <div class="absolute right-32 -bottom-28 w-72 h-72 bg-white/5 rounded-full"></div>
                <div class="relative z-10">
                    <p class="text-green-100 mb-2">Selamat datang kembali 👋</p>
                    <h1 class="text-2xl md:text-3xl font-bold mb-3">Kelola Peminjaman Alat dengan Mudah</h1>
                    <p class="text-green-100 max-w-xl text-sm md:text-base">
                        Pantau alat, peminjaman, pengembalian, dan aktivitas sistem dalam satu dashboard.
                    </p>
                    <a href="{{ route('peminjaman.create') }}"
                       class="inline-block mt-6 bg-white text-green-700 px-5 py-3 rounded-xl font-semibold text-sm shadow-lg hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        + Buat Peminjaman
                    </a>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 card-hover animate-slide-up">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Total Alat</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $total_alat }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM7 7V5a2 2 0 012-2h6a2 2 0 012 2v2"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-green-600 mt-5">↑ 12% dari bulan lalu</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-gray-100 card-hover animate-slide-up" style="animation-delay:.1s">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Sedang Dipinjam</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $dipinjam }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-yellow-100 text-yellow-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-yellow-600 mt-5">8 menunggu pengembalian</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-gray-100 card-hover animate-slide-up" style="animation-delay:.2s">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Alat Tersedia</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $total_alat }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-blue-600 mt-5">Unit alat tersedia</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-gray-100 card-hover animate-slide-up" style="animation-delay:.3s">
                    <div class="flex justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Total Anggota</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $total_user }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-purple-600 mt-5">Akun terdaftar</p>
                </div>
            </div>

            <!-- Bottom -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 overflow-hidden animate-slide-up">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="font-bold text-gray-800">Aktivitas Terbaru</h3>
                            <p class="text-xs text-gray-400 mt-1">Aktivitas peminjaman terbaru</p>
                        </div>
                        <a href="{{ route('peminjaman.index') }}" class="text-sm text-green-600 font-semibold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <div class="p-5 flex items-center gap-4 hover:bg-green-50/50 transition">
                            <div class="w-11 h-11 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">✓</div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">Budi meminjam Laptop Lenovo</p>
                                <p class="text-xs text-gray-400 mt-1">10 menit yang lalu</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Disetujui</span>
                        </div>
                        <div class="p-5 flex items-center gap-4 hover:bg-green-50/50 transition">
                            <div class="w-11 h-11 rounded-xl bg-yellow-100 text-yellow-600 flex items-center justify-center">⏱</div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">Andi mengajukan peminjaman</p>
                                <p class="text-xs text-gray-400 mt-1">35 menit yang lalu</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Menunggu</span>
                        </div>
                        <div class="p-5 flex items-center gap-4 hover:bg-green-50/50 transition">
                            <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">↩</div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">Sinta mengembalikan Proyektor</p>
                                <p class="text-xs text-gray-400 mt-1">1 jam yang lalu</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Kembali</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 animate-slide-up">
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-800">Status Alat</h3>
                        <p class="text-xs text-gray-400 mt-1">Kondisi alat saat ini</p>
                    </div>
                    <div class="mb-6">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-600">Tersedia</span>
                            <span class="text-sm font-bold text-green-600">68%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500 rounded-full progress-bar" style="width:68%"></div>
                        </div>
                    </div>
                    <div class="mb-6">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-600">Dipinjam</span>
                            <span class="text-sm font-bold text-yellow-600">26%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-yellow-500 rounded-full progress-bar" style="width:26%"></div>
                        </div>
                    </div>
                    <div class="mb-8">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-600">Rusak</span>
                            <span class="text-sm font-bold text-red-500">6%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-red-500 rounded-full progress-bar" style="width:6%"></div>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-green-50 p-5 border border-green-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-green-500 text-white flex items-center justify-center animate-pulse-soft">✓</div>
                            <div>
                                <p class="text-sm font-bold text-green-800">Kondisi Baik</p>
                                <p class="text-xs text-green-600">Mayoritas alat siap digunakan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} AlatKu — Sistem Peminjaman Alat
            </div>
        </section>
    </main>
</div>
</body>
</html>
