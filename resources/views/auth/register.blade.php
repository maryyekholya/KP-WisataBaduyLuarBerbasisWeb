<x-guest-layout>

    <div class="auth-title">Daftar Akun Baru</div>
    <div class="auth-subtitle">Bergabunglah dan nikmati wisata edukasi Baduy Luar</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name --}}
        <div class="form-group">
            <label class="form-label" for="name">Nama Lengkap</label>
            <input id="name" class="form-input" type="text" name="name"
                value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Masukkan nama lengkap Anda">
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input id="email" class="form-input" type="email" name="email"
                value="{{ old('email') }}" required autocomplete="username"
                placeholder="contoh@email.com">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="form-group">
            <label class="form-label" for="phone">Nomor Telepon</label>
            <input id="phone" class="form-input" type="text" name="phone"
                value="{{ old('phone') }}" required
                placeholder="08xxxxxxxxxx">
            @error('phone')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Address --}}
        <div class="form-group">
            <label class="form-label" for="address">Alamat <span style="color:var(--slate-300);font-weight:400">(opsional)</span></label>
            <input id="address" class="form-input" type="text" name="address"
                value="{{ old('address') }}"
                placeholder="Jl. ...">
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-input" type="password" name="password"
                required autocomplete="new-password"
                placeholder="Minimal 8 karakter">
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="form-group">
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" class="form-input" type="password"
                name="password_confirmation" required autocomplete="new-password"
                placeholder="Ulangi password">
            @error('password_confirmation')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-action">
            <a href="{{ route('login') }}" class="link-muted">
                Sudah punya akun?
            </a>
            <button type="submit" class="btn-primary">
                <i class="fas fa-user-plus" style="font-size:13px"></i>
                Daftar Sekarang
            </button>
        </div>
    </form>

</x-guest-layout>