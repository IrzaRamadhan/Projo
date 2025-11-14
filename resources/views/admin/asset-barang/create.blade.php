
@extends('partials.layouts.master')

@section('title', 'Create Asset Barang | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Tambah Asset Barang')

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
</style>
@endpush

@section('content')
<div class="container-fluid">
    @include('components.alert')

    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0">Tambah Asset Barang Baru</h6>
                <a href="{{ route('asset-barang.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>Kembali
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <form id="createAssetBarangForm" method="POST" action="{{ route('asset-barang.store') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Basic Asset Information -->
                <h6 class="mb-3 text-primary">Informasi Dasar Asset</h6>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="nama_asset" class="form-label">Nama Asset <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_asset') is-invalid @enderror" 
                                   id="nama_asset" 
                                   name="nama_asset" 
                                   value="{{ old('nama_asset') }}" 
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
                                   value="{{ old('kode_bmd') }}" 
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
                                   value="{{ old('nomor_seri') }}" 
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
                                <option value="ti" {{ old('kategori') == 'ti' ? 'selected' : '' }}>TI</option>
                                <option value="non-ti" {{ old('kategori') == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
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
                                    <option value="{{ $subKat->id }}" {{ old('sub_kategori_id') == $subKat->id ? 'selected' : '' }}>
                                        {{ $subKat->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sub_kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                        {{ old('lokasi_id') == $l->id ? 'selected' : '' }}>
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
                            <div id="map" style="z-index: 0; height: 400px"></div>
                        </div>
                    </div>
                </div>

                <!-- Barang Specific Information -->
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
                                            {{ old('penanggung_jawab') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="penanggung_jawab_manual" id="penanggung_jawab_manual" value="{{ old('penanggung_jawab_manual') }}">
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
                                        {{ old('dinas_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="dinas_id" id="dinas_id_hidden" value="{{ old('dinas_id') }}">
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
                                    <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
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
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_pemeliharaan" class="form-label">Tanggal Pemeliharaan</label>
                            <input type="date" 
                                   class="form-control @error('tanggal_pemeliharaan') is-invalid @enderror" 
                                   id="tanggal_pemeliharaan" 
                                   name="tanggal_pemeliharaan" 
                                   value="{{ old('tanggal_pemeliharaan') }}">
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
                                <option value="3" {{ old('periode_pemeliharaan') == '3' ? 'selected' : '' }}>3 Bulan</option>
                                <option value="6" {{ old('periode_pemeliharaan') == '6' ? 'selected' : '' }}>6 Bulan</option>
                                <option value="12" {{ old('periode_pemeliharaan') == '12' ? 'selected' : '' }}>12 Bulan</option>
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
                                <input type="hidden" id="nilai_perolehan" name="nilai_perolehan" value="{{ old('nilai_perolehan', 0) }}">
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
                                   value="{{ old('tanggal_perolehan') }}" 
                                   max="{{ date('Y-m-d') }}">
                            @error('tanggal_perolehan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Attachments -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lampiran_file" class="form-label">Lampiran File</label>
                            <input type="file" 
                                   class="form-control @error('lampiran_file') is-invalid @enderror" 
                                   id="lampiran_file" 
                                   name="lampiran_file" 
                                   accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Format: PDF, JPG, PNG (Max: 5MB)</small>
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
                                   value="{{ old('lampiran_link') }}" 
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
                                      placeholder="Masukkan keterangan tambahan">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>Simpan Asset Barang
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
    
    // Initialize map with default location
    initMap();
    
    // Initialize Choices.js for all select elements
    const selects = document.querySelectorAll('select:not([disabled])');
    const dinasSelectElement = document.getElementById('dinas_id');
    const dinasHiddenInput = document.getElementById('dinas_id_hidden');
    const dinasHelperText = document.getElementById('dinas_helper_text');
    const pjManualInput = document.getElementById('penanggung_jawab_manual');
    let penanggungjawabChoiceInstance = null;
    let dinasChoiceInstance = null;
    let initialUserChoices = []; // <-- VARIABEL BARU UNTUK MENYIMPAN DATA ASLI

    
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
            
            // --- 2. SOLUSI PEMBETULAN FINAL: MENGATASI TIMING CONFLICT DAN INPUT KOSONG ---
            
            const searchInput = penanggungjawabChoiceInstance.input.element;

            searchInput.addEventListener('input', function() {
                const searchValue = this.value.trim();
                
                // Jika input dikosongkan (searchValue === "")
                if (searchValue === '') {
                    // Gunakan setTimeout(0) untuk memastikan logika ini berjalan setelah semua event Choice.js yang tertunda
                    setTimeout(() => {
                        // Reset selalu menggunakan data asli yang sudah kita simpan
                        penanggungjawabChoiceInstance.clearChoices();
                        penanggungjawabChoiceInstance.setChoices(initialUserChoices, 'value', 'label', false); // <-- GUNAKAN initialUserChoices
                        
                        // Paksa Choices.js untuk menampilkan semua pilihan lagi
                        penanggungjawabChoiceInstance.showDropdown(true); 
                    }, 0); 
                }
            });
            
            // Handle search event (dipertahankan untuk penambahan custom item saat mengetik)
            let searchTimeout = null;

            select.addEventListener('search', function(event) {
                const searchValue = event.detail.value.trim();
                
                // Bersihkan timeout sebelumnya
                if (searchTimeout) {
                    clearTimeout(searchTimeout);
                }
                
                // Jika searchValue kosong, kita keluar karena sudah ditangani oleh event 'input' DOM
                if (searchValue === '') {
                    return; 
                }
                
                const currentChoices = penanggungjawabChoiceInstance.config.choices;
                const originalChoices = currentChoices.filter(choice => !choice.customProperties || !choice.customProperties.isCustom);
                
                // Jika ada nilai pencarian, tunggu sebentar untuk memeriksa hasilnya
                searchTimeout = setTimeout(() => {
                    
                    const choiceElements = document.querySelectorAll('#penanggung_jawab + .choices .choices__list--dropdown .choices__item--choice:not(.choices__placeholder)');

                    // Jika TIDAK ADA pilihan yang terlihat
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
                        // Jika ada hasil yang terlihat, pastikan pilihan kustom lama dihapus dan di-reset ke data asli
                        penanggungjawabChoiceInstance.clearChoices();
                        penanggungjawabChoiceInstance.setChoices(initialUserChoices, 'value', 'label', false); // <-- GUNAKAN initialUserChoices
                    }
                }, 100); 
            }, false);
            // --- AKHIR SOLUSI PEMBETULAN FINAL ---
            
            
            // Add custom "addItem" handler
            select.addEventListener('addItem', function(event) {
                const value = event.detail.value;
                const isNumeric = /^\d+$/.test(value);
                
                if (!isNumeric) {
                    // Custom text entered, store in hidden input
                    if (pjManualInput) {
                        pjManualInput.value = value;
                    }
                    
                    // Clear dinas when manual input is used
                    if (dinasChoiceInstance) {
                        dinasChoiceInstance.setChoiceByValue('');
                    }
                    if (dinasHiddenInput) {
                        dinasHiddenInput.value = '';
                    }
                    
                    // Update helper text
                    if (dinasHelperText) {
                        dinasHelperText.textContent = 'Dikosongkan karena input manual';
                    }
                } else {
                    // User selected from existing options
                    if (pjManualInput) {
                        pjManualInput.value = '';
                    }
                    
                    // Get selected option and update dinas
                    const selectedOption = select.querySelector('option[value="' + value + '"]');
                    if (selectedOption) {
                        const dinasId = selectedOption.getAttribute('data-dinas-id');
                        
                        if (dinasId && dinasId !== '') {
                            // Set dinas value using Choices.js
                            if (dinasChoiceInstance) {
                                dinasChoiceInstance.setChoiceByValue(dinasId);
                            }
                            // Set hidden input value
                            if (dinasHiddenInput) {
                                dinasHiddenInput.value = dinasId;
                            }
                        } else {
                            // Clear dinas selection if no dinas_id
                            if (dinasChoiceInstance) {
                                dinasChoiceInstance.setChoiceByValue('');
                            }
                            if (dinasHiddenInput) {
                                dinasHiddenInput.value = '';
                            }
                        }
                    }
                    
                    // Update helper text
                    if (dinasHelperText) {
                        dinasHelperText.textContent = 'Otomatis terisi dari penanggung jawab';
                    }
                }
            }, false);

            select.addEventListener('removeItem', function(event) {
                const removedValue = event.detail.value;
                const isNumeric = /^\d+$/.test(removedValue);

                // Periksa apakah item yang dihapus adalah item KUSTOM (yaitu, non-numerik)
                if (!isNumeric) {
                    // 1. Bersihkan input manual tersembunyi
                    if (pjManualInput) {
                        pjManualInput.value = '';
                    }

                    // 2. Paksa Choices.js untuk merender ulang daftar penuh
                    // Ini membersihkan filter yang mungkin masih tersimpan
                    setTimeout(() => {
                        penanggungjawabChoiceInstance.clearChoices();
                        penanggungjawabChoiceInstance.setChoices(initialUserChoices, 'value', 'label', false);
                        penanggungjawabChoiceInstance.showDropdown(true); 
                        
                        // 3. Pastikan input pencarian DOM juga bersih
                        const searchInput = penanggungjawabChoiceInstance.input.element;
                        searchInput.value = '';

                    }, 0);
                }
                
                // Jika item yang dihapus adalah item NUMERIK (user terdaftar), logika dinas akan ditangani oleh 'change' atau 'removeItem' Choices.js biasa.
            }, false);
            
            return; // Skip default Choices initialization
        }
        
        const choiceInstance = new Choices(select, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            shouldSort: false,
            placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
        });
        
        // Store lokasi choice instance for map integration
        if (select.id === 'lokasi_id') {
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
            
            // If there's already a selected location (from old input), show it on map
            setTimeout(() => {
                if (select.value) {
                    const selectedOption = select.options[select.selectedIndex];
                    const lat = selectedOption.getAttribute('data-lat');
                    const lng = selectedOption.getAttribute('data-lng');
                    if (lat && lng && lat !== 'null' && lng !== 'null') {
                        initMap(parseFloat(lat), parseFloat(lng));
                    }
                }
            }, 100);
        }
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
    
    // Handle penanggung jawab change event
    const penanggungjawabSelect = document.getElementById('penanggung_jawab');
    if (penanggungjawabSelect) {
        penanggungjawabSelect.addEventListener('change', function() {
            const selectedValue = this.value;
            const isNumeric = /^\d+$/.test(selectedValue);
            
            if (isNumeric && selectedValue !== '') {
                // User selected from existing options
                const selectedOption = this.options[this.selectedIndex];
                const dinasId = selectedOption.getAttribute('data-dinas-id');
                
                // Clear manual input
                if (pjManualInput) {
                    pjManualInput.value = '';
                }
                
                if (dinasId && dinasId !== '') {
                    // Set dinas value using Choices.js
                    if (dinasChoiceInstance) {
                        dinasChoiceInstance.setChoiceByValue(dinasId);
                    }
                    // Set hidden input value
                    if (dinasHiddenInput) {
                        dinasHiddenInput.value = dinasId;
                    }
                } else {
                    // Clear dinas selection if no dinas_id
                    if (dinasChoiceInstance) {
                        dinasChoiceInstance.setChoiceByValue('');
                    }
                    if (dinasHiddenInput) {
                        dinasHiddenInput.value = '';
                    }
                }
                
                // Update helper text
                if (dinasHelperText) {
                    dinasHelperText.textContent = 'Otomatis terisi dari penanggung jawab';
                }
            }
        });
        
        // Trigger change event if there's already a selected penanggung jawab (from old input)
        setTimeout(() => {
            if (penanggungjawabSelect.value) {
                penanggungjawabSelect.dispatchEvent(new Event('change'));
            }
        }, 100);
    }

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
    const form = document.getElementById('createAssetBarangForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
    });
});
</script>
@endpush