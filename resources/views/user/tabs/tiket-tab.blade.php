@if(isset($myTickets) && $myTickets->count() > 0)
    @foreach($myTickets as $tkt)
        @continue(!($tkt instanceof \App\Models\Ticket))
        <div class="ticket-card">
            <div class="ticket-head">
                <div class="ticket-head-left">
                    <h3>{{ $tkt->reservation->package->name ?? 'Paket Wisata' }}</h3>
                    <p>Cheppy Farm – Edu Wisata Baduy Luar</p>
                </div>
                <div class="ticket-code">{{ $tkt->ticket_code }}</div>
            </div>
            <div class="ticket-body">
                <div class="ticket-detail">
                    <div class="ticket-detail-label">Tanggal Kunjungan</div>
                    <div class="ticket-detail-val">
                        {{ $tkt->reservation->schedule ? \Carbon\Carbon::parse($tkt->reservation->schedule->visit_date)->translatedFormat('d M Y') : '-' }}
                    </div>
                </div>
                <div class="ticket-detail">
                    <div class="ticket-detail-label">Waktu</div>
                    <div class="ticket-detail-val">
                        {{ $tkt->reservation->schedule->start_time ?? '-' }} – {{ $tkt->reservation->schedule->end_time ?? '-' }}
                    </div>
                </div>
                <div class="ticket-detail">
                    <div class="ticket-detail-label">Peserta</div>
                    <div class="ticket-detail-val">{{ $tkt->reservation->num_persons ?? '-' }} Orang</div>
                </div>
                <div class="ticket-detail">
                    <div class="ticket-detail-label">Nama Pemesan</div>
                    <div class="ticket-detail-val">{{ $user->name }}</div>
                </div>
            </div>
            <div class="ticket-footer">
                @php
                    $statusClass = match($tkt->status) {
                        'active'    => 'sp-confirmed',
                        'used'      => 'sp-used',
                        'cancelled' => 'sp-cancelled',
                        default     => 'sp-confirmed'
                    };
                    $statusText = match($tkt->status) {
                        'active'    => 'Tiket Valid',
                        'used'      => 'Sudah Digunakan',
                        'cancelled' => 'Dibatalkan',
                        default     => 'Tiket Valid'
                    };
                    $statusIcon = match($tkt->status) {
                        'active'    => 'fa-check-circle',
                        'used'      => 'fa-check',
                        'cancelled' => 'fa-times-circle',
                        default     => 'fa-check-circle'
                    };
                @endphp
                <span class="status-pill {{ $statusClass }}">
                    <i class="fas {{ $statusIcon }}"></i> {{ $statusText }}
                </span>
                <div style="display: flex; gap: 0.5rem; align-items: center;">
                    @if($tkt->status === 'active')
                        <a href="{{ route('user.tickets.print', $tkt->id) }}" target="_blank" class="btn-print" style="background: #4caf50; color: white; padding: 6px 12px; border-radius: 20px; text-decoration: none; font-size: 12px;">
                            <i class="fas fa-print"></i> Cetak
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
@else
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-ticket-alt"></i></div>
            <div class="empty-title">Belum ada tiket</div>
            <div class="empty-sub">Tiket digital akan diterbitkan setelah pembayaran lunas</div>
        </div>
    </div>
@endif