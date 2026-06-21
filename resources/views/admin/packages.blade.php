@extends('layouts.admin')

@section('title', 'Paket Wisata')
@section('page-title', 'Manajemen Paket Wisata')

@section('content')

    {{-- FORM TAMBAH PAKET --}}
    <div class="section-divider"><span>Tambah Paket Baru</span></div>
    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-green"></span>
                Tambah Paket Wisata
            </div>
        </div>
        <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-body">
                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Nama Paket</label>
                        <input type="text" name="name" class="form-input" placeholder="cth: Paket Edukasi Tenun"
                            value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-input" placeholder="cth: paket-edukasi-tenun"
                            value="{{ old('slug') }}" required>
                        <span class="form-hint">Diisi otomatis dari nama, huruf kecil tanpa spasi</span>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group form-full">
                        <label class="form-label">Deskripsi Paket</label>
                        <textarea name="description" class="form-textarea" placeholder="Deskripsikan isi dan keunggulan paket wisata ini...">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label class="form-label">Harga / Orang (Rp)</label>
                        <input type="number" name="price_per_person" class="form-input" placeholder="150000"
                            value="{{ old('price_per_person') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="edukasi" {{ old('category') == 'edukasi' ? 'selected' : '' }}>Edukasi</option>
                            <option value="petualangan" {{ old('category') == 'petualangan' ? 'selected' : '' }}>Petualangan
                            </option>
                            <option value="keluarga" {{ old('category') == 'keluarga' ? 'selected' : '' }}>Keluarga</option>
                            <option value="budaya" {{ old('category') == 'budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="premium" {{ old('category') == 'premium' ? 'selected' : '' }}>Premium</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durasi (jam)</label>
                        <input type="number" name="duration_hours" class="form-input" placeholder="4"
                            value="{{ old('duration_hours') }}">
                    </div>
                </div>
                <div class="form-row form-row-3">
                    <div class="form-group">
                        <label class="form-label">Kapasitas Maksimal (orang)</label>
                        <input type="number" name="max_persons" class="form-input" placeholder="20"
                            value="{{ old('max_persons') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Minimal Peserta</label>
                        <input type="number" name="min_persons" class="form-input" placeholder="1"
                            value="{{ old('min_persons') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gambar Paket</label>
                        <input type="file" name="image" class="form-input" accept="image/*">
                        <span class="form-hint">Format: JPG, PNG, maks 2MB</span>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group form-full">
                        <label class="form-label">Fasilitas</label>
                        <div id="facilities-container">
                            <div class="input-group" style="display:flex; gap:8px; margin-bottom:8px;">
                                <input type="text" name="facilities[]" class="form-input"
                                    placeholder="Masukkan fasilitas" style="flex:1">
                                <button type="button" class="btn btn-outline btn-add-facility"><i
                                        class="fas fa-plus"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group form-full">
                        <label class="form-label">Itinerary</label>
                        <div id="itinerary-container">
                            <div class="input-group" style="display:flex; gap:8px; margin-bottom:8px;">
                                <input type="text" name="itinerary[]" class="form-input" placeholder="Masukkan itinerary"
                                    style="flex:1">
                                <button type="button" class="btn btn-outline btn-add-itinerary"><i
                                        class="fas fa-plus"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn-primary btn-submit">
                    <i class="fas fa-plus"></i> Simpan Paket
                </button>
                <button type="reset" class="btn btn-ghost">Reset</button>
            </div>
        </form>
    </div>

    {{-- TABEL PAKET --}}
    <div class="section-divider"><span>Daftar Paket</span></div>
    <div class="card">
        <div class="card-head">
            <div class="card-title">
                <span class="ct-dot ct-dot-green"></span>
                Daftar Paket Wisata
            </div>
            <span style="font-size:12px;color:var(--n400)">{{ $packages->count() }} paket tersedia</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px">ID</th>
                        <th>Gambar</th>
                        <th>Nama Paket</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Kapasitas</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $pkg)
                        <tr>
                            <td class="td-id">{{ $pkg->id }}</td>
                            <td>
                                @if ($pkg->image)
                                    <img src="{{ asset('storage/' . $pkg->image) }}" width="40" height="40"
                                        style="object-fit:cover; border-radius:6px;">
                                @else
                                    <span style="color:var(--n400);">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="td-name">{{ $pkg->name }}</div>
                                <div class="td-sub">{{ Str::limit($pkg->description, 55) }}</div>
                            </td>
                            <td><span class="badge b-teal" style="text-transform:capitalize">{{ $pkg->category }}</span>
                            </td>
                            <td style="font-weight:600;color:var(--g600)">
                                {{ number_format($pkg->price_per_person, 0, ',', '.') }}</td>
                            <td style="font-size:12.5px;color:var(--n400)">
                                {{ $pkg->min_persons }}–{{ $pkg->max_persons }} orang</td>
                            <td>{{ $pkg->duration_hours }} jam</td>
                            <td>
                                <span class="badge {{ $pkg->is_active ? 'b-green' : 'b-slate' }}">
                                    <i class="fas fa-circle" style="font-size:6px"></i>
                                    {{ $pkg->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-row">
                                    <button type="button" class="btn btn-edit"
                                        onclick="openEditPackage({{ $pkg->id }})">
                                        <i class="fas fa-pen"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.packages.destroy', $pkg->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus paket {{ addslashes($pkg->name) }}? Tindakan ini tidak dapat dibatalkan.')">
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
                                <i class="fas fa-box-open"
                                    style="font-size:24px;margin-bottom:8px;display:block;opacity:.4"></i>
                                Belum ada paket wisata
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL EDIT PAKET --}}
    <div class="modal-overlay" id="modalEditPackage">
        <div class="modal" style="max-width: 800px;">
            <div class="modal-head">
                <div class="modal-title"><i class="fas fa-pen"
                        style="color:var(--a400);font-size:14px;margin-right:6px"></i> Edit Paket Wisata</div>
                <button class="modal-close" onclick="closeModal('modalEditPackage')"><i
                        class="fas fa-times"></i></button>
            </div>
            <form id="formEditPackage" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-body">
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Nama Paket</label>
                            <input type="text" name="name" id="edit_pkg_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" id="edit_pkg_slug" class="form-input" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group form-full">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" id="edit_pkg_description" class="form-textarea"></textarea>
                        </div>
                    </div>
                    <div class="form-row form-row-3">
                        <div class="form-group">
                            <label class="form-label">Harga / Orang (Rp)</label>
                            <input type="number" name="price_per_person" id="edit_pkg_price" class="form-input"
                                required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kategori</label>
                            <select name="category" id="edit_pkg_category" class="form-select">
                                <option value="edukasi">Edukasi</option>
                                <option value="petualangan">Petualangan</option>
                                <option value="keluarga">Keluarga</option>
                                <option value="budaya">Budaya</option>
                                <option value="premium">Premium</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Durasi (jam)</label>
                            <input type="number" name="duration_hours" id="edit_pkg_duration" class="form-input">
                        </div>
                    </div>
                    <div class="form-row form-row-3">
                        <div class="form-group">
                            <label class="form-label">Kapasitas Maksimal</label>
                            <input type="number" name="max_persons" id="edit_pkg_max" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Minimal Peserta</label>
                            <input type="number" name="min_persons" id="edit_pkg_min" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gambar Paket</label>
                            <input type="file" name="image" class="form-input" accept="image/*">
                            <span class="form-hint">Kosongkan jika tidak ingin mengubah gambar</span>
                            <div id="edit_pkg_image_preview" style="margin-top:8px;"></div>
                        </div>
                    </div>
                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="is_active" id="edit_pkg_status" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group form-full">
                            <label class="form-label">Fasilitas</label>
                            <div id="edit_facilities_container"></div>
                            <button type="button" class="btn btn-outline btn-add-facility-edit"
                                style="margin-top:8px;"><i class="fas fa-plus"></i> Tambah Fasilitas</button>
                        </div>
                        <div class="form-group form-full">
                            <label class="form-label">Itinerary</label>
                            <div id="edit_itinerary_container"></div>
                            <button type="button" class="btn btn-outline btn-add-itinerary-edit"
                                style="margin-top:8px;"><i class="fas fa-plus"></i> Tambah Itinerary</button>
                        </div>
                    </div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <button type="button" class="btn btn-ghost" onclick="closeModal('modalEditPackage')">Batal</button>
                </div>
            </form>
        </div>
    </div>

    @php
    $packagesData = $packages->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'description' => $p->description,
            'price_per_person' => $p->price_per_person,
            'category' => $p->category,
            'duration_hours' => $p->duration_hours,
            'min_persons' => $p->min_persons,
            'max_persons' => $p->max_persons,
            'facilities' => is_array($p->facilities)
                ? $p->facilities
                : (json_decode($p->facilities, true) ?? []),
            'itinerary' => is_array($p->itinerary)
                ? $p->itinerary
                : (json_decode($p->itinerary, true) ?? []),
            'is_active' => $p->is_active ? 1 : 0,
            'image' => $p->image,
        ];
    })->keyBy('id');
@endphp

<script>
    const packagesData = @json($packagesData);

    function addField(containerId, name, placeholder) {
        const container = document.getElementById(containerId);

        const div = document.createElement('div');
        div.className = 'input-group';
        div.style.display = 'flex';
        div.style.gap = '8px';
        div.style.marginBottom = '8px';

        div.innerHTML = `
            <input type="text" name="${name}[]" class="form-input"
                placeholder="${placeholder}" style="flex:1">
            <button type="button"
                class="btn btn-outline btn-remove-field">
                <i class="fas fa-times"></i>
            </button>
        `;

        container.appendChild(div);

        div.querySelector('.btn-remove-field')
            .addEventListener('click', () => div.remove());
    }

    document.querySelector('.btn-add-facility')
        ?.addEventListener('click', () =>
            addField(
                'facilities-container',
                'facilities',
                'Masukkan fasilitas'
            )
        );

    document.querySelector('.btn-add-itinerary')
        ?.addEventListener('click', () =>
            addField(
                'itinerary-container',
                'itinerary',
                'Masukkan itinerary'
            )
        );

    document.querySelector('.btn-add-facility-edit')
        ?.addEventListener('click', () =>
            addField(
                'edit_facilities_container',
                'facilities',
                'Masukkan fasilitas'
            )
        );

    document.querySelector('.btn-add-itinerary-edit')
        ?.addEventListener('click', () =>
            addField(
                'edit_itinerary_container',
                'itinerary',
                'Masukkan itinerary'
            )
        );

    window.openEditPackage = function(id) {
        const pkg = packagesData[id];

        if (!pkg) {
            alert('Data paket tidak ditemukan');
            return;
        }

        document.getElementById('edit_pkg_name').value = pkg.name ?? '';
        document.getElementById('edit_pkg_slug').value = pkg.slug ?? '';
        document.getElementById('edit_pkg_description').value = pkg.description ?? '';
        document.getElementById('edit_pkg_price').value = pkg.price_per_person ?? '';
        document.getElementById('edit_pkg_duration').value = pkg.duration_hours ?? '';
        document.getElementById('edit_pkg_min').value = pkg.min_persons ?? '';
        document.getElementById('edit_pkg_max').value = pkg.max_persons ?? '';
        document.getElementById('edit_pkg_status').value = pkg.is_active ?? 1;
        document.getElementById('edit_pkg_category').value = pkg.category ?? '';

        const previewDiv = document.getElementById('edit_pkg_image_preview');

        if (pkg.image) {
            previewDiv.innerHTML = `
                <img src="{{ asset('storage') }}/${pkg.image}"
                    width="80"
                    style="border-radius:6px;">
                <span style="font-size:12px">
                    Gambar saat ini
                </span>
            `;
        } else {
            previewDiv.innerHTML = '';
        }

        const fc = document.getElementById('edit_facilities_container');
        fc.innerHTML = '';

        if (pkg.facilities && pkg.facilities.length) {
            pkg.facilities.forEach(fac => {
                const div = document.createElement('div');

                div.className = 'input-group';
                div.style.display = 'flex';
                div.style.gap = '8px';
                div.style.marginBottom = '8px';

                div.innerHTML = `
                    <input type="text"
                        name="facilities[]"
                        class="form-input"
                        value="${fac ?? ''}"
                        style="flex:1">

                    <button type="button"
                        class="btn btn-outline btn-remove-field">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                fc.appendChild(div);

                div.querySelector('.btn-remove-field')
                    .addEventListener('click', () => div.remove());
            });
        }

        const ic = document.getElementById('edit_itinerary_container');
        ic.innerHTML = '';

        if (pkg.itinerary && pkg.itinerary.length) {
            pkg.itinerary.forEach(it => {
                const div = document.createElement('div');

                div.className = 'input-group';
                div.style.display = 'flex';
                div.style.gap = '8px';
                div.style.marginBottom = '8px';

                div.innerHTML = `
                    <input type="text"
                        name="itinerary[]"
                        class="form-input"
                        value="${it ?? ''}"
                        style="flex:1">

                    <button type="button"
                        class="btn btn-outline btn-remove-field">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                ic.appendChild(div);

                div.querySelector('.btn-remove-field')
                    .addEventListener('click', () => div.remove());
            });
        }

        document.getElementById('formEditPackage').action =
            `/admin/packages/${id}`;

        document
            .getElementById('modalEditPackage')
            .classList.add('open');
    };

    window.closeModal = function(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('open');
        }
    };
</script>
@endsection