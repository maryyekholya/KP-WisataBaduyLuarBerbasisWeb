<div class="card" style="max-width:560px">
    <div class="card-head">
        <div class="card-title"><span class="ct-dot ct-dot-green"></span>Profil Saya</div>
    </div>
    <div style="padding:1.5rem">
        <form method="POST" action="{{ route('user.profile.update') }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Lengkap <span>*</span></label>
                <input type="text" name="name" class="form-input" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-input" value="{{ $user->email }}" disabled style="background:var(--n50);color:var(--n400)">
                <p class="form-hint">Email tidak dapat diubah</p>
            </div>
            <div class="form-group">
                <label class="form-label">No. WhatsApp</label>
                <input type="text" name="phone" class="form-input" value="{{ $user->phone ?? '' }}" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak diubah">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </form>
    </div>
</div>