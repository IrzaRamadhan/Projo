@extends('partials.layouts.master')

@section('title', 'Edit Asset SDM | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Edit Asset SDM')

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
                <h6 class="mb-0">Edit Asset SDM: {{ $assetSdm->nama_asset }}</h6>
                <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>Kembali
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <form id="editAssetSdmForm" method="POST" action="{{ route('asset-sdm.update', $assetSdm->id) }}">
                @csrf
                @method('PUT')
                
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
                                   value="{{ old('nama_asset', $assetSdm->nama_asset) }}" 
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
                                   value="{{ old('kode_bmd', $assetSdm->kode_bmd) }}" 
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
                                   value="{{ old('nomor_seri', $assetSdm->nomor_seri) }}" 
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
                                <option value="">Pilih Kategori</option>
                                <option value="ti" {{ old('kategori', $assetSdm->kategori) == 'ti' ? 'selected' : '' }}>TI (Teknologi Informasi)</option>
                                <option value="non-ti" {{ old('kategori', $assetSdm->kategori) == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                            <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                    id="dinas_id" 
                                    name="dinas_id" 
                                    required>
                                <option value="">Pilih Dinas</option>
                                @foreach($dinas as $d)
                                    <option value="{{ $d->id }}" {{ old('dinas_id', $assetSdm->dinas_id) == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('dinas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="tanggal_pemeliharaan" class="form-label">Tanggal Pemeliharaan</label>
                            <input type="date" 
                                   class="form-control @error('tanggal_pemeliharaan') is-invalid @enderror" 
                                   id="tanggal_pemeliharaan" 
                                   name="tanggal_pemeliharaan" 
                                   value="{{ old('tanggal_pemeliharaan', $assetSdm->tanggal_pemeliharaan ? $assetSdm->tanggal_pemeliharaan->format('Y-m-d') : '') }}">
                            @error('tanggal_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan (Bulan)</label>
                            <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror" 
                                    id="periode_pemeliharaan" 
                                    name="periode_pemeliharaan">
                                <option value="">Pilih Periode</option>
                                <option value="3" {{ old('periode_pemeliharaan', $assetSdm->periode_pemeliharaan) == '3' ? 'selected' : '' }}>3 Bulan</option>
                                <option value="6" {{ old('periode_pemeliharaan', $assetSdm->periode_pemeliharaan) == '6' ? 'selected' : '' }}>6 Bulan</option>
                                <option value="12" {{ old('periode_pemeliharaan', $assetSdm->periode_pemeliharaan) == '12' ? 'selected' : '' }}>12 Bulan</option>
                            </select>
                            @error('periode_pemeliharaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="lokasi_id" class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <select class="form-select @error('lokasi_id') is-invalid @enderror" 
                                    id="lokasi_id" 
                                    name="lokasi_id" 
                                    required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($lokasi as $l)
                                    <option value="{{ $l->id }}" {{ old('lokasi_id', $assetSdm->lokasi_id) == $l->id ? 'selected' : '' }}>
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

                <!-- Display current status (read-only) -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <strong>Status Saat Ini:</strong> 
                            <span class="badge 
                                @if($assetSdm->status == 'aktif') bg-success
                                @elseif($assetSdm->status == 'pending') bg-warning
                                @elseif($assetSdm->status == 'ditolak') bg-danger
                                @elseif($assetSdm->status == 'pemeliharaan') bg-info
                                @elseif($assetSdm->status == 'non_aktif') bg-secondary
                                @else bg-dark
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $assetSdm->status)) }}
                            </span>
                            <small class="d-block mt-2">
                                <em>Status tidak dapat diubah melalui form edit. Gunakan tombol action yang sesuai untuk mengubah status.</em>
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
                                   value="{{ old('nip', $assetSdm->assetSdm->nip ?? '') }}" 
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
                                   value="{{ old('jabatan', $assetSdm->assetSdm->jabatan ?? '') }}" 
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
                                <option value="">Pilih Unit Kerja</option>
                                @foreach($unitKerjas as $uk)
                                    <option value="{{ $uk->id }}" {{ old('unit_kerja_id', $assetSdm->assetSdm->unit_kerja_id ?? '') == $uk->id ? 'selected' : '' }}>
                                        {{ $uk->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unit_kerja_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="sdm_parent_id" class="form-label">SDM Parent</label>
                            <select class="form-select @error('sdm_parent_id') is-invalid @enderror" 
                                    id="sdm_parent_id" 
                                    name="sdm_parent_id">
                                <option value="">Tidak ada parent</option>
                                @foreach($assetSdms as $sdm)
                                    <option value="{{ $sdm->id }}" {{ old('sdm_parent_id', $assetSdm->assetSdm->sdm_parent_id ?? '') == $sdm->id ? 'selected' : '' }}>
                                        {{ $sdm->asset->nama_asset ?? 'Asset #' . $sdm->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sdm_parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pilih jika SDM ini berada di bawah SDM lain</small>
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
                                      placeholder="Masukkan catatan tambahan">{{ old('catatan', $assetSdm->assetSdm->catatan ?? '') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i>Update Asset SDM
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
    
    // Lokasi data from backend
    const lokasiData = @json($lokasi);
    const currentLokasiId = '{{ old('lokasi_id', $assetSdm->lokasi_id) }}';
    
    // Initialize Choices.js for select elements
    const selects = document.querySelectorAll('select');
    selects.forEach(select => {
        new Choices(select, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
        });
    });

    // Function to show map for selected location
    function showMapForLocation(lokasiId) {
        const mapContainer = document.getElementById('mapContainer');
        const mapDiv = document.getElementById('map');
        
        if (!lokasiId) {
            // Hide map if no location selected
            mapContainer.style.display = 'none';
            if (map) {
                map.remove();
                map = null;
            }
            return;
        }
        
        // Find selected location data
        const selectedLokasi = lokasiData.find(l => l.id == lokasiId);
        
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
    }
    
    // Show map for current location on page load
    if (currentLokasiId) {
        showMapForLocation(currentLokasiId);
    }

    // Handle location selection and show map
    const lokasiSelect = document.getElementById('lokasi_id');
    lokasiSelect.addEventListener('change', function() {
        showMapForLocation(this.value);
    });

    // Form submission with loading state
    const form = document.getElementById('editAssetSdmForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
    });
});
</script>
@endpush
