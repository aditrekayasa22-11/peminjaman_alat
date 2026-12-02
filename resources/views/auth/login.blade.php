<x-guest-layout>
<div>
    <header class="auth-heading"><h1>Welcome Back</h1><p>Sign in to continue</p></header>
    <x-auth-session-status class="mb-3" :status="session('status')" />
    @if($errors->any())<div class="auth-error">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="auth-label" for="username">Username</label>
        <div class="auth-field"><svg class="auth-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><input class="auth-input" id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Username atau email"></div>
        <label class="auth-label" for="password">Password</label>
        <div class="auth-field"><svg class="auth-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg><input class="auth-input" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password"><button class="auth-eye" type="button" id="togglePassword" aria-label="Tampilkan password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.5"/><path d="m3 3 18 18"/></svg></button></div>
        <div class="auth-options"><label><input type="checkbox" name="remember"> Remember me</label><a class="auth-link" href="{{ route('password.request') }}">Forgot Password?</a></div>
        <button class="auth-primary" type="submit">Login <span class="auth-arrow">→</span></button>
    </form>
    <div class="auth-demo-group" aria-label="Isi otomatis akun demo">
        <button class="auth-demo" type="button" data-username="admin" data-password="admin123">Admin</button>
        <button class="auth-demo" type="button" data-username="petugas" data-password="petugas123">Petugas</button>
        <button class="auth-demo" type="button" data-username="peminjam" data-password="peminjam123">Peminjam</button>
    </div>
    <p class="auth-register">Don't have an account? <a class="auth-link" href="{{ route('register') }}">Sign Up</a></p>
</div>
<script>
    document.querySelectorAll('.auth-demo').forEach(button=>button.addEventListener('click',()=>{
        document.getElementById('username').value=button.dataset.username;
        document.getElementById('password').value=button.dataset.password;
        document.getElementById('username').focus();
    }));
    document.getElementById('togglePassword').addEventListener('click',()=>{const input=document.getElementById('password');input.type=input.type==='password'?'text':'password';});
</script>
</x-guest-layout>
