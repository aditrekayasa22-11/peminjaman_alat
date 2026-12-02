<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pengembalian', 'status_pembayaran')) {
            Schema::table('pengembalian', function (Blueprint $table) {
                $table->string('status_pembayaran', 20)->default('belum_lunas')->after('denda');
                $table->timestamp('tanggal_bayar')->nullable()->after('status_pembayaran');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengembalian', 'tanggal_bayar')) {
            Schema::table('pengembalian', function (Blueprint $table) {
                $table->dropColumn('tanggal_bayar');
            });
        }

        if (Schema::hasColumn('pengembalian', 'status_pembayaran')) {
            Schema::table('pengembalian', function (Blueprint $table) {
                $table->dropColumn('status_pembayaran');
            });
        }
    }
};
