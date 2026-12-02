<x-guest-layout>
<div>
    <header class="auth-heading"><h1>Daftar sebagai Peminjam</h1><p>Buat akun untuk mengajukan peminjaman dan melihat riwayatmu</p></header>
    @if($errors->any())<div class="auth-error">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label class="auth-label" for="nama">Nama lengkap</label>
        <div class="auth-field"><svg class="auth-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><input class="auth-input" id="nama" type="text" name="nama" value="{{ old('nama') }}" required autofocus autocomplete="name" placeholder="Nama lengkap"></div>
        <label class="auth-label" for="username">Username</label>
        <div class="auth-field"><svg class="auth-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 9h10M7 13h6"/></svg><input class="auth-input" id="username" type="text" name="username" value="{{ old('username') }}" required autocomplete="username" placeholder="Buat username"></div>
        @error('username')<div class="auth-error">{{ $message }}</div>@enderror
        <label class="auth-label" for="password">Password</label>
        <div class="auth-field"><svg class="auth-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg><input class="auth-input" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"></div>
        @error('password')<div class="auth-error">{{ $message }}</div>@enderror
        <label class="auth-label" for="password_confirmation">Konfirmasi password</label>
        <div class="auth-field"><svg class="auth-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="m8 15 2 2 5-5"/></svg><input class="auth-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password"></div>
        <button class="auth-primary" type="submit" style="margin-top:15px">Daftar <span class="auth-arrow">→</span></button>
    </form>
    <p class="auth-register">Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Login</a></p>
</div>
</x-guest-layout>
