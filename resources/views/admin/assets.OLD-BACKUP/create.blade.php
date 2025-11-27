@extends('partials.layouts.master')

@section('title', 'Create Asset | Arise Digital App')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
          crossorigin=""/>
    <style>
        #map {
            height: 450px;
            width: 100%;
            border-radius: 0.375rem;
            border: 1px solid #dee2e6;
            z-index: 1;
            position: relative;
        }
        
        /* Fix z-index untuk Choices.js dropdown agar tidak tertutup peta */
        .choices__list--dropdown {
            z-index: 1000 !important;
        }
        
        .choices[data-type*="select-one"] .choices__inner {
            z-index: 100;
        }
        
        .choices.is-open {
            z-index: 1001 !important;
        }
    </style>
@endsection
@section('title-sub', 'Asset Management')
@section('pagetitle', 'Create New Asset')
@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">
        @session('success')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession
        @session('error')
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endsession
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Create New Asset</h6>
                    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Assets
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="createAssetForm" enctype="multipart/form-data" method="POST" action="{{ route('assets.store') }}">
                    @csrf
                    <!-- Asset Identification Fields -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kode_bmd" class="form-label">Kode BMD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_bmd') is-invalid @enderror" 
                                       id="kode_bmd" name="kode_bmd" value="{{ old('kode_bmd') }}" 
                                       placeholder="Masukkan kode BMD" required>
                                @error('kode_bmd')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nomor_seri" class="form-label">Nomor Seri <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_seri') is-invalid @enderror" 
                                       id="nomor_seri" name="nomor_seri" value="{{ old('nomor_seri') }}" 
                                       placeholder="Masukkan nomor seri" required>
                                @error('nomor_seri')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nama_aset" class="form-label">Nama Asset <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_aset') is-invalid @enderror" 
                                       id="nama_aset" name="nama_aset" value="{{ old('nama_aset') }}" 
                                       placeholder="Masukkan nama asset" required>
                                @error('nama_aset')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Category Fields -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                    <option value="ti" {{ old('kategori') == 'ti' ? 'selected' : '' }}>TI</option>
                                    <option value="non-ti" {{ old('kategori') == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sub_kategori_id" class="form-label">Sub Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('sub_kategori_id') is-invalid @enderror" id="sub_kategori_id" name="sub_kategori_id" required>
                                    @foreach($subKategoris as $subKategori)
                                        <option value="{{ $subKategori->id }}" {{ old('sub_kategori_id') == $subKategori->id ? 'selected' : '' }}>
                                            {{ $subKategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="lokasi_id" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('lokasi_id') is-invalid @enderror" id="lokasi_id" name="lokasi_id" required>  
                                    @foreach($lokasis as $lokasi)
                                        <option value="{{ $lokasi->id }}" 
                                                data-latitude="{{ $lokasi->latitude }}" 
                                                data-longitude="{{ $lokasi->longitude }}"
                                                data-nama="{{ $lokasi->nama }}"
                                                data-alamat="{{ $lokasi->alamat }}"
                                                {{ (old('lokasi_id') == $lokasi->id || session('new_lokasi_id') == $lokasi->id) ? 'selected' : '' }}>
                                            {{ $lokasi->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2">
                                    <a href="{{ route('lokasi.create') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Lokasi Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Map Container (Full Width) -->
                    <div class="row" id="mapContainer" style="display: none;">
                        <div class="col-12">
                            <div class="mb-3">
                                <div id="map"></div>
                                <div class="mt-2">
                                    <small class="text-muted" id="mapInfo"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dinas & Vendor -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="penanggungjawab" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                                <select class="form-select @error('penanggungjawab') is-invalid @enderror" id="penanggungjawab" name="penanggungjawab">
                                    <option value="">Pilih...</option>
                                    @foreach($users as $user)
                                        {{-- assume $user->dinas_id exists on user model --}}
                                        <option value="{{ $user->id }}" data-dinas-id="{{ $user->dinas_id ?? '' }}" {{ old('penanggungjawab') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('penanggungjawab')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                                {{-- Dinas otomatis terisi dari Penanggung Jawab yang dipilih --}}
                                <div id="dinas_static_display" class="form-control" style="background-color: #e9ecef; color: #6c757d;">
                                    {{ optional($dinas->firstWhere('id', old('dinas_id')))->name ?? 'Pilih Penanggung Jawab terlebih dahulu' }}
                                </div>
                                <input type="hidden" id="dinas_id" name="dinas_id" value="{{ old('dinas_id') }}">
                                @error('dinas_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan <span class="text-danger">*</span></label>
                                <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror" id="periode_pemeliharaan" name="periode_pemeliharaan" required>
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

                    <!-- Acquisition Details -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_perolehan') is-invalid @enderror" 
                                       id="tanggal_perolehan" name="tanggal_perolehan" value="{{ old('tanggal_perolehan') }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('tanggal_perolehan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Tidak boleh lebih dari hari ini</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nilai_perolehan" class="form-label">Nilai Perolehan (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control @error('nilai_perolehan') is-invalid @enderror" 
                                           id="nilai_perolehan_display" 
                                           placeholder="0" 
                                           autocomplete="off">
                                    <input type="hidden" id="nilai_perolehan" name="nilai_perolehan" value="{{ old('nilai_perolehan') }}" required>
                                </div>
                                @error('nilai_perolehan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Masukkan nilai dalam Rupiah (format otomatis)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="vendor_id" class="form-label">Vendor <span class="text-danger">*</span></label>
                                <select class="form-select @error('vendor_id') is-invalid @enderror" id="vendor_id" name="vendor_id" required>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ (old('vendor_id') == $vendor->id || session('new_vendor_id') == $vendor->id) ? 'selected' : '' }}>
                                            {{ $vendor->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2">
                                    <a href="{{ route('vendor.create') }}?redirect_to=asset_create" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Vendor Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Maintenance Details -->
                    <!-- <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_pemeliharaan" class="form-label">Tanggal Pemeliharaan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_pemeliharaan') is-invalid @enderror" 
                                       id="tanggal_pemeliharaan" name="tanggal_pemeliharaan" value="{{ old('tanggal_pemeliharaan') }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('tanggal_pemeliharaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Tidak boleh lebih dari hari ini</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan <span class="text-danger">*</span></label>
                                <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror" id="periode_pemeliharaan" name="periode_pemeliharaan" required>
                                    <option value="3" {{ old('periode_pemeliharaan') == '3' ? 'selected' : '' }}>3 Bulan</option>
                                    <option value="6" {{ old('periode_pemeliharaan') == '6' ? 'selected' : '' }}>6 Bulan</option>
                                    <option value="12" {{ old('periode_pemeliharaan') == '12' ? 'selected' : '' }}>12 Bulan</option>
                                </select>
                                @error('periode_pemeliharaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div> -->

                    <!-- Condition & Status -->
                    <div class="row">
                        <div class="col-md-{{ auth()->user()->role && in_array(auth()->user()->role->nama, ['diskominfo', 'opd']) ? '12' : '6' }}">
                            <div class="mb-3">
                                <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
                                    <option value="baik" {{ old('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak-ringan" {{ old('kondisi') == 'rusak-ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak-berat" {{ old('kondisi') == 'rusak-berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                                @error('kondisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @if(auth()->user()->role && !in_array(auth()->user()->role->nama, ['diskominfo', 'opd']))
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="end-of-life" {{ old('status') == 'end-of-life' ? 'selected' : '' }}>End of Life</option>
                                    <option value="akan-dihapus" {{ old('status') == 'akan-dihapus' ? 'selected' : '' }}>Akan Dihapus</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Attachments -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_file" class="form-label">Lampiran File</label>
                                <input type="file" class="form-control @error('lampiran_file') is-invalid @enderror" 
                                       id="lampiran_file" name="lampiran_file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <small class="text-muted">Format: JPG, PNG, PDF, DOC, DOCX (Max: 2MB)</small>
                                @error('lampiran_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_link" class="form-label">Lampiran Link</label>
                                <input type="url" class="form-control @error('lampiran_link') is-invalid @enderror" 
                                       id="lampiran_link" name="lampiran_link" value="{{ old('lampiran_link') }}" 
                                       placeholder="https://example.com">
                                @error('lampiran_link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">URL lengkap dengan protokol (http/https)</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Save Asset
                        </button>
                        <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('js')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
            crossorigin=""></script>
    <script>
        let map = null;
        let marker = null;
        let lokasiChoices = null;

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Choices.js for select elements and keep references
            const selects = document.querySelectorAll('select');
            const choicesMap = {}; // id -> Choices instance
            const choicesOptions = {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                placeholderValue: 'Pilih...',
            };

            selects.forEach(select => {
                const placeholder = select.querySelector('option[value=""]')?.textContent || 'Pilih...';
                const opts = Object.assign({}, choicesOptions, { placeholderValue: placeholder });
                const choices = new Choices(select, opts);
                choicesMap[select.id] = choices;

                // Store lokasi choices instance separately if needed
                if (select.id === 'lokasi_id') {
                    lokasiChoices = choices;
                }
            });

            // Map of userId => dinas_id generated server-side to ensure reliable lookup
            // const userDinasMap = @json($users->pluck('dinas_id', 'id')) || {}; // TODO: Field removed from migration

            // Initialize map (hidden by default)
            map = L.map('map').setView([-6.9175, 107.6191], 13); // Default to Bandung
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19,
            }).addTo(map);

            // Handle location selection change
            const lokasiSelect = document.getElementById('lokasi_id');
            lokasiSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const latitude = selectedOption.getAttribute('data-latitude');
                const longitude = selectedOption.getAttribute('data-longitude');
                const nama = selectedOption.getAttribute('data-nama');
                const alamat = selectedOption.getAttribute('data-alamat');
                
                if (latitude && longitude) {
                    showMapWithLocation(parseFloat(latitude), parseFloat(longitude), nama, alamat);
                } else {
                    hideMap();
                }
            });

            // Check if there's already a selected location
            if (lokasiSelect.value) {
                const selectedOption = lokasiSelect.options[lokasiSelect.selectedIndex];
                const latitude = selectedOption.getAttribute('data-latitude');
                const longitude = selectedOption.getAttribute('data-longitude');
                const nama = selectedOption.getAttribute('data-nama');
                const alamat = selectedOption.getAttribute('data-alamat');
                
                if (latitude && longitude) {
                    showMapWithLocation(parseFloat(latitude), parseFloat(longitude), nama, alamat);
                }
            }

            // Format number input for nilai_perolehan
            const nilaiInput = document.getElementById('nilai_perolehan');
            const nilaiInputDisplay = document.getElementById('nilai_perolehan_display');
            
            if (nilaiInputDisplay) {
                // Set initial value if exists (from old input)
                if (nilaiInput.value) {
                    nilaiInputDisplay.value = formatRupiah(nilaiInput.value);
                }
                
                nilaiInputDisplay.addEventListener('keyup', function(e) {
                    // Format displayed value
                    let value = this.value.replace(/[^0-9]/g, '');
                    this.value = formatRupiah(value);
                    
                    // Store raw value in hidden input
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
            
            // Function to format number with thousand separator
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
                    if (file && file.size > 2 * 1024 * 1024) { // 2MB
                        alert('File terlalu besar. Maksimal 2MB.');
                        e.target.value = '';
                    }
                });
            }

            // Form submission with loading state
            const form = document.getElementById('createAssetForm');
            const submitBtn = form.querySelector('button[type="submit"]');
            
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
            });

            // Auto-fill dinas based on selected penanggungjawab
            const penanggungSelect = document.getElementById('penanggungjawab');
            const dinasHidden = document.getElementById('dinas_id');
            const dinasStaticDisplay = document.getElementById('dinas_static_display');

            // Map dinasId to name for display
            const dinasMap = @json($dinas->pluck('name', 'id')) || {};

            function updateDinasFromPenanggung() {
                if (!penanggungSelect || !dinasHidden || !dinasStaticDisplay) return;
                
                const selectedValue = penanggungSelect.value;
                
                // Get dinas_id from server-side map or fallback to option attribute
                let dinasId = userDinasMap[selectedValue] ?? '';
                if (!dinasId) {
                    const selectedOption = penanggungSelect.querySelector(`option[value="${selectedValue}"]`);
                    dinasId = selectedOption ? (selectedOption.getAttribute('data-dinas-id') || '') : '';
                }

                // Set hidden input value for form submission
                dinasHidden.value = dinasId || '';

                // Update display text
                if (dinasId && dinasMap[dinasId]) {
                    dinasStaticDisplay.textContent = dinasMap[dinasId];
                    dinasStaticDisplay.style.color = '#212529';
                    dinasStaticDisplay.style.backgroundColor = '#e9ecef';
                } else {
                    dinasStaticDisplay.textContent = 'Pilih Penanggung Jawab terlebih dahulu';
                    dinasStaticDisplay.style.color = '#6c757d';
                    dinasStaticDisplay.style.backgroundColor = '#e9ecef';
                }
            }

            if (penanggungSelect) {
                penanggungSelect.addEventListener('change', updateDinasFromPenanggung);
                // Initialize on page load
                updateDinasFromPenanggung();
            }

            // Auto reload page after new lokasi or vendor added (from another tab)
            @if(session('new_lokasi_id') || session('new_vendor_id'))
                // Show success message
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            @endif
        });

        function showMapWithLocation(lat, lng, nama, alamat) {
            // Show map container
            document.getElementById('mapContainer').style.display = 'block';
            
            // Invalidate size to ensure proper rendering
            setTimeout(() => {
                map.invalidateSize();
                
                // Set view to location
                map.setView([lat, lng], 15);
                
                // Remove existing marker if any
                if (marker) {
                    map.removeLayer(marker);
                }
                
                // Add new marker
                marker = L.marker([lat, lng]).addTo(map);
                marker.bindPopup(`<b>${nama}</b><br>${alamat}`).openPopup();
                
                // Update map info
                document.getElementById('mapInfo').textContent = `Lokasi: ${nama} - ${alamat}`;
            }, 100);
        }

        function hideMap() {
            document.getElementById('mapContainer').style.display = 'none';
            if (marker) {
                map.removeLayer(marker);
                marker = null;
            }
        }
    </script>
@endsection