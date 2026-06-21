<x-guest-layout>

    <div class="auth-title">Reset Password</div>
    <div class="auth-subtitle">Buat password baru untuk akun Anda</div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Email --}}
        <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input id="email" class="form-input" type="email" name="email"
                value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                placeholder="contoh@email.com">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label class="form-label" for="password">Password Baru</label>
            <input id="password" class="form-input" type="password" name="password"
                required autocomplete="new-password"
                placeholder="Minimal 8 karakter">
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="form-group">
            <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
            <input id="password_confirmation" class="form-input" type="password"
                name="password_confirmation" required autocomplete="new-password"
                placeholder="Ulangi password baru">
            @error('password_confirmation')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-action form-action-end">
            <button type="submit" class="btn-primary">
                <i class="fas fa-key" style="font-size:13px"></i>
                Reset Password
            </button>
        </div>
    </form>

</x-guest-layout>