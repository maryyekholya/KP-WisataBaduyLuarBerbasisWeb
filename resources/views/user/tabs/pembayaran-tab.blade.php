{{-- resources/views/user/tabs/pembayaran-tab.blade.php --}}

{{-- ── MINI STATS ── --}}
@isset($myReservations)
    @php
        $unpaidCount = $myReservations->where('status', 'pending')->count();
        $paidCount   = $myReservations->whereIn('status', ['paid', 'confirmed'])->count();
        $totalPaid   = $myReservations->whereIn('status', ['paid', 'confirmed'])->sum('total_amount');
    @endphp
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem">
        <div class="card" style="padding:1rem 1.25rem;display:flex;align-items:center;gap:10px;margin-bottom:0">
            <div style="width:38px;height:38px;border-radius:10px;background:var(--r50);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-clock" style="color:var(--r600)"></i>
            </div>
            <div>
                <div style="font-family:var(--fd);font-size:1.6rem;font-weight:700;color:var(--r600);line-height:1">{{ $unpaidCount }}</div>
                <div style="font-size:11px;color:var(--n400);margin-top:2px">Menunggu Bayar</div>
            </div>
        </div>
        <div class="card" style="padding:1rem 1.25rem;display:flex;align-items:center;gap:10px;margin-bottom:0">
            <div style="width:38px;height:38px;border-radius:10px;background:var(--g50);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-check-circle" style="color:var(--g600)"></i>
            </div>
            <div>
                <div style="font-family:var(--fd);font-size:1.6rem;font-weight:700;color:var(--g600);line-height:1">{{ $paidCount }}</div>
                <div style="font-size:11px;color:var(--n400);margin-top:2px">Sudah Lunas</div>
            </div>
        </div>
        <div class="card" style="padding:1rem 1.25rem;display:flex;align-items:center;gap:10px;margin-bottom:0">
            <div style="width:38px;height:38px;border-radius:10px;background:#e8faf3;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas fa-coins" style="color:#059669"></i>
            </div>
            <div>
                <div style="font-family:var(--fd);font-size:1rem;font-weight:700;color:#059669;line-height:1.2">
                    Rp {{ number_format($totalPaid, 0, ',', '.') }}
                </div>
                <div style="font-size:11px;color:var(--n400);margin-top:2px">Total Dibayar</div>
            </div>
        </div>
    </div>
@endisset

