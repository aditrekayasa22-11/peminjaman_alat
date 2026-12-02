<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Restore Database | AlatKu</title>@vite(['resources/css/app.css'])</head><body class="bg-slate-50 text-slate-800"><main class="max-w-3xl mx-auto p-6 md:p-9"><div class="flex items-center gap-2 mb-6"><a href="{{ route('pengaturan.index') }}" class="text-sm text-green-700 hover:underline">&larr; Kembali ke Pengaturan</a></div><p class="text-sm text-green-700">Administrasi AlatKu</p><h1 class="text-3xl font-bold">Restore Database</h1><p class="text-sm text-slate-500 mb-8">Unggah file backup SQL (.sql) yang diunduh sebelumnya untuk memulihkan database.</p>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white p-6 rounded-2xl border">
    <form method="POST" action="{{ route('backup.restore') }}" enctype="multipart/form-data" onsubmit="return confirm('Anda yakin ingin merestore database? Data yang ada akan ditimpa dengan file yang diunggah.');">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-slate-700 mb-2">Pilih file backup SQL</label>
            <input type="file" name="file" accept=".sql" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" required>
            <p class="mt-1 text-xs text-slate-400">Hanya file .sql yang diizinkan. Maksimal ukuran 64 MB.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold">Proses Restore</button>
            <a href="{{ route('backup.download') }}" class="border border-slate-200 hover:border-green-600 text-green-700 hover:text-green-800 px-6 py-3 rounded-xl font-semibold">Unduh Backup Baru</a>
        </div>
        <p class="mt-4 text-xs text-slate-500"><strong>Peringatan:</strong> Proses restore akan menimpa semua data yang ada di database dengan isi file backup. Pastikan file yang diunggah adalah backup yang valid dan terbaru.</p>
    </form>
</div></main></body></html>
