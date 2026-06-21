{{-- HERO --}}
<div class="hero-banner">
    <div class="hero-inner">
        <div>
            <div class="hero-eyebrow">Selamat Datang Kembali</div>
            <div class="hero-heading">{{ $user->name }}</div>
            <div class="hero-sub">Kelola reservasi, tiket, dan jadwal wisata Baduy Luar Anda</div>
        </div>
        <div class="hero-badge"><i class="fas fa-leaf"></i> Member Aktif</div>
    </div>
</div>

{{-- STATS --}}
<div class="stats">
    <div class="stat-card">
        <div class="stat-icon-wrap si-green"><i class="fas fa-suitcase-rolling"></i></div>
        <div class="stat-value sv-green">
            {{ $myReservations->whereNotIn('status', ['cancelled'])->count() }}
        </div>
        <div class="stat-label">Reservasi Aktif</div>
        <div class="stat-accent sa-green"></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap si-indigo"><i class="fas fa-ticket-alt"></i></div>
        <div class="stat-value sv-indigo">
            {{ $myTickets->count() }}
        </div>
        <div class="stat-label">Tiket Digital</div>
        <div class="stat-accent sa-indigo"></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon-wrap si-red"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="stat-value sv-red">
            {{ $myPayments->where('status', 'pending')->count() }}
        </div>
        <div class="stat-label">Tagihan Belum Lunas</div>
        <div class="stat-accent sa-red"></div>
    </div>
</div>

{{-- Quick jadwal tersedia --}}
<div class="card">
    <div class="card-head">
        <div class="card-title"><span class="ct-dot ct-dot-teal"></span>Jadwal Mendatang</div>
        <button class="btn btn-outline" onclick="switchTab('jadwal',null)" style="font-size:12px;padding:5px 14px">
            <i class="fas fa-arrow-right"></i> Lihat Semua
        </button>
    </div>
    <div class="table-wrap">
        @php
            // Gunakan collection yang sudah ada, filter unik, dan batasi 4
            $quickSchedules = $schedules->unique('id')->take(4);
        @endphp

        @if($quickSchedules->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
            <div class="empty-title">Belum ada jadwal</div>
            <div class="empty-sub">Jadwal akan tampil di sini</div>
        </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>Paket</th><th>Tanggal</th><th>Waktu</th><th>Slot</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quickSchedules as $sched)
                @php
                    $package = $sched->package;
                    $pkgName = $package->name ?? 'Paket tidak tersedia';
                    $pkgPrice = $package->price_per_person ?? 0;
                    $pkgMin = $package->min_persons ?? 1;
                    $pkgMax = $package->max_persons ?? 20;
                    
                    $sisaSlot = $sched->getRemainingSlots();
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
                    <td style="font-size:12.5px;color:var(--n400)">
                        <i class="fas fa-clock" style="color:var(--t400);margin-right:4px;font-size:11px"></i>
                        {{ $timeRange }}
                    </td>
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
                                    {{ $pkgPrice }},
                                    {{ $pkgMin }},
                                    {{ $pkgMax }},
                                    {{ $sisaSlot }}
                                )">
                                <i class="fas fa-hand-pointer"></i> Pesan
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