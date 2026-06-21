@extends('layouts.admin')

@section('title', 'Jadwal Wisata')
@section('page-title', 'Manajemen Jadwal Wisata')

@section('content')

    {{-- FORM TAMBAH JADWAL --}}
    <div class="section-divider"><span>Tambah Jadwal Baru</span></div>
    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-teal"></span>
                Tambah Jadwal Wisata
            </div>
        </div>
        <form action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf
            <div class="form-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Paket Wisata</label>
                        <select name="package_id" class="form-select" required>
                            <option value="">— Pilih Paket —</option>
                            @foreach ($packages as $pkg)
                                <option value="{{ $pkg->id }}" {{ old('package_id') == $pkg->id ? 'selected' : '' }}>
                                    {{ $pkg->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Kunjungan</label>
                        <input type="date" name="visit_date" class="form-input" value="{{ old('visit_date') }}" required>
                    </div>
                </div>
                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="start_time" value="{{ old('start_time', '08:00') }}" class="form-input"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="end_time" value="{{ old('end_time', '16:00') }}" class="form-input"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota Slot</label>
                        <input type="number" name="available_slots" class="form-input" placeholder="20"
                            value="{{ old('available_slots') }}" min="1" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group form-full">
                        <label class="form-label">Catatan Jadwal</label>
                        <textarea name="notes" class="form-textarea" style="min-height:60px"
                            placeholder="Informasi tambahan untuk jadwal ini...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn-teal btn-submit">
                    <i class="fas fa-calendar-plus"></i> Tambah Jadwal
                </button>
                <button type="reset" class="btn btn-ghost">Reset</button>
            </div>
        </form>
    </div>

    {{-- TABEL JADWAL --}}
    <div class="section-divider"><span>Daftar Jadwal</span></div>
    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-teal"></span>
                Daftar Jadwal Wisata
            </div>
            <span style="font-size:12px;color:var(--n400)">{{ $schedules->count() }} jadwal</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Paket</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Kuota</th>
                        <th>Terisi</th>
                        <th>Slot Sisa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $schedules = $schedules->unique('id');
                    @endphp
                    @forelse($schedules as $sch)
                        @php
                            $total = $sch->available_slots;
                            $booked = $sch->booked_slots;
                            $sisa = $sch->getRemainingSlots();
                            $pct = $total > 0 ? round(($booked / $total) * 100) : 0;
                            $isDanger = $pct >= 90;
                        @endphp
                        <tr>
                            <td class="td-id">{{ $sch->id }}</td>
                            <td class="td-name">{{ $sch->package->name ?? '-' }}</td>
                            <td style="white-space:nowrap;font-weight:500">
                                {{ \Carbon\Carbon::parse($sch->visit_date)->translatedFormat('d M Y') }}
                            </td>
                            <td style="font-size:12px;color:var(--n400);white-space:nowrap">
                                {{ $sch->start_time }} – {{ $sch->end_time }}
                            </td>
                            <td>{{ $sch->available_slots }}</td>
                            <td>{{ $sch->booked_slots }}</td>
                            <td>
                                <div class="slot-wrap">
                                    <div class="slot-track">
                                        <div class="slot-fill {{ $isDanger ? 'danger' : '' }}"
                                            style="width:{{ $pct }}%"></div>
                                    </div>
                                    <span class="slot-text"
                                        style="{{ $isDanger ? 'color:var(--r600)' : '' }}">{{ $sisa }}</span>
                                </div>
                            </td>
                            <td>
                                <span
                                    class="badge {{ in_array($sch->status, ['available', 'open']) ? 'b-green' : 'b-slate' }}"
                                    style="text-transform:capitalize">
                                    {{ ucfirst($sch->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-row">
                                    <button class="btn btn-edit" onclick="openEditSchedule({{ $sch->id }})">
                                        <i class="fas fa-pen"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.schedules.destroy', $sch->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus jadwal ini? Pastikan tidak ada reservasi aktif.')">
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
                            <td colspan="9" style="text-align:center;color:var(--n400);padding:2rem">
                                <i class="fas fa-calendar-times"
                                    style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                                Belum ada jadwal wisata
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ═══ MODAL EDIT JADWAL (struktur asli) ═══ --}}
    <div class="modal-overlay" id="modalEditSchedule">
        <div class="modal">
            <div class="modal-head">
                <div class="modal-title"><i class="fas fa-calendar-edit"
                        style="color:var(--a400);font-size:14px;margin-right:6px"></i> Edit Jadwal Wisata</div>
                <button class="modal-close" onclick="closeModal('modalEditSchedule')"><i class="fas fa-times"></i></button>
            </div>
            <form id="formEditSchedule" method="POST">
                @csrf
                @method('PUT')
                <div class="form-body">
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Paket Wisata</label>
                            <select name="package_id" id="edit_sch_package" class="form-select" required>
                                <option value="">— Pilih Paket —</option>
                                @foreach ($packages as $pkg)
                                    <option value="{{ $pkg->id }}">{{ $pkg->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Kunjungan</label>
                            <input type="date" name="visit_date" id="edit_sch_date" class="form-input" required>
                        </div>
                    </div>
                    <div class="form-row form-row-3">
                        <div class="form-group">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="start_time" id="edit_sch_start" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="end_time" id="edit_sch_end" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kuota Slot</label>
                            <input type="number" name="available_slots" id="edit_sch_slots" class="form-input"
                                min="1" required>
                        </div>
                    </div>
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_sch_status" class="form-select">
                                <option value="open">Open</option>
                                <option value="full">Full</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slot Terisi</label>
                            <input type="number" name="booked_slots" id="edit_sch_booked" class="form-input"
                                min="0">
                            <span class="form-hint">Edit hanya jika diperlukan koreksi data</span>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group form-full">
                            <label class="form-label">Catatan Jadwal</label>
                            <textarea name="notes" id="edit_sch_notes" class="form-textarea" style="min-height:60px"></textarea>
                        </div>
                    </div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn btn-teal btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <button type="button" class="btn btn-ghost" onclick="closeModal('modalEditSchedule')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const schedulesData = {!! $schedules->keyBy('id')->map(
                fn($s) => [
                    'id' => $s->id,
                    'package_id' => $s->package_id,
                    'visit_date' => $s->visit_date,
                    'start_time' => $s->start_time,
                    'end_time' => $s->end_time,
                    'available_slots' => $s->available_slots,
                    'booked_slots' => $s->booked_slots,
                    'status' => $s->status,
                    'notes' => $s->notes,
                ],
            )->toJson() !!};

        function openEditSchedule(id) {
            const sch = schedulesData[id];
            if (!sch) return;

            document.getElementById('edit_sch_package').value = sch.package_id;
            document.getElementById('edit_sch_date').value = sch.visit_date;
            document.getElementById('edit_sch_start').value = sch.start_time;
            document.getElementById('edit_sch_end').value = sch.end_time;
            document.getElementById('edit_sch_slots').value = sch.available_slots;
            document.getElementById('edit_sch_status').value = sch.status;
            document.getElementById('edit_sch_booked').value = sch.booked_slots;
            document.getElementById('edit_sch_notes').value = sch.notes ?? '';

            document.getElementById('formEditSchedule').action = `/admin/schedules/${id}`;
            document.getElementById('modalEditSchedule').classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        document.getElementById('modalEditSchedule').addEventListener('click', function(e) {
            if (e.target === this) closeModal('modalEditSchedule');
        });
    </script>
@endsection