{{-- ── TABEL PEMBAYARAN ── --}}
<div class="card">
    <div class="card-head">
        <div class="card-title">
            <span class="ct-dot ct-dot-amber"></span>
            Riwayat & Status Pembayaran
        </div>
        @isset($myReservations)
            @if ($unpaidCount > 0)
                <span class="chip chip-red">
                    <i class="fas fa-exclamation-circle" style="font-size:10px"></i>
                    {{ $unpaidCount }} Belum Lunas
                </span>
            @else
                <span class="chip chip-green">
                    <i class="fas fa-check" style="font-size:10px"></i> Semua Lunas
                </span>
            @endif
        @endisset
    </div>

    <div class="table-wrap">
        @isset($myReservations)
            @if ($myReservations->count())
                <table>
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Paket Wisata</th>
                            <th>Subtotal</th>
                            <th>PPN (11%)</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Upload Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($myReservations as $rsv)
                            @php
                                $pay = $rsv->latestPayment ?? null;

                                /**
                                 * Enum payments.status: pending, success, failed, cancelled, expired
                                 *
                                 * Logika tampilan:
                                 * - rsv cancelled                         → Dibatalkan
                                 * - rsv confirmed / pay success           → Lunas
                                 * - pay pending + proof_image terisi      → Menunggu Verifikasi Admin
                                 * - pay pending + proof_image kosong      → Belum Upload (tombol upload)
                                 * - pay failed/cancelled/expired          → Gagal / Kadaluarsa
                                 */
                                if ($rsv->status === 'cancelled' || ($pay && $pay->status === 'cancelled')) {
                                    $payStatus = 'cancelled';
                                    $payLabel  = 'Dibatalkan';
                                } elseif ($rsv->status === 'confirmed' || ($pay && $pay->status === 'success')) {
                                    $payStatus = 'success';
                                    $payLabel  = 'Lunas';
                                } elseif ($pay && $pay->status === 'pending' && $pay->proof_image) {
                                    $payStatus = 'waiting';
                                    $payLabel  = 'Menunggu Verifikasi';
                                } elseif ($pay && $pay->status === 'expired') {
                                    $payStatus = 'expired';
                                    $payLabel  = 'Kadaluarsa';
                                } elseif ($pay && $pay->status === 'failed') {
                                    $payStatus = 'failed';
                                    $payLabel  = 'Gagal';
                                } else {
                                    $payStatus = 'unpaid';
                                    $payLabel  = 'Belum Bayar';
                                }

                                $statusClass = match ($payStatus) {
                                    'success'   => 'sp-paid',
                                    'waiting'   => 'sp-pending',
                                    'cancelled',
                                    'failed',
                                    'expired'   => 'sp-cancelled',
                                    default     => 'sp-unpaid',
                                };
                            @endphp
                            <tr>
                                <td class="td-mono">{{ $rsv->booking_code }}</td>
                                <td>
                                    <div class="td-name">{{ $rsv->package->name ?? '-' }}</div>
                                    <div class="td-sub">
                                        {{ $rsv->num_persons }} orang ·
                                        @if ($rsv->schedule)
                                            {{ \Carbon\Carbon::parse($rsv->schedule->visit_date)->translatedFormat('d M Y') }}
                                        @endif
                                    </div>
                                </td>
                                <td style="font-size:13px;color:var(--n600)">
                                    Rp {{ number_format($rsv->subtotal ?? 0, 0, ',', '.') }}
                                </td>
                                <td style="font-size:13px;color:var(--n600)">
                                    Rp {{ number_format($rsv->tax_amount ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="price-tag">
                                        Rp {{ number_format($rsv->total_amount ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="sp {{ $statusClass }}">{{ $payLabel }}</span>
                                    @if ($payStatus === 'waiting')
                                        <div style="font-size:11px;color:var(--a600);margin-top:3px">
                                            <i class="fas fa-hourglass-half" style="font-size:10px"></i>
                                            Menunggu konfirmasi admin
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if ($payStatus === 'unpaid' && $pay)
                                        {{-- Belum upload bukti --}}
                                        <button class="btn btn-primary btn-sm"
                                            onclick="openPayModal({{ $pay->id }}, {{ $rsv->total_amount ?? 0 }}, '{{ $rsv->booking_code }}')">
                                            <i class="fas fa-upload"></i> Upload Bukti
                                        </button>
                                    @elseif ($payStatus === 'waiting')
                                        {{-- Sudah upload, menunggu admin verifikasi --}}
                                        <span style="font-size:12px;color:var(--a600)">
                                            <i class="fas fa-hourglass-half"></i>
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif ($payStatus === 'success')
                                        {{-- Admin sudah konfirmasi --}}
                                        <span style="font-size:12px;color:var(--g600)">
                                            <i class="fas fa-check-circle"></i>
                                            Sudah Diverifikasi
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-receipt"></i></div>
                    <div class="empty-title">Belum ada riwayat pembayaran</div>
                    <div class="empty-sub">Data pembayaran akan tampil setelah Anda membuat reservasi.</div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-receipt"></i></div>
                <div class="empty-title">Belum ada pembayaran</div>
                <div class="empty-sub">Buat reservasi terlebih dahulu, kemudian lakukan pembayaran di sini.</div>
            </div>
        @endisset
    </div>
</div>

{{-- ── INFO CARA BAYAR ── --}}
<div class="card" style="background:linear-gradient(135deg,var(--g50),#fff)">
    <div class="card-head">
        <div class="card-title"><span class="ct-dot ct-dot-teal"></span> Cara Pembayaran</div>
    </div>
    <div style="padding:1.5rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem">
        <div style="display:flex;gap:12px;align-items:flex-start">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g100);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:var(--fd);font-weight:700;color:var(--g700)">1</div>
            <div>
                <div style="font-weight:600;font-size:13.5px;margin-bottom:3px">Pilih Jadwal</div>
                <div style="font-size:12.5px;color:var(--n400)">Pilih paket & jadwal yang tersedia, klik Pesan Sekarang</div>
            </div>
        </div>
        <div style="display:flex;gap:12px;align-items:flex-start">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g100);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:var(--fd);font-weight:700;color:var(--g700)">2</div>
            <div>
                <div style="font-weight:600;font-size:13.5px;margin-bottom:3px">Transfer & Upload</div>
                <div style="font-size:12.5px;color:var(--n400)">Transfer ke BCA 1234567890, upload bukti di sini dalam 24 jam</div>
            </div>
        </div>
        <div style="display:flex;gap:12px;align-items:flex-start">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g100);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:var(--fd);font-weight:700;color:var(--g700)">3</div>
            <div>
                <div style="font-weight:600;font-size:13.5px;margin-bottom:3px">Tiket Aktif</div>
                <div style="font-size:12.5px;color:var(--n400)">Setelah admin konfirmasi, tiket digital langsung tersedia di tab Tiket</div>
            </div>
        </div>
    </div>
</div>