<x-guest-layout>

    <div style="text-align:center;margin-bottom:1.5rem">
        <div style="width:56px;height:56px;border-radius:50%;background:var(--green-50);border:2px solid var(--green-100);display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
            <i class="fas fa-envelope-open-text" style="font-size:22px;color:var(--green-500)"></i>
        </div>
        <div class="auth-title">Verifikasi Email Anda</div>
    </div>

    <div class="info-box">
        Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengklik tautan yang telah kami kirimkan. Jika Anda belum menerima email tersebut, kami akan dengan senang hati mengirimkannya kembali.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="success-box">
            <i class="fas fa-check-circle" style="margin-right:6px"></i>
            Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-primary" style="width:100%;justify-content:center">
            <i class="fas fa-paper-plane" style="font-size:13px"></i>
            Kirim Ulang Email Verifikasi
        </button>
    </form>

    <div class="divider"></div>

    <form method="POST" action="{{ route('logout') }}" style="text-align:center">
        @csrf
        <button type="submit" class="link-muted" style="background:none;border:none;cursor:pointer;font-family:var(--font-body)">
            <i class="fas fa-sign-out-alt" style="margin-right:5px;font-size:12px"></i>
            Keluar dari akun
        </button>
    </form>

</x-guest-layout>