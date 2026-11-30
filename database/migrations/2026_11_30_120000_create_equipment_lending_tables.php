<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'id_user')) $table->renameColumn('id', 'id_user');
            if (Schema::hasColumn('users', 'name')) $table->string('name')->nullable()->change();
            if (Schema::hasColumn('users', 'email')) $table->string('email')->nullable()->change();
            if (!Schema::hasColumn('users', 'nama')) $table->string('nama', 100)->default('Administrator');
            if (!Schema::hasColumn('users', 'username')) $table->string('username', 50)->nullable()->unique();
            if (!Schema::hasColumn('users', 'role')) $table->string('role', 20)->default('admin');
        });
        Schema::table('kategori', function (Blueprint $table) {
            if (!Schema::hasColumn('kategori', 'id_kategori')) $table->renameColumn('id', 'id_kategori');
            if (!Schema::hasColumn('kategori', 'nama_kategori')) $table->string('nama_kategori', 100)->unique();
            if (!Schema::hasColumn('kategori', 'created_at')) $table->timestamps();
        });
        if (!Schema::hasTable('alat')) Schema::create('alat', function (Blueprint $table) {
            $table->id('id_alat'); $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori');
            $table->string('kode_alat', 30)->unique(); $table->string('nama_alat', 100);
            $table->unsignedInteger('jumlah')->default(0); $table->string('kondisi', 30)->default('baik');
            $table->string('lokasi', 100)->nullable(); $table->text('keterangan')->nullable();
        });
        if (!Schema::hasTable('peminjaman')) Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman'); $table->foreignId('id_user')->constrained('users', 'id_user');
            $table->date('tanggal_pinjam'); $table->date('tanggal_rencana_kembali'); $table->date('tanggal_disetujui')->nullable();
            $table->string('status', 20)->default('menunggu'); $table->text('keterangan')->nullable(); $table->timestamps();
            $table->index(['id_user', 'status']);
        });
        if (!Schema::hasTable('detail_peminjaman')) Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id('id_detail'); $table->foreignId('id_peminjaman')->constrained('peminjaman', 'id_peminjaman')->cascadeOnDelete();
            $table->foreignId('id_alat')->constrained('alat', 'id_alat'); $table->unsignedInteger('jumlah');
            $table->unique(['id_peminjaman', 'id_alat']);
        });
        if (!Schema::hasTable('pengembalian')) Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian'); $table->foreignId('id_peminjaman')->unique()->constrained('peminjaman', 'id_peminjaman');
            $table->date('tanggal_kembali'); $table->string('kondisi_kembali', 30)->default('baik');
            $table->unsignedInteger('terlambat')->default(0); $table->unsignedBigInteger('denda')->default(0);
            $table->text('keterangan')->nullable(); $table->timestamp('created_at')->useCurrent();
        });
        if (!Schema::hasTable('log_aktivitas')) Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id('id_log'); $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->string('aktivitas', 255); $table->timestamp('waktu')->useCurrent();
        });
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared("CREATE TRIGGER IF NOT EXISTS alat_jumlah_nonnegative_insert BEFORE INSERT ON alat WHEN NEW.jumlah < 0 BEGIN SELECT RAISE(ABORT, 'Stok alat tidak boleh negatif'); END");
            DB::unprepared("CREATE TRIGGER IF NOT EXISTS alat_jumlah_nonnegative_update BEFORE UPDATE OF jumlah ON alat WHEN NEW.jumlah < 0 BEGIN SELECT RAISE(ABORT, 'Stok alat tidak boleh negatif'); END");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS alat_jumlah_nonnegative_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS alat_jumlah_nonnegative_update');
        }
        Schema::dropIfExists('log_aktivitas'); Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('detail_peminjaman'); Schema::dropIfExists('peminjaman'); Schema::dropIfExists('alat');
    }
};
