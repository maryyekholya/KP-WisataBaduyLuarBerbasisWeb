@extends('layouts.admin')

@section('title', 'Tiket Digital')
@section('page-title', 'Manajemen Tiket Digital')

@section('content')

{{-- Notifikasi --}}
@if(session('success'))
<div class="alert alert-success" style="margin-bottom: 1.5rem">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger" style="margin-bottom: 1.5rem">
    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
</div>
@endif

{{-- FORM VALIDASI TIKET --}}
<div class="card" style="margin-bottom: 1.5rem">
    <div class="card-head">
        <div class="card-title">
            <span class="ct-dot ct-dot-green"></span>
            Validasi Tiket
        </div>
    </div>
    <div class="card-body" style="padding: 1.5rem 1.5rem;"> 
        <form action="{{ route('admin.tickets.validate') }}" method="POST">
            @csrf
            <div style="display: flex; gap: 1rem; align-items: flex-end;">
                <div style="flex: 1;">
                    <label class="form-label" style="margin-bottom: 0.25rem;">Masukan Kode Tiket</label>
                    <input type="text" name="ticket_code" class="form-input" 
                           placeholder="Contoh: TKT-ABCD1234" required autofocus>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Validasi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="section-divider"><span>Daftar Tiket Digital</span></div>

<div class="card">
    <div class="card-head">
        <div class="card-title">
            <span class="ct-dot ct-dot-indigo"></span>
            Daftar Tiket Digital
        </div>
        <span style="font-size:12px;color:var(--n400)">{{ $tickets->count() }} tiket diterbitkan</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reservasi</th>
                    <th>User</th>
                    <th>Paket</th>
                    <th>Kode Tiket</th>
                    <th>Tgl Terbit</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $tkt)
                @php
                    $badgeClass = match($tkt->status) {
                        'active'    => 'b-green',
                        'used'      => 'b-slate',
                        'cancelled' => 'b-red',
                        default     => 'b-slate'
                    };
                    $statusText = match($tkt->status) {
                        'active'    => 'Valid',
                        'used'      => 'Sudah Dipakai',
                        'cancelled' => 'Dibatalkan',
                        default     => ucfirst($tkt->status)
                    };
                @endphp
                <tr>
                    <td class="td-id">{{ $tkt->id }}</td>
                    <td class="td-id">#{{ $tkt->reservation_id }}</td>
                    <td class="td-name">{{ $tkt->reservation->user->name ?? '-' }}</td>
                    <td style="font-size:12.5px">{{ $tkt->reservation->package->name ?? '-' }}</td>
                    <td><span class="ticket-code">{{ $tkt->ticket_code }}</span></td>
                    <td style="font-size:12px;color:var(--n400)">
                        {{ $tkt->created_at ? \Carbon\Carbon::parse($tkt->created_at)->translatedFormat('d M Y') : '-' }}
                    </td>
                    <td>
                        <span class="badge {{ $badgeClass }}">
                            <i class="fas fa-circle" style="font-size:6px"></i>
                            {{ $statusText }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-row">
                            <form action="{{ route('admin.tickets.destroy', $tkt->id) }}" method="POST"
                                onsubmit="return confirm('Hapus tiket {{ $tkt->ticket_code }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;color:var(--n400);padding:2rem">
                        <i class="fas fa-ticket-alt" style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                        Belum ada tiket diterbitkan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection