<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.test',
                'nama' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
        if ($admin->role !== 'admin') {
            $admin->update(['role' => 'admin']);
        }

        User::firstOrCreate(
            ['username' => 'petugas'],
            [
                'nama' => 'Petugas Demo',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
            ]
        );

        User::firstOrCreate(
            ['username' => 'peminjam'],
            [
                'nama' => 'Peminjam Demo',
                'password' => Hash::make('peminjam123'),
                'role' => 'peminjam',
            ]
        );


        Kategori::firstOrCreate([
            'nama_kategori' => 'Umum',
        ]);
    }
}
