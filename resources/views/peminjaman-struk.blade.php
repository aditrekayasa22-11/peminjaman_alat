<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Peminjaman #{{ $peminjaman->id_peminjaman }} | AlatKu</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#e9edf2;color:#252525;font-family:"Courier New",monospace}.actions{max-width:390px;margin:22px auto 12px;display:flex;justify-content:center;gap:9px;font-family:Arial,sans-serif}.button{border:0;border-radius:8px;padding:10px 15px;background:#15803d;color:#fff;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer}.button.secondary{background:#fff;color:#334155;border:1px solid #d7dee7}.paper{position:relative;width:min(100% - 24px,360px);min-height:560px;margin:0 auto 28px;padding:26px 22px 24px;background-color:#fff;background-image:radial-gradient(ellipse at 10% 12%,#e8e8e8a0 0,transparent 28%),radial-gradient(ellipse at 91% 38%,#ededed80 0,transparent 25%),radial-gradient(ellipse at 23% 91%,#e5e5e570 0,transparent 26%);box-shadow:0 14px 38px #1923342b;overflow:hidden}.paper:before,.paper:after{content:"";position:absolute;left:-5px;right:-5px;height:11px;background:radial-gradient(circle at 6px 0,#e9edf2 6px,transparent 6.5px) repeat-x;background-size:12px 11px}.paper:before{top:0}.paper:after{bottom:0;transform:rotate(180deg)}.receipt-head{text-align:center;padding:2px 0 13px;border-bottom:1px dashed #555}.receipt-head h1{font-family:Arial,sans-serif;font-size:24px;line-height:1.05;letter-spacing:-.8px;margin:3px 0 7px;font-weight:900}.receipt-head .brand{font-family:Arial,sans-serif;font-weight:800;font-size:13px;letter-spacing:1.6px}.receipt-head p{font-size:9px;line-height:1.45;margin:3px 0;color:#454545}.receipt-id{display:flex;justify-content:space-between;gap:8px;margin:12px 0 2px;font-size:10px;font-weight:bold}.receipt-date{font-size:9px;margin:3px 0 11px}.rule{border:0;border-top:1px dashed #555;margin:9px 0}.items-head,.item-row{display:grid;grid-template-columns:25px 1fr 43px;gap:5px}.items-head{font-size:10px;font-weight:bold;padding:1px 0 5px;border-bottom:1px dotted #777}.items-head span:last-child,.qty{text-align:right}.item-row{padding:6px 0 5px;border-bottom:1px dotted #aaa;align-items:start;font-size:10px;line-height:1.35}.item-no{font-size:9px}.item-name{font-weight:bold;overflow-wrap:anywhere}.item-code{display:block;font-weight:normal;color:#555;font-size:9px;margin-top:2px}.qty{white-space:nowrap}.totals{padding:5px 0 2px;font-size:10px}.total-line{display:flex;justify-content:space-between;gap:8px;padding:3px 0}.total-line.strong{font-size:11px;font-weight:bold}.payment-info{font-size:9px;line-height:1.55}.payment-info div{display:flex;justify-content:space-between;gap:8px}.thanks{text-align:center;font-size:10px;font-weight:bold;margin:14px 0 10px}.barcode{height:43px;width:80%;margin:0 auto 5px;background:repeating-linear-gradient(90deg,#161616 0 2px,transparent 2px 4px,#161616 4px 5px,transparent 5px 8px,#161616 8px 11px,transparent 11px 13px,#161616 13px 14px,transparent 14px 17px);}.barcode-label{text-align:center;font-size:9px;letter-spacing:1.3px}.receipt-foot{text-align:center;margin-top:12px;padding-top:8px;border-top:1px dashed #777;font-size:9px;line-height:1.45}
        @media(max-width:420px){.actions{margin-top:12px}.paper{padding-left:19px;padding-right:19px}}
        @page{size:80mm 297mm;margin:0}
        @media print{body{background:#fff}.actions{display:none}.paper{width:80mm;min-height:0;margin:0;padding:2mm;box-shadow:none;background-color:#fff!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;page-break-inside:avoid;break-inside:avoid}.paper:before,.paper:after{display:none}.receipt-head{padding:1px 0 6px;margin-bottom:6px}.receipt-head h1{font-size:16px;line-height:1.1;margin:2px 0}.receipt-head .brand{font-size:11px}.receipt-head p{font-size:8px;line-height:1.3;margin:2px 0}.receipt-id{margin:8px 0 2px;font-size:9px}.receipt-date{font-size:8px;margin:2px 0 6px}.payment-info{font-size:8px;margin:3px 0}.rule{margin:5px 0}.items-head,.item-row,.totals,.total-line{font-size:8px;line-height:1.2}.item-row{padding:3px 0}.items-head{padding:1px 0 3px}.qty,.item-code{font-size:7px}.thanks{font-size:8px;margin-top:6px}.barcode{height:20px;margin:4px 0}.barcode-label{font-size:8px}.receipt-foot{font-size:7px;line-height:1.2;margin-top:6px}}
    </style>
</head>
<body>
    <div class="actions"><a href="{{ route('peminjaman.index') }}" class="button secondary">Kembali</a><button class="button" onclick="window.print()">Cetak Struk</button><button class="button secondary" onclick="window.print()">Simpan sebagai PDF</button></div>
    <article class="paper">
        <header class="receipt-head">
            <div class="brand">ALATKU · LAB RPL</div>
            <h1>BUKTI PEMINJAMAN</h1>
            <p>LABORATORIUM REKAYASA PERANGKAT LUNAK</p>
        </header>
        <div class="receipt-id"><span>NO. PMJ</span><span>#{{ str_pad($peminjaman->id_peminjaman, 5, '0', STR_PAD_LEFT) }}</span></div>
        <div class="receipt-date">TANGGAL CETAK: {{ now()->format('d/m/Y H:i') }}</div>
        <div class="payment-info"><div><span>PEMINJAM</span><strong>{{ $peminjaman->user->nama ?? $peminjaman->user->name ?? '-' }}</strong></div><div><span>STATUS</span><strong>{{ strtoupper($peminjaman->status) }}</strong></div></div>
        <hr class="rule">
        <div class="payment-info"><div><span>TGL. PINJAM</span><span>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</span></div><div><span>RENCANA KEMBALI</span><span>{{ \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->format('d/m/Y') }}</span></div>
            @if($peminjaman->pengembalian)<div><span>TANGGAL KEMBALI</span><span>{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_kembali)->format('d/m/Y') }}</span></div>@endif
        </div>
        <hr class="rule">
        <div class="items-head"><span>QTY</span><span>ITEM / KODE ALAT</span><span>UNIT</span></div>
        @foreach($peminjaman->detail as $detail)
            <div class="item-row"><span class="item-no">{{ str_pad($detail->jumlah,2,'0',STR_PAD_LEFT) }}</span><span class="item-name">{{ strtoupper($detail->alat->nama_alat ?? 'ALAT DIHAPUS') }}<span class="item-code">KODE: {{ $detail->alat->kode_alat ?? '-' }}</span></span><span class="qty">{{ $detail->jumlah }}</span></div>
        @endforeach
        <div class="totals">
            <div class="total-line"><span>JENIS ALAT:</span><span>{{ $peminjaman->detail->count() }}</span></div>
            <div class="total-line strong"><span>TOTAL UNIT:</span><span>{{ $peminjaman->detail->sum('jumlah') }}</span></div>
            @if($peminjaman->pengembalian)<div class="total-line"><span>TERLAMBAT:</span><span>{{ $peminjaman->pengembalian->terlambat }} HARI</span></div><div class="total-line strong"><span>DENDA:</span><span>Rp{{ number_format($peminjaman->pengembalian->denda,0,',','.') }}</span></div><div class="total-line"><span>STATUS DENDA:</span><span>{{ $peminjaman->pengembalian->denda > 0 ? strtoupper(str_replace('_',' ', $peminjaman->pengembalian->status_pembayaran)) : 'TIDAK ADA DENDA' }}</span></div>@endif
        </div>
        @if($peminjaman->keterangan)<hr class="rule"><div class="payment-info"><strong>CATATAN:</strong><br>{{ $peminjaman->keterangan }}</div>@endif
        <hr class="rule">
        <p class="thanks">SIMPAN STRUK INI SEBAGAI BUKTI</p>
        <div class="barcode" aria-hidden="true"></div>
        <div class="barcode-label">PMJ-{{ str_pad($peminjaman->id_peminjaman, 8, '0', STR_PAD_LEFT) }}</div>
        <footer class="receipt-foot">Terima kasih telah menggunakan fasilitas laboratorium.<br>AlatKu · Peminjaman & Pengembalian Alat</footer>
    </article>
</body>
</html>
