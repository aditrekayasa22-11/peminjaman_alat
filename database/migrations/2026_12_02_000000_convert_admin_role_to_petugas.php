<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Akun petugas/admin lama tetap dapat dipakai untuk operasional.
        DB::table('users')->where('role', 'admin')->update(['role' => 'petugas']);
    }

    public function down(): void
    {
        // Tidak mengubah kembali akun petugas yang mungkin dibuat setelah migrasi.
    }
};
