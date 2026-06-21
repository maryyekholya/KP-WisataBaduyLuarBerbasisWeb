@extends('layouts.admin')

@section('title', 'Reservasi')
@section('page-title', 'Manajemen Reservasi')

@section('content')

    <div class="section-divider"><span>Data Reservasi</span></div>

    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-amber"></span>
                Data Reservasi
            </div>
            <span style="font-size:12px;color:var(--n400)">{{ $reservations->count() }} total reservasi</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Paket</th>
                        <th>Tgl Kunjungan</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th>Tgl Booking</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $res)
                    @php
                        $bc = match($res->status) {
                            'confirmed' => 'b-green',
                            'pending'   => 'b-amber',
                            'cancelled' => 'b-red',
                            default     => 'b-slate'
                        };
                    @endphp
                    <tr>
                        <td class="td-id">{{ $res->id }}</td>
                        <td>
                            <div class="td-name">{{ $res->user->name ?? '-' }}</div>
                            <div class="td-sub">{{ $res->user->email ?? '' }}</div>
                        </td>
                        <td>{{ $res->package->name ?? '-' }}</td>
                        <td style="white-space:nowrap;font-weight:500">
                            {{ $res->schedule ? \Carbon\Carbon::parse($res->schedule->visit_date)->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td style="font-size:12.5px">{{ $res->num_persons ?? '-' }} orang</td>
                        <td>
                            <span class="badge {{ $bc }}">{{ ucfirst($res->status) }}</span>
                        </td>
                        <td style="font-size:12px;color:var(--n400)">
                            {{ \Carbon\Carbon::parse($res->reservation_date)->translatedFormat('d M Y') }}
                        </td>
                        <td>
                            <div class="btn-row">
                                <button class="btn btn-edit" onclick="openEditReservation({{ $res->id }})">
                                    <i class="fas fa-pen"></i> Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center;color:var(--n400);padding:2rem">
                            <i class="fas fa-bookmark" style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                            Belum ada data reservasi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ═══ MODAL EDIT RESERVASI ═══ --}}
    <div class="modal-overlay" id="modalEditReservation">
        <div class="modal">
            <div class="modal-head">
                <div class="modal-title"><i class="fas fa-bookmark" style="color:var(--a400);font-size:14px;margin-right:6px"></i> Edit Status Reservasi</div>
                <button class="modal-close" onclick="closeModal('modalEditReservation')"><i class="fas fa-times"></i></button>
            </div>
            <form id="formEditReservation" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body">
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Status Reservasi</label>
                            <select name="status" id="edit_res_status" class="form-select">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jumlah Peserta</label>
                            <input type="number" name="num_persons" id="edit_res_persons" class="form-input" min="1">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group form-full">
                            <label class="form-label">Catatan Admin</label>
                            <textarea name="admin_notes" id="edit_res_notes" class="form-textarea" style="min-height:60px" placeholder="Catatan khusus dari admin..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <button type="button" class="btn btn-ghost" onclick="closeModal('modalEditReservation')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const reservationsData = {!! $reservations->keyBy('id')->map(fn($r) => [
            'id'          => $r->id,
            'status'      => $r->status,
            'num_persons' => $r->num_persons,
            'admin_notes' => $r->admin_notes ?? '',
        ])->toJson() !!};

        function openEditReservation(id) {
            const res = reservationsData[id];
            if (!res) return;
            document.getElementById('edit_res_status').value  = res.status;
            document.getElementById('edit_res_persons').value = res.num_persons;
            document.getElementById('edit_res_notes').value   = res.admin_notes;
            document.getElementById('formEditReservation').action = `/admin/reservations/${id}`;
            document.getElementById('modalEditReservation').classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        document.getElementById('modalEditReservation').addEventListener('click', function(e) {
            if (e.target === this) closeModal('modalEditReservation');
        });
    </script>

@endsection