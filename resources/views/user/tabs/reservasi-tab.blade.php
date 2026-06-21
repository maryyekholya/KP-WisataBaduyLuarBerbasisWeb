{{-- resources/views/user/tabs/reservasi-tab.blade.php --}}

<div class="card">
    <div class="card-head">
        <div class="card-title">
            <span class="ct-dot ct-dot-indigo"></span>
            Reservasi Saya
        </div>
        <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap">
            @isset($myReservations)
                @php
                    $pending   = $myReservations->where('status','pending')->count();
                    $confirmed = $myReservations->where('status','confirmed')->count() + $myReservations->where('status','paid')->count();
                    $cancelled = $myReservations->where('status','cancelled')->count();
                @endphp
                @if($pending)
                    <span class="chip chip-amber"><i class="fas fa-clock" style="font-size:10px"></i> {{ $pending }} Menunggu</span>
                @endif
                @if($confirmed)
                    <span class="chip chip-green"><i class="fas fa-check" style="font-size:10px"></i> {{ $confirmed }} Aktif</span>
                @endif
                <span class="chip chip-indigo"><i class="fas fa-bookmark" style="font-size:10px"></i> {{ $myReservations->count() }} Total</span>
            @endisset
        </div>
    </div>

    <div class="table-wrap">
        @isset($myReservations)
        @if($myReservations->count())
        <table>
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Paket</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Peserta</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($myReservations as $rsv)
                @php
                    $statusClass = match($rsv->status) {
                        'pending'   => 'sp-pending',
                        'confirmed' => 'sp-confirmed',
                        'paid'      => 'sp-paid',
                        'cancelled' => 'sp-cancelled',
                        default     => 'sp-pending'
                    };
                    $statusLabel = match($rsv->status) {
                        'pending'   => 'Menunggu',
                        'confirmed' => 'Dikonfirmasi',
                        'paid'      => 'Lunas',
                        'cancelled' => 'Dibatalkan',
                        default     => ucfirst($rsv->status)
                    };
                    $canCancel = in_array($rsv->status, ['pending', 'paid']);
                @endphp
                <tr>
                    <td class="td-mono">{{ $rsv->booking_code }}</td>
                    <td>
                        <div class="td-name">{{ $rsv->package->name ?? '-' }}</div>
                        <div class="td-sub">Dibuat {{ $rsv->created_at->diffForHumans() }}</div>
                    </td>
                    <td>
                        @if($rsv->schedule)
                        <div class="date-cell">
                            <strong>{{ \Carbon\Carbon::parse($rsv->schedule->visit_date)->translatedFormat('d M Y') }}</strong>
                            <span>{{ $rsv->schedule->start_time }} – {{ $rsv->schedule->end_time }}</span>
                        </div>
                        @else
                            <span style="color:var(--n400)">—</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight:600">{{ $rsv->num_persons }}</span>
                        <span style="font-size:12px;color:var(--n400)"> orang</span>
                    </td>
                    <td>
                        <span class="price-tag">Rp {{ number_format($rsv->total_amount ?? 0, 0, ',', '.') }}</span>
                        @if($rsv->tax_amount)
                        <div style="font-size:11px;color:var(--n400)">termasuk PPN</div>
                        @endif
                    </td>
                    <td>
                        <span class="sp {{ $statusClass }}">{{ $statusLabel }}</span>
                        @if($rsv->expires_at && $rsv->status === 'pending' && $rsv->expires_at->isFuture())
                        <div style="font-size:11px;color:var(--r600);margin-top:3px">
                            <i class="fas fa-clock" style="font-size:10px"></i>
                            Berakhir {{ $rsv->expires_at->diffForHumans() }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <div class="btn-row" style="justify-content:flex-end">
                            {{-- Tombol bayar jika pending dan belum ada tiket --}}
                            @if($rsv->status === 'pending')
                                @php $latestPay = $rsv->latestPayment ?? null; @endphp
                                @if($latestPay && $latestPay->status === 'unpaid')
                                    <button class="btn btn-primary btn-sm"
                                        onclick="openPayModal(
                                            {{ $latestPay->id }},
                                            {{ $latestPay->amount }},
                                            '{{ $rsv->booking_code }}'
                                        )">
                                        <i class="fas fa-credit-card"></i> Bayar
                                    </button>
                                @endif
                            @endif

                            {{-- Tombol batal --}}
                            @if($canCancel)
                                <form method="POST"
                                    action="{{ route('user.reservations.cancel', $rsv->id) }}"
                                    onsubmit="return confirm('Yakin ingin membatalkan reservasi {{ $rsv->booking_code }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times"></i> Batal
                                    </button>
                                </form>
                            @endif

                            @if($rsv->status === 'cancelled')
                                <span style="font-size:12px;color:var(--n400)">Dibatalkan</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-bookmark"></i></div>
            <div class="empty-title">Belum ada reservasi</div>
            <div class="empty-sub">Klik <strong>Pesan Sekarang</strong> di tab Jadwal untuk membuat reservasi pertama Anda.</div>
        </div>
        @endif
        @else
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-bookmark"></i></div>
            <div class="empty-title">Belum ada reservasi</div>
            <div class="empty-sub">Pilih jadwal wisata dan pesan sekarang.</div>
        </div>
        @endisset
    </div>
</div>