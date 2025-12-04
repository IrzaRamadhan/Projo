@extends('partials.layouts.master')

@section('title', 'Edit Asset Barang | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Edit Asset Barang')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        .leaflet-container {
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        #map {
            height: 400px;
        }

        /* Choices.js custom styling */
        .choices {
            margin-bottom: 0;
        }

        .choices__inner {
            background-color: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            min-height: 38px;
            padding: 0.375rem 0.75rem;
        }

        .choices__inner:focus,
        .choices.is-focused .choices__inner {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .choices__list--dropdown {
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            margin-top: 2px;
        }

        .choices__list--dropdown .choices__item--selectable.is-highlighted {
            background-color: #0d6efd;
        }

        /* Ensure submit button is clickable */
        .btn[type="submit"] {
            pointer-events: auto !important;
            z-index: 1 !important;
            position: relative !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        @include('components.alert')

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Edit Asset Barang: {{ $assetBarang->nama_asset }}</h6>
                    <a href="{{ route('asset-barang.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form id="editAssetBarangForm" method="POST" action="{{ route('asset-barang.update', $assetBarang->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h6 class="mb-3 text-primary">Informasi Dasar Asset</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nama_asset" class="form-label">Nama Asset <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_asset') is-invalid @enderror"
                                    id="nama_asset" name="nama_asset"
                                    value="{{ old('nama_asset', $assetBarang->nama_asset) }}"
                                    placeholder="Masukkan nama asset" required>
                                @error('nama_asset')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kode_bmd" class="form-label">Kode BMD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_bmd') is-invalid @enderror"
                                    id="kode_bmd" name="kode_bmd" value="{{ old('kode_bmd', $assetBarang->kode_bmd) }}"
                                    placeholder="Masukkan kode BMD" required>
                                @error('kode_bmd')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nomor_seri" class="form-label">Nomor Seri <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_seri') is-invalid @enderror"
                                    id="nomor_seri" name="nomor_seri"
                                    value="{{ old('nomor_seri', $assetBarang->nomor_seri) }}"
                                    placeholder="Masukkan nomor seri" required>
                                @error('nomor_seri')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori"
                                    name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="ti"
                                        {{ old('kategori', $assetBarang->kategori) == 'ti' ? 'selected' : '' }}>TI</option>
                                    <option value="non-ti"
                                        {{ old('kategori', $assetBarang->kategori) == 'non-ti' ? 'selected' : '' }}>Non-TI
                                    </option>
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="sub_kategori_id" class="form-label">Sub Kategori</label>
                                <select class="form-select @error('sub_kategori_id') is-invalid @enderror"
                                    id="sub_kategori_id" name="sub_kategori_id">
                                    <option value="">Pilih Sub Kategori</option>
                                    @foreach ($subKategoris as $subKat)
                                        <option value="{{ $subKat->id }}"
                                            {{ old('sub_kategori_id', $assetBarang->assetBarang->sub_kategori_id ?? '') == $subKat->id ? 'selected' : '' }}>
                                            {{ $subKat->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <div class="form-control-plaintext">
                                    @php
                                        $statusBadge = match ($assetBarang->status) {
                                            'pending' => 'bg-warning',
                                            'ditolak' => 'bg-danger',
                                            'aktif' => 'bg-success',
                                            'pemeliharaan' => 'bg-info',
                                            'non_aktif' => 'bg-secondary',
                                            'dihapus' => 'bg-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusBadge }}">{{ strtoupper($assetBarang->status) }}</span>
                                    <small class="d-block text-muted mt-1">Status dikelola melalui tombol aksi</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="lokasi_id" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('lokasi_id') is-invalid @enderror" id="lokasi_id"
                                    name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach ($lokasi as $l)
                                        <option value="{{ $l->id }}" data-lat="{{ $l->latitude }}"
                                            data-lng="{{ $l->longitude }}"
                                            {{ old('lokasi_id', $assetBarang->assetBarang->lokasi_id ?? '') == $l->id ? 'selected' : '' }}>
                                            {{ $l->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Peta Lokasi</label>
                                <small class="text-muted d-block mb-2">Pilih lokasi dari dropdown di atas untuk melihat
                                    peta</small>
                                <div id="map" style="z-index: 0; height: 400px"></div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="mb-3 text-primary">Informasi Detail Barang</h6>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="penanggung_jawab" class="form-label">Penanggung Jawab</label>
                                <select class="form-select @error('penanggung_jawab') is-invalid @enderror"
                                    id="penanggung_jawab" name="penanggung_jawab">
                                    <option value="">Pilih atau ketik nama penanggung jawab</option>
                                    @foreach ($users as $user)
                                        @if (!in_array($user->role_id ?? null, [1, 4]))
                                            <option value="{{ $user->id }}"
                                                data-dinas-id="{{ $user->unitKerja->dinas_id ?? '' }}"
                                                data-unit-kerja-id="{{ $user->unit_kerja_id ?? '' }}" data-type="user"
                                                {{ old('penanggung_jawab', is_numeric($assetBarang->assetBarang->penanggung_jawab ?? '') ? $assetBarang->assetBarang->penanggung_jawab : '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                {{-- PENANGANAN NILAI MANUAL: Jika nilai PJ bukan numerik (bukan ID User), simpan di manual --}}
                                @php
                                    $pjValue = $assetBarang->assetBarang->penanggung_jawab ?? '';
                                    $pjManualValue = is_numeric($pjValue) ? '' : $pjValue;
                                @endphp
                                <input type="hidden" name="penanggung_jawab_manual" id="penanggung_jawab_manual"
                                    value="{{ old('penanggung_jawab_manual', $pjManualValue) }}">
                                <small class="text-muted">Opsional - Pilih dari daftar atau ketik nama baru</small>
                                @error('penanggung_jawab')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @error('penanggung_jawab_manual')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                                <select class="form-select @error('dinas_id') is-invalid @enderror" id="dinas_id"
                                    name="dinas_id"
                                    {{ in_array($userRole ?? '', ['admin dinas', 'opd']) ? 'disabled' : '' }} required>
                                    <option value="">Pilih Dinas</option>
                                    @foreach ($dinas as $d)
                                        @php
                                            $selectedDinas = old(
                                                'dinas_id',
                                                $assetBarang->unitKerja->dinas_id ??
                                                    (in_array($userRole ?? '', ['admin dinas', 'opd'])
                                                        ? auth()->user()->dinas_id
                                                        : ''),
                                            );
                                        @endphp
                                        <option value="{{ $d->id }}"
                                            {{ $selectedDinas == $d->id ? 'selected' : '' }}>
                                            {{ $d->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @if (in_array($userRole ?? '', ['admin dinas', 'opd']))
                                    <input type="hidden" name="dinas_id"
                                        value="{{ old('dinas_id', $assetBarang->unitKerja->dinas_id ?? auth()->user()->dinas_id) }}">
                                @endif
                                <small class="text-muted">
                                    @if (in_array($userRole ?? '', ['admin dinas', 'opd']))
                                        Dinas Anda (tidak dapat diubah)
                                    @else
                                        Pilih dinas terlebih dahulu
                                    @endif
                                </small>
                                @error('dinas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja
                                    {{ $assetBarang->unit_kerja_id }} <span class="text-danger">*</span></label>
                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror"
                                    id="unit_kerja_id" name="unit_kerja_id" required>
                                    <option value="">Pilih dinas terlebih dahulu
                                    </option>
                                    @php
                                        $currentUk = old('unit_kerja_id', $assetBarang->unit_kerja_id ?? '');
                                    @endphp
                                    @if ($currentUk)
                                        <option value="{{ $currentUk }}" selected hidden>
                                            {{ optional($assetBarang->unitKerja)->name ?? (optional($assetBarang->unitKerja)->nama ?? '') }}
                                        </option>
                                    @endif
                                </select>
                                <small class="text-muted">Unit kerja akan difilter berdasarkan dinas yang dipilih</small>
                                @error('unit_kerja_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>


                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="vendor_id" class="form-label">Vendor</label>
                                <select class="form-select @error('vendor_id') is-invalid @enderror" id="vendor_id"
                                    name="vendor_id">
                                    <option value="">Pilih Vendor</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}"
                                            {{ old('vendor_id', $assetBarang->assetBarang->vendor_id ?? '') == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan</label>
                                <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror"
                                    id="periode_pemeliharaan" name="periode_pemeliharaan">
                                    <option value="">Pilih Periode</option>
                                    <option value="3"
                                        {{ old('periode_pemeliharaan', $assetBarang->periode_pemeliharaan ?? '') == '3' ? 'selected' : '' }}>
                                        3 Bulan</option>
                                    <option value="6"
                                        {{ old('periode_pemeliharaan', $assetBarang->periode_pemeliharaan ?? '') == '6' ? 'selected' : '' }}>
                                        6 Bulan</option>
                                    <option value="12"
                                        {{ old('periode_pemeliharaan', $assetBarang->periode_pemeliharaan ?? '') == '12' ? 'selected' : '' }}>
                                        12 Bulan</option>
                                </select>
                                <small class="text-muted">Tanggal pemeliharaan otomatis dihitung dari tanggal terakhir +
                                    periode ini</small>
                                @error('periode_pemeliharaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nilai_perolehan" class="form-label">Nilai Perolehan (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text"
                                        class="form-control @error('nilai_perolehan') is-invalid @enderror"
                                        id="nilai_perolehan_display" placeholder="0" autocomplete="off">
                                    <input type="hidden" id="nilai_perolehan" name="nilai_perolehan"
                                        value="{{ old('nilai_perolehan') ? preg_replace('/\\D/', '', old('nilai_perolehan')) : (int) ($assetBarang->assetBarang->nilai_perolehan ?? 0) }}">
                                </div>
                                @error('nilai_perolehan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format otomatis dengan pemisah ribuan</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                                <input type="date"
                                    class="form-control @error('tanggal_perolehan') is-invalid @enderror"
                                    id="tanggal_perolehan" name="tanggal_perolehan"
                                    value="{{ old('tanggal_perolehan', \Carbon\Carbon::parse($assetBarang->assetBarang->tanggal_perolehan ?? null)->format('Y-m-d')) }}"
                                    max="{{ date('Y-m-d') }}">
                                @error('tanggal_perolehan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_file" class="form-label">Lampiran File</label>
                                @if ($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_file)
                                    <div class="mb-2">
                                        <small class="text-muted">File saat ini: </small>
                                        <a href="{{ Storage::url($assetBarang->assetBarang->lampiran_file) }}"
                                            target="_blank" class="badge bg-info">
                                            <i class="ri-file-line"></i> Lihat File
                                        </a>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('lampiran_file') is-invalid @enderror"
                                    id="lampiran_file" name="lampiran_file" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Format: PDF, JPG, PNG (Max: 5MB). Kosongkan jika tidak ingin
                                    mengubah.</small>
                                @error('lampiran_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_link" class="form-label">Lampiran Link</label>
                                <input type="url" class="form-control @error('lampiran_link') is-invalid @enderror"
                                    id="lampiran_link" name="lampiran_link"
                                    value="{{ old('lampiran_link', $assetBarang->assetBarang->lampiran_link ?? '') }}"
                                    placeholder="https://example.com">
                                @error('lampiran_link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                    rows="3" placeholder="Masukkan keterangan tambahan">{{ old('keterangan', $assetBarang->assetBarang->keterangan ?? '') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary" id="submitAssetBtn">
                            <i class="ri-save-line me-1"></i>Update Asset Barang
                        </button>
                        {{-- <button type="button" class="btn btn-success" onclick="manualSubmit()" style="display: none;"
                            id="manualSubmitBtn">
                            <i class="ri-send-plane-line me-1"></i>Manual Submit (Debug)
                        </button> --}}
                        <a href="{{ route('asset-barang.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-close-line me-1"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </main>
@endsection

@push('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let map;
            let marker;
            let lokasiChoiceInstance = null;
            const unitKerjaData = @json($unitKerjas);
            const userRole = '{{ $userRole ?? '' }}';
            // Preselected unit kerja id from server (used to restore selection after Choices setChoices)
            const preselectedUnitKerja = '{{ old('unit_kerja_id', $assetBarang->unit_kerja_id ?? '') }}';

            // Initialize Leaflet Map
            function initMap(lat = -7.316350, lng = 112.725322) {
                if (map) {
                    map.remove();
                }

                map = L.map('map').setView([lat, lng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                marker = L.marker([lat, lng], {
                    draggable: false
                }).addTo(map);

                marker.bindPopup('<b>Lokasi Asset</b>').openPopup();
            }

            // Get selected location on page load and initialize map
            const lokasiSelect = document.getElementById('lokasi_id');
            let initialLat = null;
            let initialLng = null;

            if (lokasiSelect && lokasiSelect.value) {
                const selectedOption = lokasiSelect.options[lokasiSelect.selectedIndex];
                initialLat = selectedOption.getAttribute('data-lat');
                initialLng = selectedOption.getAttribute('data-lng');

                if (initialLat && initialLng && initialLat !== 'null' && initialLng !== 'null') {
                    initMap(parseFloat(initialLat), parseFloat(initialLng));
                } else {
                    initMap();
                }
            } else {
                initMap();
            }

            // Initialize Choices.js for all select elements
            const selects = document.querySelectorAll('select:not([disabled])');
            const dinasSelectElement = document.getElementById('dinas_id');
            const unitKerjaSelectElement = document.getElementById('unit_kerja_id');
            const pjManualInput = document.getElementById('penanggung_jawab_manual');
            let penanggungjawabChoiceInstance = null;
            let dinasChoiceInstance = null;
            let unitKerjaChoiceInstance = null;
            let initialUserChoices = [];


            selects.forEach(select => {
                if (select.disabled) return;

                // --- LOGIKA CHOICES.JS PENANGGUNG JAWAB DENGAN PERBAIKAN CUSTOM ITEM ---
                if (select.id === 'penanggung_jawab') {

                    // 1. AMBIL DAN SIMPAN DATA ASLI DARI OPSI SELECT
                    select.querySelectorAll('option:not([value=""])').forEach(option => {
                        initialUserChoices.push({
                            value: option.value,
                            label: option.textContent.trim(),
                            selected: option.selected,
                            disabled: option.disabled,
                            customProperties: {
                                dinasId: option.getAttribute('data-dinas-id'),
                                unitKerjaId: option.getAttribute('data-unit-kerja-id'),
                                type: option.getAttribute('data-type')
                            }
                        });
                    });

                    console.log('Initial user choices with data:', initialUserChoices);

                    penanggungjawabChoiceInstance = new Choices(select, {
                        searchEnabled: true,
                        searchChoices: true,
                        removeItems: true,
                        removeItemButton: true,
                        placeholder: true,
                        placeholderValue: 'Pilih atau ketik nama penanggung jawab',
                        noResultsText: 'Tidak ditemukan',
                        noChoicesText: 'Tidak ada pilihan',
                        itemSelectText: '',
                        addItems: true,
                        duplicateItemsAllowed: false,
                        addItemFilter: (value) => {
                            if (!value || value.trim() === '') {
                                return false;
                            }
                            return true;
                        }
                    });

                    const searchInput = penanggungjawabChoiceInstance.input.element;
                    let searchTimeout = null;

                    // PERBAIKAN: Logika untuk menambahkan opsi kustom saat pencarian
                    select.addEventListener('search', function(event) {
                        const searchValue = event.detail.value.trim();

                        if (searchTimeout) {
                            clearTimeout(searchTimeout);
                        }

                        if (searchValue === '') {
                            return;
                        }

                        const finalSearchValue = searchInput.value.trim();

                        searchTimeout = setTimeout(() => {
                            const foundExisting = initialUserChoices.some(choice =>
                                choice.label.toLowerCase().includes(finalSearchValue
                                    .toLowerCase())
                            );

                            const customOptionValue = finalSearchValue;

                            // 1. Hapus semua item kustom yang sedang aktif/terdaftar
                            penanggungjawabChoiceInstance.config.choices =
                                penanggungjawabChoiceInstance.config.choices.filter(
                                    choice =>
                                    !choice.customProperties || !choice.customProperties
                                    .isCustom
                                );

                            if (!foundExisting) {
                                // Jika TIDAK ada yang cocok dari daftar awal

                                // Tambahkan item kustom
                                penanggungjawabChoiceInstance.setChoices([{
                                    value: customOptionValue,
                                    label: `Pilih: "${customOptionValue}"`,
                                    selected: false,
                                    disabled: false,
                                    customProperties: {
                                        isCustom: true
                                    }
                                }], 'value', 'label', true);

                            } else {
                                // Jika ADA hasil yang cocok, reset choices ke data awal
                                penanggungjawabChoiceInstance.setChoices(initialUserChoices,
                                    'value', 'label', false);
                            }
                        }, 100);
                    }, false);

                    // PERBAIKAN: Menangani input kosong untuk menampilkan semua pilihan (reset)
                    searchInput.addEventListener('input', function() {
                        const searchValue = this.value.trim();

                        if (searchValue === '') {
                            setTimeout(() => {
                                // Reset penuh
                                penanggungjawabChoiceInstance.clearChoices();
                                penanggungjawabChoiceInstance.setChoices(initialUserChoices,
                                    'value', 'label', false);
                                penanggungjawabChoiceInstance.showDropdown(true);

                                if (pjManualInput) {
                                    pjManualInput.value = '';
                                }
                            }, 0);
                        }
                    });

                    // Handle item selection
                    select.addEventListener('addItem', function(event) {
                        const value = event.detail.value;
                        const isNumeric = /^\d+$/.test(value);

                        // Always close dropdown first
                        setTimeout(() => {
                            if (penanggungjawabChoiceInstance) {
                                penanggungjawabChoiceInstance.hideDropdown();
                            }
                        }, 0);

                        if (!isNumeric) {
                            // Custom text entered (MANUAL INPUT)
                            if (pjManualInput) {
                                pjManualInput.value = value;
                            }
                            // Don't auto-populate dinas/unit for manual input
                            return;
                        }

                        // User selected from existing options (NUMERIC ID)
                        if (pjManualInput) {
                            pjManualInput.value = '';
                        }

                        // Find the selected user data
                        const selectedUser = initialUserChoices.find(choice => choice.value ==
                            value);

                        console.log('Selected PJ:', {
                            value: value,
                            selectedUser: selectedUser,
                            dinasId: selectedUser?.customProperties?.unitKerjaData?.dinasId,
                            unitKerjaId: selectedUser?.customProperties?.unitKerjaId
                        });

                        if (!selectedUser) return;

                        // Auto-populate Dinas and Unit Kerja from selected user
                        const userDinasId = selectedUser.customProperties?.dinasId;
                        const userUnitKerjaId = selectedUser.customProperties?.unitKerjaId;

                        console.log('Auto-populate values:', {
                            userDinasId,
                            userUnitKerjaId
                        });

                        // Set Dinas (trigger change to update Unit Kerja options)
                        if (userDinasId && dinasSelectElement) {
                            console.log('Setting dinas...');
                            // For OPD/Admin Dinas roles, dinas might be disabled - update hidden input
                            if (dinasSelectElement.disabled) {
                                console.log('Dinas is disabled - updating hidden input');
                                const hiddenDinasInput = document.querySelector(
                                    'input[type="hidden"][name="dinas_id"]');
                                if (hiddenDinasInput) {
                                    hiddenDinasInput.value = userDinasId;
                                }
                            } else {
                                // Use Choices.js API to set dinas value if instance exists
                                if (dinasChoiceInstance) {
                                    console.log('Using dinasChoiceInstance.setChoiceByValue:',
                                        userDinasId);
                                    dinasChoiceInstance.setChoiceByValue(String(userDinasId));
                                } else {
                                    console.log('Using dinasSelectElement.value:', userDinasId);
                                    dinasSelectElement.value = userDinasId;
                                }
                                // Trigger change event to update unit kerja options
                                dinasSelectElement.dispatchEvent(new Event('change', {
                                    bubbles: true
                                }));
                            }

                            // Set Unit Kerja after dinas options are updated
                            if (userUnitKerjaId && unitKerjaSelectElement) {
                                setTimeout(() => {
                                    // First, update unit kerja options for the selected dinas
                                    updateUnitKerjaOptions(userDinasId);

                                    // Then set the unit kerja value
                                    setTimeout(() => {
                                        if (unitKerjaChoiceInstance) {
                                            unitKerjaChoiceInstance
                                                .setChoiceByValue(String(
                                                    userUnitKerjaId));
                                        } else {
                                            unitKerjaSelectElement.value =
                                                userUnitKerjaId;
                                        }
                                    }, 100);
                                }, 50);
                            }
                        }
                    }, false);

                    // Handle item removal
                    select.addEventListener('removeItem', function(event) {
                        const removedValue = event.detail.value;
                        const isNumeric = /^\d+$/.test(removedValue);

                        if (!isNumeric) {
                            if (pjManualInput) {
                                pjManualInput.value = '';
                            }
                        }

                        // Reset Dinas and Unit Kerja when PJ is removed
                        // Only reset if not OPD/Admin Dinas role (they have fixed dinas)
                        if (dinasSelectElement && !dinasSelectElement.disabled) {
                            if (dinasChoiceInstance) {
                                dinasChoiceInstance.setChoiceByValue('');
                            } else {
                                dinasSelectElement.value = '';
                            }
                            dinasSelectElement.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                        }

                        setTimeout(() => {
                            // Reset Choices data
                            penanggungjawabChoiceInstance.clearChoices();
                            penanggungjawabChoiceInstance.setChoices(initialUserChoices,
                                'value', 'label', false);
                            penanggungjawabChoiceInstance.showDropdown(true);

                            const searchInput = penanggungjawabChoiceInstance.input.element;
                            searchInput.value = '';

                        }, 0);
                    }, false);

                    return;
                }
                // --- AKHIR LOGIKA CHOICES.JS PENANGGUNG JAWAB ---


                // Logika Choices.js Lokasi (dengan event change)
                if (select.id === 'lokasi_id') {
                    const choiceInstance = new Choices(select, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholder: true,
                        shouldSort: false,
                        placeholderValue: select.querySelector('option[value=""]')?.textContent ||
                            'Pilih...'
                    });

                    lokasiChoiceInstance = choiceInstance;

                    select.addEventListener('change', function() {
                        const selectedOption = this.options[this.selectedIndex];
                        const lat = selectedOption.getAttribute('data-lat');
                        const lng = selectedOption.getAttribute('data-lng');

                        if (lat && lng && lat !== 'null' && lng !== 'null') {
                            initMap(parseFloat(lat), parseFloat(lng));
                        }
                    });

                    return;
                }

                // Unit Kerja select
                if (select.id === 'unit_kerja_id') {
                    unitKerjaChoiceInstance = new Choices(select, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholder: true,
                        shouldSort: false,
                        placeholderValue: 'Pilih Unit Kerja'
                    });
                    return;
                }

                // Default Choices initialization for other selects (including dinas if not disabled)
                const choiceInstance = new Choices(select, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    shouldSort: false,
                    placeholderValue: select.querySelector('option[value=""]')?.textContent ||
                        'Pilih...'
                });

                // Store dinas choice instance for later use
                if (select.id === 'dinas_id') {
                    dinasChoiceInstance = choiceInstance;
                }
            });

            // Handle Dinas change to filter Unit Kerja
            if (dinasSelectElement && unitKerjaSelectElement && unitKerjaChoiceInstance) {
                // Disable dinas for OPD roles (already done in blade, but handle choice instance)
                if (['admin dinas', 'opd'].includes(userRole)) {
                    if (dinasChoiceInstance) {
                        dinasChoiceInstance.disable();
                    }
                }

                // Filter unit kerja when dinas changes
                dinasSelectElement.addEventListener('change', function() {
                    updateUnitKerjaOptions(this.value);
                });

                // Initial load - filter unit kerja if dinas is already selected
                // Use setTimeout to ensure Choices.js is fully initialized
                setTimeout(() => {
                    if (dinasSelectElement.value) {
                        updateUnitKerjaOptions(dinasSelectElement.value);
                    }
                }, 100);
            }

            function updateUnitKerjaOptions(dinasId, preserveValue = true) {
                if (!unitKerjaChoiceInstance || !dinasId) {
                    // Clear unit kerja if no dinas selected
                    if (unitKerjaChoiceInstance) {
                        unitKerjaChoiceInstance.clearStore();
                        unitKerjaChoiceInstance.setChoices([{
                            value: '',
                            label: 'Pilih Dinas terlebih dahulu',
                            selected: true,
                            disabled: true
                        }], 'value', 'label', true);
                    }
                    return;
                }

                // Filter unit kerja by dinas
                const filteredUnitKerja = unitKerjaData.filter(uk => uk.dinas_id == dinasId);

                // Get current value before clearing (from select element or preselected)
                const currentValue = unitKerjaSelectElement.value || (preserveValue ? preselectedUnitKerja : '');

                // Clear and rebuild choices
                unitKerjaChoiceInstance.clearStore();

                // Build choices array
                const choices = [{
                        value: '',
                        label: 'Pilih Unit Kerja',
                        selected: !currentValue, // Only select placeholder if no current value
                        disabled: false
                    },
                    ...filteredUnitKerja.map(uk => ({
                        value: uk.id,
                        label: uk.name || uk.nama,
                        selected: currentValue == uk.id // Select if matches current value
                    }))
                ];

                unitKerjaChoiceInstance.setChoices(choices, 'value', 'label', true);

                // Ensure the value is set in Choices.js after rebuilding
                if (currentValue && filteredUnitKerja.some(uk => uk.id == currentValue)) {
                    // Use setTimeout to ensure Choices.js has finished rendering
                    setTimeout(() => {
                        unitKerjaChoiceInstance.setChoiceByValue(String(currentValue));
                    }, 50);
                }
            }

            // Format number input for nilai_perolehan
            const nilaiInput = document.getElementById('nilai_perolehan');
            const nilaiInputDisplay = document.getElementById('nilai_perolehan_display');

            if (nilaiInputDisplay) {
                if (nilaiInput.value && nilaiInput.value != '0') {
                    nilaiInputDisplay.value = formatRupiah(nilaiInput.value);
                }

                nilaiInputDisplay.addEventListener('keyup', function() {
                    let value = this.value.replace(/[^0-9]/g, '');
                    this.value = formatRupiah(value);
                    nilaiInput.value = value;
                });

                nilaiInputDisplay.addEventListener('focus', function() {
                    if (this.value === '0') {
                        this.value = '';
                    }
                });

                nilaiInputDisplay.addEventListener('blur', function() {
                    if (this.value === '') {
                        this.value = '0';
                        nilaiInput.value = '0';
                    }
                });
            }

            function formatRupiah(angka) {
                if (!angka) return '0';
                let number_string = angka.toString().replace(/[^,\d]/g, '');
                let split = number_string.split(',');
                let sisa = split[0].length % 3;
                let rupiah = split[0].substr(0, sisa);
                let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            }

            // File size validation
            const fileInput = document.getElementById('lampiran_file');
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file && file.size > 5 * 1024 * 1024) { // 5MB
                        alert('File terlalu besar. Maksimal 5MB.');
                        e.target.value = '';
                    }
                });
            }

            // Form submission with loading state
            const form = document.getElementById('editAssetBarangForm');
            const submitBtn = form.querySelector('button[type="submit"]');

            if (form && submitBtn) {
                console.log('Form and submit button found:', {
                    form,
                    submitBtn
                });

                // Add click handler for debugging
                submitBtn.addEventListener('click', function(e) {
                    console.log('Submit button clicked');

                    // Check specific required fields
                    const requiredFields = [
                        'nama_asset', 'kode_bmd', 'nomor_seri', 'kategori', 'lokasi_id', 'dinas_id',
                        'unit_kerja_id'
                    ];

                    let missingFields = [];
                    requiredFields.forEach(fieldName => {
                        const field = form.querySelector(`[name="${fieldName}"]`);
                        if (field && !field.disabled && (!field.value || field.value === '')) {
                            missingFields.push(fieldName);
                            console.log(`Missing field: ${fieldName}`, field);
                        }
                    });

                    if (missingFields.length > 0) {
                        console.log('Missing required fields:', missingFields);
                        alert('Harap lengkapi semua field yang wajib diisi: ' + missingFields.join(', '));
                        e.preventDefault();
                        return false;
                    }

                    // Check if form is valid
                    if (!form.checkValidity()) {
                        console.log('Form validation failed');
                        form.reportValidity();
                        e.preventDefault();
                        return false;
                    }

                    console.log('Form is valid, submitting...');
                });

                form.addEventListener('submit', function(e) {
                    console.log('Form submit event triggered');

                    // Only disable after successful validation
                    setTimeout(() => {
                        if (!submitBtn.disabled) {
                            submitBtn.disabled = true;
                            submitBtn.innerHTML =
                                '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Updating...';
                        }
                    }, 100);
                });

                // Alternative: Add manual form submission if automatic doesn't work
                window.manualSubmit = function() {
                    console.log('Manual submit triggered');
                    const formData = new FormData(form);

                    // Log form data for debugging
                    for (let [key, value] of formData.entries()) {
                        console.log(`${key}: ${value}`);
                    }

                    // Submit form normally
                    form.submit();
                };
            } else {
                console.error('Form or submit button not found:', {
                    form,
                    submitBtn
                });
            }

            // Show manual submit button after 3 seconds if user hasn't clicked submit yet
            setTimeout(() => {
                const manualBtn = document.getElementById('manualSubmitBtn');
                if (manualBtn) {
                    manualBtn.style.display = 'inline-block';
                    console.log('Manual submit button is now visible for debugging');
                }
            }, 3000);
        });
    </script>
@endpush
