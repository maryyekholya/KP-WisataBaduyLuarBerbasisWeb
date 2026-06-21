<div class="card">
    <div class="card-head">
        <div class="card-title"><span class="ct-dot ct-dot-teal"></span>Jadwal Kunjungan</div>
        <span class="chip chip-teal"><i class="fas fa-calendar-check"></i> Tersedia</span>
    </div>
    <div class="table-wrap">
        @php
            $schedules = $schedules ?? collect();
            $schedules = $schedules->unique('id'); // Hapus duplikasi jika ada
        @endphp

        @if($schedules->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
            <div class="empty-title">Belum ada jadwal tersedia</div>
            <div class="empty-sub">Jadwal baru akan segera ditambahkan</div>
        </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>Paket</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Harga/Orang</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schedules as $sched)
                @php
                    $package = $sched->package ?? null;
                    $pkgName = $package->name ?? 'Paket tidak tersedia';
                    $price   = $package->price_per_person ?? 0;
                    $min     = $package->min_persons ?? 1;
                    $max     = $package->max_persons ?? 20;
                    
                    $sisaSlot = $sched->getRemainingSlots(); // hitung sisa slot
                    $isFull = ($sisaSlot <= 0) || $sched->status === 'full';
                    $isClosed = $sched->status === 'closed';
                    $total = $sched->available_slots;
                    $booked = $sched->booked_slots;
                    $pct = $total > 0 ? round(($booked / $total) * 100) : 0;
                    $visitDate = \Carbon\Carbon::parse($sched->visit_date)->translatedFormat('d M Y');
                    $timeRange = $sched->start_time . ' – ' . $sched->end_time;
                @endphp
                <tr>
                    <td style="font-weight:600">{{ $pkgName }}</td>
                    <td>
                        <div class="date-cell">
                            <strong>{{ $visitDate }}</strong>
                            <span>{{ \Carbon\Carbon::parse($sched->visit_date)->translatedFormat('l') }}</span>
                        </div>
                    </td>
                    <td style="font-size:12.5px;color:var(--n400);white-space:nowrap">
                        <i class="fas fa-clock" style="color:var(--t400);margin-right:4px;"></i>
                        {{ $timeRange }}
                    </td>
                    <td><span class="price-tag">Rp {{ number_format($price, 0, ',', '.') }}</span></td>
                    <td>
                        <div class="slot-wrap">
                            <div class="slot-track"><div class="slot-fill {{ $isFull ? 'full' : '' }}" style="width:{{ $pct }}%"></div></div>
                            <span class="slot-text {{ $isFull ? 'full' : '' }}">
                                @if($isFull) Penuh @else {{ $sisaSlot }}/{{ $total }} @endif
                            </span>
                        </div>
                    </td>
                    <td>
                        @if($isClosed)
                            <button class="btn btn-disabled" disabled><i class="fas fa-ban"></i> Ditutup</button>
                        @elseif($isFull)
                            <button class="btn btn-disabled" disabled><i class="fas fa-ban"></i> Penuh</button>
                        @elseif(!$package || !$package->is_active)
                            <button class="btn btn-disabled" disabled><i class="fas fa-ban"></i> Paket tidak aktif</button>
                        @else
                            <button class="btn btn-primary"
                                onclick="openBookModal(
                                    {{ $sched->id }},
                                    '{{ addslashes($pkgName) }}',
                                    '{{ $visitDate }}',
                                    '{{ $timeRange }}',
                                    {{ $price }},
                                    {{ $min }},
                                    {{ $max }},
                                    {{ $sisaSlot }}
                                )">
                                <i class="fas fa-hand-pointer"></i> Pesan Sekarang
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>