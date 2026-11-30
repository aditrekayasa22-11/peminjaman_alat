<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Peminjaman | AlatKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen">
    <header class="bg-white border-b border-slate-100">
        <div class="max-w-4xl mx-auto px-5 py-5 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-400">Sistem Peminjaman</p>
                <h1 class="text-xl font-bold text-slate-800">Buat Peminjaman</h1>
            </div>
            <div class="flex items-center gap-4">
            <a href="{{ route('peminjaman.index') }}"
               class="text-sm font-semibold text-green-600 hover:underline">
                &larr; Kembali
            </a>
            @include('components.logout-button')
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto p-5 md:p-8">

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-100 text-sm text-red-600 rounded-xl">
                <p class="font-semibold mb-1">Data belum lengkap atau tidak valid:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($alat->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center">
                <p class="text-slate-500">Belum ada alat yang tersedia untuk dipinjam.</p>
                <a href="{{ route('alat.create') }}"
                   class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                    + Tambah Alat
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-100">
                <form action="{{ route('peminjaman.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
                    @csrf

                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4">
                        <label for="scanCode" class="block text-sm font-semibold text-slate-700">Scan QR / barcode alat</label>
                        <div class="mt-2 flex flex-col sm:flex-row gap-2">
                            <input id="scanCode" type="text" autocomplete="off" placeholder="Fokuskan di sini lalu scan dengan scanner USB"
                                   class="flex-1 px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <button type="button" id="cameraButton" class="px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">Scan Kamera</button>
                        </div>
                        <p id="scanStatus" class="mt-2 text-xs text-slate-500">Kode yang terbaca akan otomatis memilih alat pada daftar.</p>
                        <video id="scannerVideo" class="hidden mt-3 w-full max-h-64 rounded-xl bg-black" playsinline></video>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tanggal_pinjam" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Pinjam <span class="text-red-500">*</span></label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('tanggal_pinjam') border-red-400 @enderror">
                        </div>
                        <div>
                            <label for="tanggal_rencana_kembali" class="block text-sm font-medium text-slate-700 mb-2">Rencana Kembali <span class="text-red-500">*</span></label>
                            <input type="date" id="tanggal_rencana_kembali" name="tanggal_rencana_kembali"
                                   value="{{ old('tanggal_rencana_kembali', date('Y-m-d', strtotime('+3 days'))) }}"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm @error('tanggal_rencana_kembali') border-red-400 @enderror">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-sm font-medium text-slate-700">Alat yang Dipinjam <span class="text-red-500">*</span></label>
                            <button type="button" id="addRow"
                                    class="text-sm font-semibold text-green-600 hover:text-green-700">
                                + Tambah Baris
                            </button>
                        </div>

                        <div id="alatRows" class="space-y-3">
                            <div class="alat-row flex flex-col sm:flex-row gap-3">
                                <select name="alat[0][id_alat]" required
                                        class="flex-1 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm bg-white">
                                    <option value="">-- Pilih Alat --</option>
                                    @foreach($alat as $item)
                                        <option value="{{ $item->id_alat }}" @selected(old('alat.0.id_alat') == $item->id_alat)>
                                            {{ $item->kode_alat }} - {{ $item->nama_alat }} (stok: {{ $item->jumlah }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="number" name="alat[0][jumlah]" value="{{ old('alat.0.jumlah', 1) }}" min="1" required
                                       class="w-full sm:w-32 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
                                       placeholder="Jumlah">
                                <button type="button" class="removeRow px-4 py-3 rounded-xl border border-red-200 text-red-500 text-sm font-medium hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-2">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" rows="4" placeholder="Keterangan tambahan (opsional)"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('peminjaman.index') }}"
                           class="px-5 py-3 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white text-sm font-semibold shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </main>
</div>

@if(!$alat->isEmpty())
<script>
    const rows = document.getElementById('alatRows');
    const addRow = document.getElementById('addRow');
    let index = 1;
    const options = `{!! collect($alat)->map(fn ($item) => '<option value="'.$item->id_alat.'">'.e($item->kode_alat).' - '.e($item->nama_alat).' (stok: '.$item->jumlah.')</option>')->implode('') !!}`;
    const alatCatalog = @json($alatCatalog);
    const scanInput = document.getElementById('scanCode');
    const scanStatus = document.getElementById('scanStatus');
    const video = document.getElementById('scannerVideo');
    const cameraButton = document.getElementById('cameraButton');
    let cameraStream = null;
    let scanning = false;

    function addAlatRow(selectedId = '') {
        const row = document.createElement('div');
        row.className = 'alat-row flex flex-col sm:flex-row gap-3';
        row.innerHTML = `
            <select name="alat[${index}][id_alat]" required
                    class="flex-1 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm bg-white">
                <option value="">-- Pilih Alat --</option>
                ${options}
            </select>
            <input type="number" name="alat[${index}][jumlah]" value="1" min="1" required
                   class="w-full sm:w-32 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
                   placeholder="Jumlah">
            <button type="button" class="removeRow px-4 py-3 rounded-xl border border-red-200 text-red-500 text-sm font-medium hover:bg-red-50 transition">
                Hapus
            </button>
        `;
        rows.appendChild(row);
        const select = row.querySelector('select');
        const quantity = row.querySelector('input[type="number"]');
        select.value = selectedId;
        select.addEventListener('change', () => {
            const chosen = alatCatalog.find(item => item.id === select.value);
            if (chosen) quantity.max = chosen.stock;
            else quantity.removeAttribute('max');
        });
        if (selectedId) {
            const chosen = alatCatalog.find(item => item.id === selectedId);
            if (chosen) quantity.max = chosen.stock;
        }
        index++;
        return select;
    }

    addRow.addEventListener('click', () => addAlatRow());

    rows.addEventListener('click', (event) => {
        if (event.target.classList.contains('removeRow')) {
            if (rows.querySelectorAll('.alat-row').length > 1) {
                event.target.closest('.alat-row').remove();
            }
        }
    });

    function addScannedTool(rawCode) {
        const code = String(rawCode || '').trim().toLowerCase();
        const item = alatCatalog.find(tool => tool.code.toLowerCase() === code);
        if (!item) {
            scanStatus.textContent = `Kode "${rawCode}" tidak ditemukan di daftar alat tersedia.`;
            scanStatus.className = 'mt-2 text-xs text-red-600';
            scanInput.focus();
            return false;
        }

        const existing = [...rows.querySelectorAll('select')].find(select => select.value === item.id);
        if (existing) {
            const quantity = existing.closest('.alat-row').querySelector('input[type="number"]');
            quantity.value = Math.min(Number(quantity.value || 0) + 1, item.stock);
        } else {
            const blankSelect = [...rows.querySelectorAll('select')].find(select => !select.value);
            const select = blankSelect || addAlatRow();
            select.value = item.id;
            select.dispatchEvent(new Event('change'));
        }

        scanStatus.textContent = `${item.name} (${item.code}) berhasil ditambahkan.`;
        scanStatus.className = 'mt-2 text-xs text-green-700';
        scanInput.value = '';
        scanInput.focus();
        return true;
    }

    scanInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            addScannedTool(scanInput.value);
        }
    });

    async function stopCamera() {
        scanning = false;
        if (cameraStream) cameraStream.getTracks().forEach(track => track.stop());
        cameraStream = null;
        video.srcObject = null;
        video.classList.add('hidden');
        cameraButton.textContent = 'Scan Kamera';
    }

    cameraButton.addEventListener('click', async () => {
        if (scanning) { await stopCamera(); return; }
        if (!('BarcodeDetector' in window) || !navigator.mediaDevices?.getUserMedia) {
            scanStatus.textContent = 'Scan kamera belum didukung browser ini. Gunakan scanner USB atau ketik kode lalu tekan Enter.';
            scanStatus.className = 'mt-2 text-xs text-amber-700';
            scanInput.focus();
            return;
        }
        try {
            const supported = await BarcodeDetector.getSupportedFormats();
            const formats = ['qr_code', 'code_128', 'code_39', 'ean_13', 'ean_8', 'upc_a', 'upc_e'].filter(format => supported.includes(format));
            if (!formats.length) throw new Error('Browser tidak menyediakan format barcode yang didukung.');
            const detector = new BarcodeDetector({ formats });
            cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } }, audio: false });
            video.srcObject = cameraStream;
            video.classList.remove('hidden');
            await video.play();
            scanning = true;
            cameraButton.textContent = 'Hentikan Kamera';
            scanStatus.textContent = 'Arahkan kamera ke QR atau barcode alat.';
            scanStatus.className = 'mt-2 text-xs text-blue-700';

            const scanFrame = async () => {
                if (!scanning) return;
                try {
                    const results = await detector.detect(video);
                    if (results.length && addScannedTool(results[0].rawValue)) { await stopCamera(); return; }
                } catch (_) { /* Tunggu frame berikutnya. */ }
                if (scanning) requestAnimationFrame(scanFrame);
            };
            requestAnimationFrame(scanFrame);
        } catch (error) {
            await stopCamera();
            scanStatus.textContent = error.message || 'Kamera tidak dapat dibuka. Periksa izin kamera atau gunakan scanner USB.';
            scanStatus.className = 'mt-2 text-xs text-red-600';
        }
    });
</script>
@endif

</body>
</html>
