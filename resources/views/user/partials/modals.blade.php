{{-- MODAL PESAN JADWAL --}}
<div class="modal-overlay" id="bookModal">
    <div class="modal">
        <div class="modal-head">
            <div>
                <div class="modal-title">Pesan Jadwal Wisata</div>
                <div class="modal-subtitle" id="bm-subtitle">Isi data pemesanan</div>
            </div>
            <button class="modal-close" onclick="closeBookModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="info-box"><i class="fas fa-info-circle"></i>
                <div><strong id="bm-pkg-name"></strong><br><span id="bm-detail"></span></div>
            </div>
            <form method="POST" action="{{ route('user.reservations.store') }}" id="bookForm">
                @csrf
                <input type="hidden" name="schedule_id" id="bm-schedule-id">
                <div class="form-group"><label class="form-label">Nama Lengkap <span>*</span></label><input
                        type="text" name="contact_name" class="form-input" required></div>
                <div class="form-group"><label class="form-label">WhatsApp <span>*</span></label><input type="text"
                        name="contact_phone" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Email <span>*</span></label><input type="email"
                        name="contact_email" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Instansi (opsional)</label><input type="text"
                        name="institution" class="form-input"></div>
                <div class="form-group"><label class="form-label">Jumlah Peserta <span>*</span></label><input
                        type="number" name="num_persons" id="bm-persons" class="form-input" min="1"
                        value="1" required oninput="calcTotal()">
                    <p class="form-hint" id="bm-persons-hint"></p>
                </div>
                <div class="form-group"><label class="form-label">Catatan Khusus</label>
                    <textarea name="special_request" class="form-textarea"></textarea>
                </div>
                <div class="form-group"><label class="form-label">Total Harga</label>
                    <div id="bm-total" style="padding:9px 13px;background:#f0faf4;border-radius:8px;font-weight:600;">
                        Rp 0</div>
                </div>
                <button type="submit" class="btn btn-primary">Konfirmasi Pemesanan</button>
            </form>
        </div>
    </div>
</div>

{{-- MODAL UPLOAD BUKTI PEMBAYARAN --}}
<div class="modal-overlay" id="payModal">
    <div class="modal">

        <div class="modal-head">
            <div>
                <div class="modal-title">
                    Upload Bukti Pembayaran
                </div>
                <div class="modal-subtitle" id="pm-subtitle">
                    Unggah bukti transfer untuk verifikasi admin
                </div>
            </div>
            <button class="modal-close" onclick="closePayModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body">

            {{-- Informasi Transfer --}}
            <div class="info-box amber">
                <i class="fas fa-university"></i>
                <div>
                    Transfer ke rekening berikut:
                    <br><br>
                    <strong>
                        BCA 1234567890
                        <br>
                        a/n Cheppy Farm
                    </strong>
                    <br><br>
                    Total Pembayaran:
                    <strong id="pm-amount"></strong>
                    <br>
                    Kode Booking:
                    <strong id="pm-code"></strong>
                </div>
            </div>

            {{-- Informasi Verifikasi --}}
            <div class="info-box" style="margin-top:12px">
                <i class="fas fa-info-circle"></i>
                <div>
                    Setelah bukti pembayaran diunggah,
                    status pembayaran akan berubah menjadi
                    <strong>Menunggu Verifikasi</strong>.
                    <br>
                    Admin akan melakukan verifikasi maksimal
                    <strong>1 × 24 jam</strong>.
                </div>
            </div>

            {{-- Error bag khusus upload --}}
            @if ($errors->has('proof_image'))
                <div style="margin-top:12px;padding:10px 14px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#dc2626;font-size:13px">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first('proof_image') }}
                </div>
            @endif

            {{-- Preview gambar yang dipilih --}}
            <div id="pm-preview-wrap" style="display:none;margin-top:12px;text-align:center">
                <img id="pm-preview-img"
                    src=""
                    alt="Preview"
                    style="max-width:100%;max-height:200px;border-radius:8px;border:1px solid #e5e7eb;object-fit:contain">
                <div id="pm-preview-name" style="font-size:12px;color:var(--n400);margin-top:4px"></div>
            </div>

            {{-- Form Upload --}}
            {{--
                PENTING: enctype="multipart/form-data" WAJIB ada agar file bisa dikirim.
                Tanpa enctype ini, file tidak akan terkirim ke server.
            --}}
            <form
                method="POST"
                action="{{ route('user.payments.confirm') }}"
                enctype="multipart/form-data"
                id="payForm">

                @csrf

                <input
                    type="hidden"
                    name="payment_id"
                    id="pm-id">

                <div class="form-group" style="margin-top:16px">
                    <label class="form-label">
                        Bukti Transfer <span>*</span>
                    </label>

                    <input
                        type="file"
                        name="proof_image"
                        id="pm-proof"
                        class="form-input"
                        accept=".jpg,.jpeg,.png"
                        required
                        onchange="previewProofImage(this)">

                    <small style="color:#6b7280;display:block;margin-top:4px">
                        Format yang didukung: JPG, JPEG, PNG (maksimal 2 MB)
                    </small>

                    {{-- Client-side error --}}
                    <div id="pm-file-error" style="display:none;color:#dc2626;font-size:12px;margin-top:4px">
                        <i class="fas fa-exclamation-circle"></i>
                        <span id="pm-file-error-msg"></span>
                    </div>
                </div>

            </form>

        </div>

        <div class="modal-foot">

            <button
                type="button"
                class="btn btn-outline"
                onclick="closePayModal()">
                Batal
            </button>

            <button
                type="button"
                class="btn btn-primary"
                id="pm-submit-btn"
                onclick="submitPayForm()">
                <i class="fas fa-upload"></i>
                Upload Bukti
            </button>

        </div>

    </div>
