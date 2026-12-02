<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdminPageController extends Controller
{
    public function laporan()
    {
        return view('laporan', $this->reportData());
    }

    public function laporanWord(): Response
    {
        return response()->view('laporan-word', $this->reportData(), 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-peminjaman-alat.doc"',
        ]);
    }

    public function logAktivitas()
    {
        $logs = LogAktivitas::with('user')->latest('waktu')->paginate(30);

        return view('log-aktivitas', compact('logs'));
    }

    public function pengaturan()
    {
        return view('pengaturan');
    }

    public function backup()
    {
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Backup database diunduh',
            'waktu' => now(),
        ]);

        $connection = DB::connection();
        abort_unless($connection->getDriverName() === 'mysql', 501, 'Backup SQL saat ini tersedia untuk database MySQL.');
        // MySQL's schema listing tanpa nama schema dapat mencakup semua database
        // pada server, jadi batasi backup ke database yang dipakai aplikasi.
        $tables = Schema::getTableListing($connection->getDatabaseName(), false);

        $filename = 'alatku-backup-' . now()->format('Y-m-d-His') . '.sql';
        return response()->streamDownload(
            function () use ($tables, $connection): void {
                $pdo = $connection->getPdo();
                echo "-- Backup database AlatKu dibuat " . now()->toDateTimeString() . "\n";
                echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

                foreach ($tables as $table) {
                    $quotedTable = '`' . str_replace('`', '``', $table) . '`';
                    $definition = (array) $connection->select("SHOW CREATE TABLE {$quotedTable}")[0];
                    $createSql = $definition['Create Table'] ?? array_values($definition)[1];
                    echo "DROP TABLE IF EXISTS {$quotedTable};\n{$createSql};\n\n";

                    $columns = Schema::getColumnListing($table);
                    $quotedColumns = implode(', ', array_map(fn ($column) => '`' . str_replace('`', '``', $column) . '`', $columns));
                    foreach (DB::table($table)->cursor() as $row) {
                        $values = array_map(function ($column) use ($row, $pdo) {
                            $value = $row->{$column};
                            return $value === null ? 'NULL' : $pdo->quote((string) $value);
                        }, $columns);
                        echo "INSERT INTO {$quotedTable} ({$quotedColumns}) VALUES (" . implode(', ', $values) . ");\n";
                    }
                    echo "\n";
                }

                echo "SET FOREIGN_KEY_CHECKS=1;\n";
            },
            $filename,
            ['Content-Type' => 'application/sql; charset=UTF-8']
        );
    }

    public function showRestore()
    {
        return view('backup-restore');
    }

    public function restore(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:sql,text/plain,application/octet-stream|max:65536',
        ]);

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => 'Mulai restore database',
            'waktu' => now(),
        ]);

        $path = $request->file('file')->getRealPath();
        $sql = file_get_contents($path);

        if ($sql === false) {
            return back()->withErrors(['file' => 'Gagal membaca file SQL.']);
        }

        $connection = DB::connection();
        if ($connection->getDriverName() !== 'mysql') {
            return back()->withErrors(['file' => 'Restore saat ini hanya tersedia untuk database MySQL.']);
        }

        $statements = array_filter(array_map('trim', explode(';', $sql)));

        try {
            DB::transaction(function () use ($connection, $statements) {
                foreach ($statements as $statement) {
                    if (empty($statement)) {
                        continue;
                    }
                    $connection->statement($statement . ';');
                }
            });

            LogAktivitas::create([
                'id_user' => auth()->id(),
                'aktivitas' => 'Restore database selesai',
                'waktu' => now(),
            ]);

            return back()->with('success', 'Database berhasil direstore dari backup.');
        } catch (\Exception $e) {
            LogAktivitas::create([
                'id_user' => auth()->id(),
                'aktivitas' => 'Restore database gagal: ' . $e->getMessage(),
                'waktu' => now(),
            ]);

            return back()->withErrors(['file' => 'Gagal merestore database: ' . $e->getMessage()]);
        }
    }

    private function reportData(): array
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat', 'pengembalian'])
            ->latest('id_peminjaman')->get();

        return [
            'alat' => Alat::with('kategori')->orderBy('nama_alat')->get(),
            'peminjaman' => $peminjaman,
            'ringkasan' => [
                'jumlah_alat' => Alat::count(),
                'total_stok_tersedia' => Alat::sum('jumlah'),
                'menunggu' => $peminjaman->where('status', 'menunggu')->count(),
                'disetujui' => $peminjaman->where('status', 'disetujui')->count(),
                'dikembalikan' => $peminjaman->where('status', 'dikembalikan')->count(),
                'total_denda' => $peminjaman->sum(fn ($item) => $item->pengembalian?->denda ?? 0),
            ],
        ];
    }
}
