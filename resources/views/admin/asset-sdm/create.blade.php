@extends('partials.layouts.master')

@section('title', 'Create Asset SDM | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Tambah Asset SDM')

@push('css')
<link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>
<style>
    #map {
        height: 400px;
        width: 100%;
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
        display: none;
    }
    #map.show {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0">Tambah Asset SDM Baru</h6>
                <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>Kembali
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <form id="createAssetSdmForm" method="POST" action="{{ route('asset-sdm.store') }}">
                @csrf
                
                <!-- Basic Asset Information -->
                <h6 class="mb-3 text-primary">Informasi Dasar Asset</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_asset" class="form-label">Nama Asset <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_asset') is-invalid @enderror" 
                                   id="nama_asset" 
                                   name="nama_asset" 
                                   value="{{ old('nama_asset') }}" 
                                   placeholder="Masukkan nama asset SDM"
                                   required>
                            @error('nama_asset')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kode_bmd" class="form-label">Kode BMD</label>
                            <input type="text" 
                                   class="form-control @error('kode_bmd') is-invalid @enderror" 
                                   id="kode_bmd" 
                                   name="kode_bmd" 
                                   value="{{ old('kode_bmd') }}" 
                                   placeholder="Masukkan kode BMD">
                            @error('kode_bmd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nomor_seri" class="form-label">Nomor Seri</label>
                            <input type="text" 
                                   class="form-control @error('nomor_seri') is-invalid @enderror" 
                                   id="nomor_seri" 
                                   name="nomor_seri" 
                                   value="{{ old('nomor_seri') }}" 
                                   placeholder="Masukkan nomor seri">
                            @error('nomor_seri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select @error('kategori') is-invalid @enderror" 
                                    id="kategori" 
                                    name="kategori" 
                                    required>
                                <option value="ti" {{ old('kategori') == 'ti' ? 'selected' : '' }}>TI (Teknologi Informasi)</option>
                                <option value="non-ti" {{ old('kategori') == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="penanggung_jawab_id" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                            <select class="form-select @error('penanggung_jawab_id') is-invalid @enderror" 
                                    id="penanggung_jawab_id" 
                                    name="penanggung_jawab_id" 
                                    required>
                                @foreach($penanggungJawabOptions as $user)
                                    <option value="{{ $user->id }}" data-dinas-id="{{ $user->dinas_id }}" {{ old('penanggung_jawab_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} @if($user->dinas) - {{ $user->dinas->nama }} @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('penanggung_jawab_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($userRole === 'diskominfo')
                                <small class="text-muted">Pilih penanggung jawab, dinas akan otomatis terisi</small>
                            @else
                                <small class="text-muted">Penanggung jawab dari dinas Anda</small>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                            <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                    id="dinas_id" 
                                    name="dinas_id" 
                                    {{ $userRole !== 'diskominfo' ? 'readonly disabled' : '' }}
                                    required>
                                @foreach($dinas as $d)
                                    <option value="{{ $d->id }}" {{ old('dinas_id', $userDinasId) == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @if($userRole !== 'diskominfo')
                                <input type="hidden" name="dinas_id" value="{{ $userDinasId }}">
                            @endif
                            @error('dinas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($userRole !== 'diskominfo')
                                <small class="text-muted">Dinas otomatis sesuai dengan OPD Anda</small>
                            @else
                                <small class="text-muted">Untuk Diskominfo: Dinas akan otomatis terisi dari penanggung jawab</small>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan (Bulan)</label>
                            <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror" 
                                    id="periode_pemeliharaan" 
                                    name="periode_pemeliharaan"
                                    disabled>
                                <option value="12" selected>12 Bulan (1 Tahun)</option>
                            </select>
                            <input type="hidden" name="periode_pemeliharaan" value="12">
                            @error('periode_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Periode pemeliharaan untuk Asset SDM ditetapkan 1 tahun</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="status" 
                                   value="Pending (Menunggu Persetujuan)" 
                                   readonly
                                   disabled
                                   style="background-color: #e9ecef;">
                            <small class="text-muted">Status awal asset adalah pending, menunggu persetujuan verifikator</small>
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
                                @foreach($lokasi as $l)
                                    <option value="{{ $l->id }}" {{ old('lokasi_id') == $l->id ? 'selected' : '' }}>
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

                <!-- Map Container (Hidden by default) -->
                <div class="row" id="mapContainer" style="display: none;">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Peta Lokasi</label>
                            <div id="map" style="z-index: 0;"></div>
                            <small class="text-muted d-block mt-2">
                                <i class="ri-map-pin-line"></i> Lokasi ditampilkan berdasarkan koordinat yang tersimpan
                            </small>
                        </div>
                    </div>
                </div>

                <!-- SDM Specific Information -->
                <hr class="my-4">
                <h6 class="mb-3 text-primary">Informasi SDM</h6>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" 
                                   class="form-control @error('nip') is-invalid @enderror" 
                                   id="nip" 
                                   name="nip" 
                                   value="{{ old('nip') }}" 
                                   placeholder="Masukkan NIP">
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" 
                                   class="form-control @error('jabatan') is-invalid @enderror" 
                                   id="jabatan" 
                                   name="jabatan" 
                                   value="{{ old('jabatan') }}" 
                                   placeholder="Masukkan jabatan">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="unit_kerja_id" class="form-label">Unit Kerja</label>
                            <select class="form-select @error('unit_kerja_id') is-invalid @enderror" 
                                    id="unit_kerja_id" 
                                    name="unit_kerja_id">
                                @foreach($unitKerjas as $uk)
                                    <option value="{{ $uk->id }}" {{ old('unit_kerja_id') == $uk->id ? 'selected' : '' }}>
                                        {{ $uk->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_kerja_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" 
                                      name="catatan" 
                                      rows="3" 
                                      placeholder="Masukkan catatan tambahan">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>Simpan Asset SDM
                    </button>
                    <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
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
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let map = null;
    let marker = null;
    
    // Data from backend
    const lokasiData = @json($lokasi);
    const unitKerjaData = @json($unitKerjas);
    const userRole = @json($userRole);
    
    // Initialize Choices.js for select elements
    let choicesInstances = {};
    const selects = document.querySelectorAll('select');
    selects.forEach(select => {
        // Determine placeholder based on select field
        let placeholderText = 'Pilih...';
        const label = document.querySelector(`label[for="${select.id}"]`);
        if (label) {
            placeholderText = label.textContent.replace('*', '').trim();
        }
        
        choicesInstances[select.id] = new Choices(select, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: placeholderText,
            shouldSort: false
        });
    });
    
    // Handle Penanggung Jawab change for Diskominfo
    const penanggungJawabSelect = document.getElementById('penanggung_jawab_id');
    const dinasSelect = document.getElementById('dinas_id');
    const unitKerjaSelect = document.getElementById('unit_kerja_id');
    
    if (penanggungJawabSelect && userRole === 'diskominfo') {
        penanggungJawabSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const dinasId = selectedOption.getAttribute('data-dinas-id');
            
            if (dinasId && choicesInstances['dinas_id']) {
                choicesInstances['dinas_id'].setChoiceByValue(dinasId);
                updateUnitKerjaOptions(dinasId);
            }
        });
    }
    
    // Handle Dinas change to update Unit Kerja options
    if (dinasSelect) {
        dinasSelect.addEventListener('change', function() {
            updateUnitKerjaOptions(this.value);
        });
        
        // Initial load
        if (dinasSelect.value) {
            updateUnitKerjaOptions(dinasSelect.value);
        }
    }
    
    function updateUnitKerjaOptions(dinasId) {
        if (!unitKerjaSelect || !choicesInstances['unit_kerja_id']) return;
        
        // Filter unit kerja by dinas
        const filteredUnitKerja = unitKerjaData.filter(uk => uk.dinas_id == dinasId);
        
        // Clear and rebuild choices
        choicesInstances['unit_kerja_id'].clearStore();
        choicesInstances['unit_kerja_id'].setChoices(
            filteredUnitKerja.map(uk => ({
                value: uk.id,
                label: uk.name || uk.nama,
                selected: false
            })),
        'value', 'label', true);
    }

    // Handle location selection and show map
    const lokasiSelect = document.getElementById('lokasi_id');
    const mapContainer = document.getElementById('mapContainer');
    const mapDiv = document.getElementById('map');
    
    lokasiSelect.addEventListener('change', function() {
        const selectedLokasiId = this.value;
        
        if (!selectedLokasiId) {
            // Hide map if no location selected
            mapContainer.style.display = 'none';
            if (map) {
                map.remove();
                map = null;
            }
            return;
        }
        
        // Find selected location data
        const selectedLokasi = lokasiData.find(l => l.id == selectedLokasiId);
        
        if (selectedLokasi && selectedLokasi.latitude && selectedLokasi.longitude) {
            // Show map container
            mapContainer.style.display = 'block';
            mapDiv.classList.add('show');
            
            // Initialize or update map
            if (!map) {
                map = L.map('map').setView([selectedLokasi.latitude, selectedLokasi.longitude], 16);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);
                
                marker = L.marker([selectedLokasi.latitude, selectedLokasi.longitude]).addTo(map);
                marker.bindPopup(`<b>${selectedLokasi.nama}</b><br>${selectedLokasi.alamat || ''}`).openPopup();
            } else {
                // Update existing map
                map.setView([selectedLokasi.latitude, selectedLokasi.longitude], 16);
                if (marker) {
                    marker.setLatLng([selectedLokasi.latitude, selectedLokasi.longitude]);
                    marker.bindPopup(`<b>${selectedLokasi.nama}</b><br>${selectedLokasi.alamat || ''}`).openPopup();
                }
            }
            
            // Invalidate size to fix display issues
            setTimeout(() => {
                map.invalidateSize();
            }, 100);
        } else {
            // Hide map if location has no coordinates
            mapContainer.style.display = 'none';
            if (map) {
                map.remove();
                map = null;
            }
        }
    });

    // Form submission with loading state
    const form = document.getElementById('createAssetSdmForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
    });
});
</script>
@endpush
