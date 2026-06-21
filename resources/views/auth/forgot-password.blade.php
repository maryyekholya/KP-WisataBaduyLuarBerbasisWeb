<x-guest-layout>

    <div class="auth-title">Lupa Password?</div>
    <div class="auth-subtitle">Tenang, kami akan bantu reset password Anda</div>

    <div class="info-box" style="margin-top:.25rem">
        Masukkan alamat email yang terdaftar, dan kami akan mengirimkan tautan untuk membuat password baru.
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="success-box">
            <i class="fas fa-check-circle" style="margin-right:6px"></i>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input id="email" class="form-input" type="email" name="email"
                value="{{ old('email') }}" required autofocus
                placeholder="contoh@email.com">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-action">
            <a href="{{ route('login') }}" class="link-muted">
                <i class="fas fa-arrow-left" style="font-size:11px;margin-right:4px"></i>
                Kembali ke Login
            </a>
            <button type="submit" class="btn-primary">
                <i class="fas fa-link" style="font-size:13px"></i>
                Kirim Tautan Reset
            </button>
        </div>
    </form>

</x-guest-layout>