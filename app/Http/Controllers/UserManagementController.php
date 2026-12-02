<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('pengguna.index', [
            'users' => User::withCount('peminjaman')->orderBy('nama')->paginate(20),
            'counts' => [
                'admin' => User::where('role', 'admin')->count(),
                'petugas' => User::where('role', 'petugas')->count(),
                'peminjam' => User::where('role', 'peminjam')->count(),
                'blocked' => User::where('is_active', false)->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        $this->log("Akun {$user->username} dibuat dengan role {$user->role}");

        return redirect()->route('pengguna.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function updateRole(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', 'in:admin,petugas,peminjam']]);
        $user = User::findOrFail($id);

        abort_if($user->id_user === Auth::id() && $data['role'] !== 'admin', 422, 'Role akun yang sedang digunakan tidak dapat diturunkan.');
        abort_if($user->role === 'admin' && $data['role'] !== 'admin' && $user->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1, 422, 'Sistem harus memiliki minimal satu Admin aktif.');

        $oldRole = $user->role;
        $user->update(['role' => $data['role']]);
        $this->log("Role akun {$user->username} diubah dari {$oldRole} menjadi {$user->role}");

        return redirect()->route('pengguna.index')->with('success', 'Role akun berhasil diperbarui.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        abort_if($user->id_user === Auth::id(), 422, 'Akun yang sedang digunakan tidak dapat diblokir sendiri.');
        abort_if($user->role === 'admin' && $user->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1, 422, 'Sistem harus memiliki minimal satu Admin aktif.');

        $user->is_active = ! $user->is_active;
        $user->save();
        $this->log("Akun {$user->username} " . ($user->is_active ? 'diaktifkan kembali' : 'diblokir'));

        return redirect()->route('pengguna.index')->with('success', $user->is_active ? 'Akun berhasil diaktifkan.' : 'Akun berhasil diblokir.');
    }

    private function log(string $activity): void
    {
        LogAktivitas::create(['id_user' => Auth::id(), 'aktivitas' => $activity, 'waktu' => now()]);
    }
}