</div>

{{-- ── SCRIPT MODAL PEMBAYARAN ── --}}
<script>
    /* ── Open / Close ── */
    function openPayModal(paymentId, amount, bookingCode) {
        document.getElementById('pm-id').value    = paymentId;
        document.getElementById('pm-amount').textContent = 'Rp ' + Number(amount).toLocaleString('id-ID');
        document.getElementById('pm-code').textContent   = bookingCode;

        // Reset form & preview setiap kali modal dibuka
        document.getElementById('payForm').reset();
        resetPayPreview();
        hidePayFileError();

        document.getElementById('payModal').classList.add('active');
    }

    function closePayModal() {
        document.getElementById('payModal').classList.remove('active');
        document.getElementById('payForm').reset();
        resetPayPreview();
        hidePayFileError();
    }

    /* ── Preview Gambar ── */
    function previewProofImage(input) {
        hidePayFileError();

        if (!input.files || !input.files[0]) {
            resetPayPreview();
            return;
        }

        const file      = input.files[0];
        const maxSize   = 2 * 1024 * 1024; // 2 MB
        const allowed   = ['image/jpeg', 'image/jpg', 'image/png'];

        // Validasi tipe
        if (!allowed.includes(file.type)) {
            showPayFileError('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.');
            input.value = '';
            resetPayPreview();
            return;
        }

        // Validasi ukuran
        if (file.size > maxSize) {
            showPayFileError('Ukuran file melebihi batas maksimal 2 MB.');
            input.value = '';
            resetPayPreview();
            return;
        }

        // Tampilkan preview
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('pm-preview-img').src      = e.target.result;
            document.getElementById('pm-preview-name').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            document.getElementById('pm-preview-wrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    function resetPayPreview() {
        document.getElementById('pm-preview-wrap').style.display = 'none';
        document.getElementById('pm-preview-img').src             = '';
        document.getElementById('pm-preview-name').textContent    = '';
    }

    /* ── Error helper ── */
    function showPayFileError(msg) {
        document.getElementById('pm-file-error-msg').textContent = msg;
        document.getElementById('pm-file-error').style.display   = 'block';
    }

    function hidePayFileError() {
        document.getElementById('pm-file-error').style.display = 'none';
        document.getElementById('pm-file-error-msg').textContent = '';
    }

    /* ── Submit dengan validasi ── */
    function submitPayForm() {
        const fileInput = document.getElementById('pm-proof');
        const btn       = document.getElementById('pm-submit-btn');

        hidePayFileError();

        // Cek file dipilih
        if (!fileInput.files || fileInput.files.length === 0) {
            showPayFileError('Pilih file bukti pembayaran terlebih dahulu.');
            return;
        }

        const file    = fileInput.files[0];
        const maxSize = 2 * 1024 * 1024;
        const allowed = ['image/jpeg', 'image/jpg', 'image/png'];

        if (!allowed.includes(file.type)) {
            showPayFileError('Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.');
            return;
        }

        if (file.size > maxSize) {
            showPayFileError('Ukuran file melebihi batas maksimal 2 MB.');
            return;
        }

        // Loading state
        btn.disabled           = true;
        btn.innerHTML          = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';

        document.getElementById('payForm').submit();
    }
</script>

{{-- MODAL DETAIL PAKET --}}
<div id="modalPaketDetail" class="modal-overlay">
    <div class="modal">
        <div class="modal-head">
            <div class="modal-title" id="modalPaketTitle">Detail Paket</div>
            <button type="button" class="modal-close" onclick="closeModalPaket()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body" id="modalPaketBody">
            <!-- Konten dinamis akan diisi oleh JavaScript -->
        </div>
        <div class="modal-foot" id="modalPaketFooter">
            <button type="button" class="btn btn-secondary" onclick="closeModalPaket()">Tutup</button>
        </div>
    </div>
</div>