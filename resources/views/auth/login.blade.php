<x-guest-layout>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="session-status">
            <i class="fas fa-check-circle" style="margin-right:6px"></i>
            {{ session('status') }}
        </div>
    @endif

    <div class="auth-title">Masuk ke Akun</div>
    <div class="auth-subtitle">Selamat datang kembali di Cheppy Farm</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input id="email" class="form-input" type="email" name="email"
                value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="contoh@email.com">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-input" type="password" name="password"
                required autocomplete="current-password"
                placeholder="Masukkan password Anda">
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="form-group">
            <div class="checkbox-wrap">
                <input id="remember_me" type="checkbox" name="remember">
                <label for="remember_me" class="checkbox-label">Ingat saya</label>
            </div>
        </div>

        <div class="form-action">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="link-muted">
                    Lupa password?
                </a>
            @endif
            <button type="submit" class="btn-primary">
                <i class="fas fa-sign-in-alt" style="font-size:13px"></i>
                Masuk
            </button>
        </div>

        <div class="divider"></div>

        <div style="text-align:center;font-size:13px;color:var(--slate-400)">
            Belum punya akun?
            <a href="{{ route('register') }}" class="link" style="margin-left:4px">Daftar di sini</a>
        </div>
    </form>

</x-guest-layout>