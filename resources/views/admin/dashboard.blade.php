@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')

    {{-- HERO BANNER --}}
    <div class="hero-banner">
        <div class="hero-inner">
            <div>
                <div class="hero-eyebrow">Panel Pengelola</div>
                <div class="hero-heading">Selamat Datang, Admin</div>
                <div class="hero-sub">Kelola paket wisata, jadwal, reservasi, dan tiket digital Cheppy Farm</div>
            </div>
            <div class="hero-badge">
                <i class="fas fa-crown"></i> Akses Penuh
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon-wrap si-green"><i class="fas fa-boxes"></i></div>
            <div class="stat-value sv-green">{{ $totalPackages }}</div>
            <div class="stat-label">Paket Wisata</div>
            <div class="stat-accent sa-green"></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-teal"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-value sv-teal">{{ $totalSchedules }}</div>
            <div class="stat-label">Jadwal Aktif</div>
            <div class="stat-accent sa-teal"></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon-wrap si-amber"><i class="fas fa-bookmark"></i></div>
            {{-- <div class="stat-value sv-amber">{{ $totalReservations }}</div> --}}
            <div class="stat-label">Total Reservasi</div>
            <div class="stat-accent sa-amber"></div>
        </div>
    </div>

    {{-- JADWAL TERDEKAT --}}
    <div class="section-divider"><span>Jadwal Terdekat</span></div>
    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-teal"></span> Jadwal Kunjungan Mendatang
            </div>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-ghost" style="font-size:12px">
                <i class="fas fa-arrow-right"></i> Lihat Semua
            </a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Paket</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Slot Sisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($upcomingSchedules as $sch)
                    @php
                        $total  = $sch->available_slots;
                        $booked = $sch->booked_slots;
                        $sisa   = $sch->getRemainingSlots();
                        $pct    = $total > 0 ? round(($booked / $total) * 100) : 0;
                        $isDanger = $pct >= 90;
                    @endphp
                    <tr>
                        <td class="td-name">{{ $sch->package->name ?? '-' }}</td>
                        <td style="white-space:nowrap;font-weight:500">
                            {{ \Carbon\Carbon::parse($sch->visit_date)->translatedFormat('d M Y') }}
                        </td>
                        <td style="font-size:12px;color:var(--n400);white-space:nowrap">
                            {{ $sch->start_time }} - {{ $sch->end_time }}
                        </td>
                        <td>
                            <div class="slot-wrap">
                                <div class="slot-track">
                                    <div class="slot-fill {{ $isDanger ? 'danger' : '' }}" style="width:{{ $pct }}%"></div>
                                </div>
                                <span class="slot-text" style="{{ $isDanger ? 'color:var(--r600)' : '' }}">{{ $sisa }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $sch->status == 'available' || $sch->status == 'open' ? 'b-green' : 'b-slate' }}" style="text-transform:capitalize">
                                {{ ucfirst($sch->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--n400);padding:2rem">
                            <i class="fas fa-calendar-times" style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                            Belum ada jadwal mendatang
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection