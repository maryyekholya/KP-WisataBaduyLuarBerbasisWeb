<div class="card">
    <div class="card-head">
        <div class="card-title"><span class="ct-dot ct-dot-green"></span>Paket Wisata Tersedia</div>
        <span class="chip chip-green"><i class="fas fa-boxes"></i> {{ $packages->count() }} Paket</span>
    </div>
    <div class="table-wrap">
        @if ($packages->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                <div class="empty-title">Belum ada paket wisata</div>
                <div class="empty-sub">Paket wisata akan ditampilkan di sini</div>
            </div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Paket</th>
                        <th>Harga / Orang</th>
                        <th>Durasi</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($packages as $pkg)
                        <tr>
                            <td style="vertical-align:middle; width: 80px;">
                                @if ($pkg->image)
                                    <img src="{{ asset('storage/' . $pkg->image) }}" 
                                         alt="{{ $pkg->name }}"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <div style="width: 60px; height: 60px; background: var(--n200); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image" style="color: var(--n400);"></i>
                                    </div>
                                @endif
                            </td>
                            <td style="vertical-align:middle">
                                <div class="pkg-name">{{ $pkg->name }}</div>
                                <div class="pkg-desc">{{ Str::limit($pkg->description, 80) }}</div>
                            </td>
                            <td><span class="price-tag">Rp {{ number_format($pkg->price_per_person, 0, ',', '.') }}</span></td>
                            <td><span class="duration-pill"><i class="fas fa-clock"></i> {{ $pkg->duration_hours }} jam</span></td>
                            <td style="font-size:12.5px;color:var(--n400)">{{ $pkg->min_persons }}–{{ $pkg->max_persons }} orang</td>
                            <td>
                                @if ($pkg->is_active)
                                    <span class="badge b-green"><i class="fas fa-check-circle"></i> Open</span>
                                @else
                                    <span class="badge b-red"><i class="fas fa-ban"></i> Tutup</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline" onclick="showDetailPaket(this)"
                                    data-id="{{ $pkg->id }}"
                                    data-name="{{ addslashes($pkg->name) }}"
                                    data-desc="{{ addslashes($pkg->description) }}"
                                    data-facilities='{{ json_encode($pkg->facilities) }}'
                                    data-itinerary='{{ json_encode($pkg->itinerary) }}'
                                    data-price="{{ number_format($pkg->price_per_person, 0, ',', '.') }}"
                                    data-duration="{{ $pkg->duration_hours }}"
                                    data-min="{{ $pkg->min_persons }}"
                                    data-max="{{ $pkg->max_persons }}"
                                    data-category="{{ $pkg->category }}"
                                    data-active="{{ $pkg->is_active ? '1' : '0' }}"
                                    data-image="{{ $pkg->image ? asset('storage/' . $pkg->image) : '' }}">
                                    <i class="fas fa-info-circle"></i> Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
{{-- MODAL DETAIL PAKET UNTUK USER --}}
<div class="modal-overlay" id="modalDetailPackage">
    <div class="modal" style="max-width: 750px;">
        <div class="modal-head">
            <div class="modal-title"><i class="fas fa-info-circle" style="color: var(--a400);"></i> Detail Paket Wisata</div>
            <button class="modal-close" onclick="closeModal('modalDetailPackage')"><i class="fas fa-times"></i></button>
        </div>
        <div class="form-body" style="max-height: 70vh; overflow-y: auto;">
            <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
                <div style="flex: 1; min-width: 180px; text-align: center;">
                    <img id="detail_pkg_image" src="" alt="Gambar Paket" 
                         style="width: 100%; max-width: 280px; border-radius: 16px; object-fit: cover; border: 1px solid var(--n300);">
                </div>
                <div style="flex: 2;">
                    <h3 id="detail_pkg_name" style="margin: 0 0 8px 0; color: var(--n700);"></h3>
                    <p id="detail_pkg_desc" style="margin-bottom: 12px; color: var(--n600); line-height: 1.5;"></p>
                    <div><span class="badge b-teal" id="detail_pkg_category" style="text-transform: capitalize;"></span></div>
                </div>
            </div>
            <div class="detail-info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 20px; background: var(--n100); padding: 12px; border-radius: 12px;">
                <div><i class="fas fa-tag"></i> <strong>Harga/orang</strong><br><span id="detail_pkg_price" class="price-tag"></span></div>
                <div><i class="fas fa-clock"></i> <strong>Durasi</strong><br><span id="detail_pkg_duration"></span> jam</div>
                <div><i class="fas fa-users"></i> <strong>Kapasitas</strong><br><span id="detail_pkg_capacity"></span> orang</div>
                <div><i class="fas fa-toggle-on"></i> <strong>Status</strong><br><span id="detail_pkg_status"></span></div>
            </div>
            <div style="margin-bottom: 16px;">
                <div class="section-divider" style="margin: 12px 0;"><span>Fasilitas</span></div>
                <ul id="detail_pkg_facilities" style="margin: 0; padding-left: 20px;"></ul>
            </div>
            <div>
                <div class="section-divider" style="margin: 12px 0;"><span>Itinerary</span></div>
                <ul id="detail_pkg_itinerary" style="margin: 0; padding-left: 20px;"></ul>
            </div>
        </div>
        <div class="form-footer">
            <button type="button" class="btn btn-ghost" onclick="closeModal('modalDetailPackage')">Tutup</button>
        </div>
    </div>
</div>
