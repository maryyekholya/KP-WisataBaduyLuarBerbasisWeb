<x-guest-layout>

    <div style="text-align:center;margin-bottom:1.5rem">
        <div style="width:52px;height:52px;border-radius:50%;background:var(--green-50);border:2px solid var(--green-100);display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
            <i class="fas fa-shield-alt" style="font-size:20px;color:var(--green-500)"></i>
        </div>
        <div class="auth-title">Konfirmasi Password</div>
    </div>

    <div class="info-box">
        Ini adalah area yang dilindungi. Mohon masukkan password Anda terlebih dahulu sebelum melanjutkan.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-input" type="password" name="password"
                required autocomplete="current-password"
                placeholder="Masukkan password Anda">
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-action form-action-end">
            <button type="submit" class="btn-primary">
                <i class="fas fa-check-circle" style="font-size:13px"></i>
                Konfirmasi & Lanjutkan
            </button>
        </div>
    </form>

</x-guest-layout>