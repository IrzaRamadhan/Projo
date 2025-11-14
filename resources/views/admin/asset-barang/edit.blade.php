@extends('partials.layouts.master')

@section('title', 'Edit Asset Barang | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Edit Asset Barang')

@push('css')
<link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .leaflet-container {
        border: 1px solid #ddd;
        border-radius: 8px;
    }
    #map {
        height: 400px;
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
            <form id="editAssetBarangForm" method="POST" action="{{ route('asset-barang.update', $assetBarang->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <h6 class="mb-3 text-primary">Informasi Dasar Asset</h6>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="nama_asset" class="form-label">Nama Asset <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_asset') is-invalid @enderror" 
                                   id="nama_asset" 
                                   name="nama_asset" 
                                   value="{{ old('nama_asset', $assetBarang->nama_asset) }}" 
                                   placeholder="Masukkan nama asset"
                                   required>
                            @error('nama_asset')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="kode_bmd" class="form-label">Kode BMD <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('kode_bmd') is-invalid @enderror" 
                                   id="kode_bmd" 
                                   name="kode_bmd" 
                                   value="{{ old('kode_bmd', $assetBarang->kode_bmd) }}" 
                                   placeholder="Masukkan kode BMD"
                                   required>
                            @error('kode_bmd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="nomor_seri" class="form-label">Nomor Seri <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nomor_seri') is-invalid @enderror" 
                                   id="nomor_seri" 
                                   name="nomor_seri" 
                                   value="{{ old('nomor_seri', $assetBarang->nomor_seri) }}" 
                                   placeholder="Masukkan nomor seri"
                                   required>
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
                            <select class="form-select @error('kategori') is-invalid @enderror" 
                                    id="kategori" 
                                    name="kategori"
                                    required>
                                <option value="">Pilih Kategori</option>
                                <option value="ti" {{ old('kategori', $assetBarang->kategori) == 'ti' ? 'selected' : '' }}>TI</option>
                                <option value="non-ti" {{ old('kategori', $assetBarang->kategori) == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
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
                                    id="sub_kategori_id" 
                                    name="sub_kategori_id">
                                <option value="">Pilih Sub Kategori</option>
                                @foreach($subKategoris as $subKat)
                                    <option value="{{ $subKat->id }}" {{ old('sub_kategori_id', $assetBarang->assetBarang->sub_kategori_id ?? '') == $subKat->id ? 'selected' : '' }}>
                                        {{ $subKat->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sub_kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div!
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <div class="form-control-plaintext">
                                @php
                                    $statusBadge = match($assetBarang->status) {
                                        'pending' => 'bg-warning',
                                        'ditolak' => 'bg-danger',
                                        'aktif' => 'bg-success',
                                        'pemeliharaan' => 'bg-info',
                                        'non_aktif' => 'bg-secondary',
                                        'dihapus' => 'bg-dark',
                                        default => 'bg-secondary'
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
                            <select class="form-select @error('lokasi_id') is-invalid @enderror" 
                                    id="lokasi_id" 
                                    name="lokasi_id" 
                                    required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($lokasi as $l)
                                    <option value="{{ $l->id }}" 
                                        data-lat="{{ $l->latitude }}" 
                                        data-lng="{{ $l->longitude }}"
                                        {{ old('lokasi_id', $assetBarang->lokasi_id) == $l->id ? 'selected' : '' }}>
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
                            <small class="text-muted d-block mb-2">Pilih lokasi dari dropdown di atas untuk melihat peta</small>
                            <div id="map" style="z-index: 0;"></div>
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
                                    id="penanggung_jawab" 
                                    name="penanggung_jawab">
                                <option value="">Pilih atau ketik nama penanggung jawab</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            data-dinas-id="{{ $user->dinas_id ?? '' }}"
                                            data-type="user"
                                            {{ old('penanggung_jawab', $assetBarang->assetBarang->penanggung_jawab ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="penanggung_jawab_manual" id="penanggung_jawab_manual" value="{{ old('penanggung_jawab_manual', is_numeric($assetBarang->assetBarang->penanggung_jawab ?? '') ? '' : ($assetBarang->assetBarang->penanggung_jawab ?? '')) }}">
                            <small class="text-muted">Pilih dari daftar atau ketik nama baru</small>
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
                            <label for="dinas_id" class="form-label">Dinas</label>
                            <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                    id="dinas_id" 
                                    name="dinas_id" 
                                    disabled>
                                <option value="">Pilih Dinas</option>
                                @foreach($dinas as $d)
                                    <option value="{{ $d->id }}" 
                                        {{ old('dinas_id', $assetBarang->dinas_id) == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="dinas_id" id="dinas_id_hidden" value="{{ old('dinas_id', $assetBarang->dinas_id) }}">
                            <small class="text-muted" id="dinas_helper_text">Otomatis terisi dari penanggung jawab</small>
                            @error('dinas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="vendor_id" class="form-label">Vendor</label>
                            <select class="form-select @error('vendor_id') is-invalid @enderror" 
                                    id="vendor_id" 
                                    name="vendor_id">
                                <option value="">Pilih Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $assetBarang->assetBarang->vendor_id ?? '') == $vendor->id ? 'selected' : '' }}>
                                        {{ $vendor->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vendor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="asset_parent_id" class="form-label">Asset Parent</label>
                            <select class="form-select @error('asset_parent_id') is-invalid @enderror" 
                                    id="asset_parent_id" 
                                    name="asset_parent_id">
                                <option value="">Tidak ada parent</option>
                                @foreach($assetBarangs as $parent)
                                    <option value="{{ $parent->id }}" {{ old('asset_parent_id', $assetBarang->assetBarang->asset_parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->nama_asset }}
                                    </option>
                                @endforeach
                            </select>
                            @error('asset_parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pilih jika barang ini bagian dari asset lain</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_pemeliharaan" class="form-label">Tanggal Pemeliharaan</label>
                            <input type="date" 
                                   class="form-control @error('tanggal_pemeliharaan') is-invalid @enderror" 
                                   id="tanggal_pemeliharaan" 
                                   name="tanggal_pemeliharaan" 
                                   value="{{ old('tanggal_pemeliharaan', $assetBarang->tanggal_pemeliharaan ?? '') }}">
                            @error('tanggal_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan</label>
                            <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror" 
                                    id="periode_pemeliharaan" 
                                    name="periode_pemeliharaan">
                                <option value="">Pilih Periode</option>
                                <option value="3" {{ old('periode_pemeliharaan', $assetBarang->periode_pemeliharaan ?? '') == '3' ? 'selected' : '' }}>3 Bulan</option>
                                <option value="6" {{ old('periode_pemeliharaan', $assetBarang->periode_pemeliharaan ?? '') == '6' ? 'selected' : '' }}>6 Bulan</option>
                                <option value="12" {{ old('periode_pemeliharaan', $assetBarang->periode_pemeliharaan ?? '') == '12' ? 'selected' : '' }}>12 Bulan</option>
                            </select>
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
                                       id="nilai_perolehan_display" 
                                       placeholder="0" 
                                       autocomplete="off">
                                <input type="hidden" id="nilai_perolehan" name="nilai_perolehan" value="{{ old('nilai_perolehan', $assetBarang->assetBarang->nilai_perolehan ?? 0) }}">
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
                                   id="tanggal_perolehan" 
                                   name="tanggal_perolehan" 
                                   value="{{ old('tanggal_perolehan', $assetBarang->assetBarang->tanggal_perolehan ?? '') }}" 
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
                            @if($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_file)
                            <div class="mb-2">
                                <small class="text-muted">File saat ini: </small>
                                <a href="{{ Storage::url($assetBarang->assetBarang->lampiran_file) }}" target="_blank" class="badge bg-info">
                                    <i class="ri-file-line"></i> Lihat File
                                </a>
                            </div>
                            @endif
                            <input type="file" 
                                   class="form-control @error('lampiran_file') is-invalid @enderror" 
                                   id="lampiran_file" 
                                   name="lampiran_file" 
                                   accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Format: PDF, JPG, PNG (Max: 5MB). Kosongkan jika tidak ingin mengubah.</small>
                            @error('lampiran_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lampiran_link" class="form-label">Lampiran Link</label>
                            <input type="url" 
                                   class="form-control @error('lampiran_link') is-invalid @enderror" 
                                   id="lampiran_link" 
                                   name="lampiran_link" 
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
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      id="keterangan" 
                                      name="keterangan" 
                                      rows="3" 
                                      placeholder="Masukkan keterangan tambahan">{{ old('keterangan', $assetBarang->assetBarang->keterangan ?? '') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>Update Asset Barang
                    </button>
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let map;
    let marker;
    let lokasiChoiceInstance = null;
    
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
    const dinasHiddenInput = document.getElementById('dinas_id_hidden');
    const dinasHelperText = document.getElementById('dinas_helper_text');
    const pjManualInput = document.getElementById('penanggung_jawab_manual');
    let penanggungjawabChoiceInstance = null;
    let dinasChoiceInstance = null;
    let initialUserChoices = []; // VARIABEL UNTUK MENYIMPAN DATA ASLI USERS

    
    selects.forEach(select => {
        // Skip disabled selects
        if (select.disabled) return;
        
        // Special handling for penanggung_jawab with custom text input
        if (select.id === 'penanggung_jawab') {
            
            // --- 1. AMBIL DAN SIMPAN DATA ASLI DARI OPSI SELECT ---
            select.querySelectorAll('option:not([value=""])').forEach(option => {
                initialUserChoices.push({
                    value: option.value,
                    label: option.textContent.trim(),
                    selected: option.selected,
                    disabled: option.disabled,
                    customProperties: {
                        dinasId: option.getAttribute('data-dinas-id'),
                        type: option.getAttribute('data-type')
                    }
                });
            });
            // --- AKHIR AMBIL DATA ASLI ---

            penanggungjawabChoiceInstance = new Choices(select, {
                searchEnabled: true,
                searchChoices: true,
                searchPlaceholderValue: 'Cari atau ketik nama baru...',
                noResultsText: 'Tidak ditemukan',
                noChoicesText: 'Tidak ada pilihan',
                itemSelectText: '',
                addItems: true,
                removeItems: true,
                removeItemButton: true,
                duplicateItemsAllowed: false,
                placeholder: true,
                placeholderValue: 'Pilih atau ketik nama penanggung jawab',
                addItemFilter: (value) => {
                    // Allow adding any non-empty value
                    if (!value || value.trim() === '') {
                        return false;
                    }
                    return true;
                }
            });
            
            // --- 2. SOLUSI PEMBETULAN: MENANGANI INPUT KOSONG DAN TIMING CHOICE.JS ---
            
            const searchInput = penanggungjawabChoiceInstance.input.element;

            searchInput.addEventListener('input', function() {
                const searchValue = this.value.trim();
                
                if (searchValue === '') {
                    setTimeout(() => {
                        const currentChoices = penanggungjawabChoiceInstance.config.choices;
                        const originalChoices = currentChoices.filter(choice => !choice.customProperties || !choice.customProperties.isCustom);
                        
                        // Hanya reset data jika terdeteksi ada custom choice yang tersisa
                        if (currentChoices.length !== originalChoices.length) {
                             penanggungjawabChoiceInstance.clearChoices();
                             penanggungjawabChoiceInstance.setChoices(initialUserChoices, 'value', 'label', false); // <-- GUNAKAN initialUserChoices
                        }
                        
                        penanggungjawabChoiceInstance.showDropdown(true); 
                    }, 0); 
                }
            });
            
            // Handle search event (untuk penambahan custom item saat mengetik)
            let searchTimeout = null;

            select.addEventListener('search', function(event) {
                const searchValue = event.detail.value.trim();
                
                if (searchTimeout) {
                    clearTimeout(searchTimeout);
                }
                
                if (searchValue === '') {
                    return; 
                }
                
                const currentChoices = penanggungjawabChoiceInstance.config.choices;
                const originalChoices = currentChoices.filter(choice => !choice.customProperties || !choice.customProperties.isCustom);
                
                searchTimeout = setTimeout(() => {
                    const choiceElements = document.querySelectorAll('#penanggung_jawab + .choices .choices__list--dropdown .choices__item--choice:not(.choices__placeholder)');

                    if (choiceElements.length === 0) {
                        // Tambahkan opsi kustom
                        penanggungjawabChoiceInstance.setChoices([{
                            value: searchValue,
                            label: `Pilih: "${searchValue}"`,
                            selected: false,
                            disabled: false,
                            customProperties: {
                                isCustom: true
                            }
                        }], 'value', 'label', true);
                    } else if (currentChoices.length !== originalChoices.length) {
                        // Jika ada hasil yang terlihat, pastikan pilihan kustom lama dihapus
                        penanggungjawabChoiceInstance.clearChoices();
                        penanggungjawabChoiceInstance.setChoices(initialUserChoices, 'value', 'label', false); // <-- GUNAKAN initialUserChoices
                    }
                }, 100); 
            }, false);
            
            // --- 3. Tambahkan custom "addItem" handler (Autofill Dinas) ---
            select.addEventListener('addItem', function(event) {
                const value = event.detail.value;
                const isNumeric = /^\d+$/.test(value);
                
                if (!isNumeric) {
                    // KASUS 1: Custom text entered (MANUAL INPUT)
                    if (pjManualInput) {
                        pjManualInput.value = value;
                    }
                    
                    // Clear dinas
                    if (dinasChoiceInstance) dinasChoiceInstance.setChoiceByValue('');
                    if (dinasHiddenInput) dinasHiddenInput.value = '';
                    
                    if (dinasHelperText) dinasHelperText.textContent = 'Dikosongkan karena input manual';
                } else {
                    // KASUS 2: User selected from existing options (NUMERIC ID)
                    if (pjManualInput) {
                        pjManualInput.value = '';
                    }
                    
                    // Lakukan Autofill Dinas
                    const selectedOption = select.querySelector('option[value="' + value + '"]');
                    if (selectedOption) {
                        const dinasId = selectedOption.getAttribute('data-dinas-id');
                        
                        // --- FUNGSI AUTOFIL DINAS ---
                        if (dinasId && dinasId !== '' && dinasChoiceInstance) {
                            dinasChoiceInstance.setChoiceByValue(dinasId);
                            if (dinasHiddenInput) dinasHiddenInput.value = dinasId;
                            if (dinasHelperText) dinasHelperText.textContent = 'Otomatis terisi dari penanggung jawab';
                        } else {
                            // Clear dinas selection if no dinas_id
                            if (dinasChoiceInstance) dinasChoiceInstance.setChoiceByValue('');
                            if (dinasHiddenInput) dinasHiddenInput.value = '';
                            if (dinasHelperText) dinasHelperText.textContent = 'Dinas tidak ditemukan untuk penanggung jawab ini.';
                        }
                    }
                }
            }, false);
            
            // --- 4. Tambahkan custom "removeItem" handler untuk membersihkan state setelah menghapus custom item ---
            select.addEventListener('removeItem', function(event) {
                const removedValue = event.detail.value;
                const isNumeric = /^\d+$/.test(removedValue);

                if (!isNumeric) {
                    // 1. Bersihkan input manual tersembunyi
                    if (pjManualInput) {
                        pjManualInput.value = '';
                    }

                    // 2. Paksa Choices.js untuk merender ulang daftar penuh
                    setTimeout(() => {
                        penanggungjawabChoiceInstance.clearChoices();
                        penanggungjawabChoiceInstance.setChoices(initialUserChoices, 'value', 'label', false);
                        penanggungjawabChoiceInstance.showDropdown(true); 
                        
                        // 3. Pastikan input pencarian DOM juga bersih
                        const searchInput = penanggungjawabChoiceInstance.input.element;
                        searchInput.value = '';

                    }, 0);
                }
            }, false);
            // --- AKHIR REMOVE ITEM HANDLER ---
            
            return; // Skip default Choices initialization
        }
        
        // Store lokasi choice instance for map integration
        if (select.id === 'lokasi_id') {
            const choiceInstance = new Choices(select, {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                shouldSort: false,
                placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
            });
            
            lokasiChoiceInstance = choiceInstance;
            
            // Listen to change event for map update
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
        
        // Default Choices initialization for other selects
        const choiceInstance = new Choices(select, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            shouldSort: false,
            placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
        });
    });
    
    // Initialize Choices.js for disabled dinas select
    if (dinasSelectElement) {
        dinasChoiceInstance = new Choices(dinasSelectElement, {
            searchEnabled: false,
            itemSelectText: '',
            placeholder: true,
            shouldSort: false,
            placeholderValue: 'Pilih penanggung jawab terlebih dahulu'
        });
    }
    
    // --- 5. LOGIKA INITIAL POPULATION DINAS (JALAN SAAT PAGE LOAD) ---
    const penanggungjawabSelect = document.getElementById('penanggung_jawab');
    if (penanggungjawabSelect && (penanggungjawabSelect.value || pjManualInput.value)) {
        setTimeout(() => {
            const selectedValue = penanggungjawabSelect.value || pjManualInput.value;
            const isNumeric = /^\d+$/.test(penanggungjawabSelect.value); // Cek nilai di SELECT

            if (isNumeric && penanggungjawabSelect.value) {
                // KASUS A: Dipilih dari user terdaftar (ID Numerik)
                const selectedOption = penanggungjawabSelect.querySelector('option[value="' + selectedValue + '"]');
                if (selectedOption) {
                    const dinasId = selectedOption.getAttribute('data-dinas-id');
                    if (dinasId && dinasId !== '' && dinasChoiceInstance) {
                        dinasChoiceInstance.setChoiceByValue(dinasId);
                        if (dinasHiddenInput) dinasHiddenInput.value = dinasId;
                    }
                }
            } else if (!isNumeric && selectedValue) {
                // KASUS B: Nilai adalah teks manual (dari penanggung_jawab_manual)
                if (penanggungjawabChoiceInstance) {
                    // Tambahkan teks manual sebagai item Choice yang dipilih
                    penanggungjawabChoiceInstance.setChoices([{
                        value: selectedValue,
                        label: selectedValue,
                        selected: true,
                        disabled: false,
                        customProperties: { isCustom: true }
                    }], 'value', 'label', true);
                }
                if (dinasHelperText) {
                    dinasHelperText.textContent = 'Dikosongkan karena input manual';
                }
            }
        }, 300); // Beri waktu yang cukup untuk inisialisasi Choices.js
    }
    // --- AKHIR LOGIKA INITIAL POPULATION ---

    // Format number input for nilai_perolehan
    const nilaiInput = document.getElementById('nilai_perolehan');
    const nilaiInputDisplay = document.getElementById('nilai_perolehan_display');
    
    if (nilaiInputDisplay) {
        // Set initial value if exists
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
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Updating...';
    });
});
</script>
@endpush