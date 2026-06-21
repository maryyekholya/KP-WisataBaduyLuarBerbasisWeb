@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('page-title', 'Manajemen Pembayaran')

@section('content')
    <div class="section-divider"><span>Transaksi Pembayaran</span></div>

    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-blue"></span>
                Transaksi Pembayaran
            </div>
            <span style="font-size:12px;color:var(--n400)">{{ $payments->count() }} transaksi</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reservasi</th>
                        <th>User</th>
                        <th>Jumlah</th>
                        <th>Tgl Bayar</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                    @php
                        $badgeClass = match($pay->status) {
                            'success'   => 'b-green',
                            'pending'   => 'b-amber',
                            'failed'    => 'b-red',
                            'cancelled' => 'b-red',
                            'expired'   => 'b-slate',
                            default     => 'b-slate'
                        };
                        $statusLabel = match($pay->status) {
                            'success'   => 'Paid',
                            'pending'   => 'Pending',
                            'failed'    => 'Failed',
                            'cancelled' => 'Cancelled',
                            'expired'   => 'Expired',
                            default     => ucfirst($pay->status)
                        };
                    @endphp
                    <tr>
                        <td class="td-id">{{ $pay->id }}</td>
                        <td class="td-id">#{{ $pay->reservation_id }}</td>
                        <td class="td-name">{{ $pay->reservation->user->name ?? '-' }}</td>
                        <td style="font-weight:600;color:var(--g600)">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                        <td style="font-size:12px;color:var(--n400)">
                            {{ $pay->payment_date ? \Carbon\Carbon::parse($pay->payment_date)->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td>
                            @if($pay->proof_image)
                                <button class="btn btn-sm btn-outline" onclick="showProof('{{ asset('storage/' . $pay->proof_image) }}')">
                                    <i class="fas fa-image"></i> Lihat
                                </button>
                            @else
                                <span style="color:var(--n400); font-size:12px;">Tidak ada</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                        <td>
                            <div class="btn-row">
                                <button class="btn btn-edit" onclick="openEditPayment({{ $pay->id }})">
                                    <i class="fas fa-edit"></i> Edit Status
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center;color:var(--n400);padding:2rem">
                            <i class="fas fa-credit-card" style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                            Belum ada transaksi pembayaran
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL EDIT STATUS PEMBAYARAN --}}
    <div class="modal-overlay" id="modalEditPayment">
        <div class="modal" style="max-width:400px">
            <div class="modal-head">
                <div class="modal-title"><i class="fas fa-credit-card" style="color:var(--a400);font-size:14px;margin-right:6px"></i> Edit Status Pembayaran</div>
                <button class="modal-close" onclick="closeModal('modalEditPayment')"><i class="fas fa-times"></i></button>
            </div>
            <form id="formEditPayment" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body">
                    <div class="form-group">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status" id="edit_pay_status" class="form-select" required>
                            <option value="pending">Pending</option>
                            <option value="success">Success (Paid)</option>
                            <option value="failed">Failed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-ghost" onclick="closeModal('modalEditPayment')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL PREVIEW BUKTI PEMBAYARAN --}}
    <div class="modal-overlay" id="modalProof">
        <div class="modal" style="max-width: 600px;">
            <div class="modal-head">
                <div class="modal-title">Bukti Pembayaran</div>
                <button class="modal-close" onclick="closeModal('modalProof')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body" style="text-align: center;">
                <img id="proofImage" src="" alt="Bukti Pembayaran" style="max-width: 100%; border-radius: 8px;">
            </div>
            <div class="modal-foot" style="padding: 1rem 1.5rem;">
            <button class="btn btn-secondary" onclick="closeModal('modalProof')" style="padding: 8px 20px;">
                <i class="fas fa-times"></i> Tutup
            </button>
        </div>
        </div>
    </div>

    <script>
        const paymentsData = {!! $payments->keyBy('id')->map(fn($p) => [
            'id'     => $p->id,
            'status' => $p->status,
        ])->toJson() !!};

        function openEditPayment(id) {
            const pay = paymentsData[id];
            if (!pay) return;
            document.getElementById('edit_pay_status').value = pay.status;
            document.getElementById('formEditPayment').action = `/admin/payments/${id}`;
            document.getElementById('modalEditPayment').classList.add('open');
        }

        function showProof(url) {
            document.getElementById('proofImage').src = url;
            document.getElementById('modalProof').classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        document.getElementById('modalEditPayment').addEventListener('click', function(e) {
            if (e.target === this) closeModal('modalEditPayment');
        });
        document.getElementById('modalProof').addEventListener('click', function(e) {
            if (e.target === this) closeModal('modalProof');
        });
    </script>
@endsection