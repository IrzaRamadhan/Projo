@extends('partials.layouts.master')

@section('title', 'Tambah Lokasi | Arise Digital App')
@section('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        .leaflet-container {
            border: 1px solid #ddd;
        }
        #btnUseMyLocation {
            transition: all 0.3s ease;
        }
        #btnUseMyLocation:hover {
            transform: scale(1.05);
        }
    </style>
@endsection
@section('title-sub', 'Lokasi Management')
@section('pagetitle', 'Tambah Lokasi Baru')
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
                    <h6 class="mb-0">Tambah Lokasi Baru</h6>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="formTambahLokasi" method="POST" action="{{ route('lokasi.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_lokasi" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama_lokasi" name="nama" value="{{ old('nama') }}" 
                                       required placeholder="Contoh: Kantor Pusat">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat_lokasi" class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                          id="alamat_lokasi" name="alamat" rows="3" required 
                                          placeholder="Masukkan alamat lengkap">{{ old('alamat', 'Gedung Teknik Informatika A10 Universitas Negeri Surabaya') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="latitude_lokasi" class="form-label">Latitude <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('latitude') is-invalid @enderror" 
                                       id="latitude_lokasi" name="latitude" value="{{ old('latitude', '-7.316350') }}" 
                                       required placeholder="-7.316350" step="any">
                                <small class="text-muted">Klik pada peta untuk set lokasi</small>
                                @error('latitude')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="longitude_lokasi" class="form-label">Longitude <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('longitude') is-invalid @enderror" 
                                       id="longitude_lokasi" name="longitude" value="{{ old('longitude', '112.725322') }}" 
                                       required placeholder="112.725322" step="any">
                                <small class="text-muted">Klik pada peta untuk set lokasi</small>
                                @error('longitude')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Peta Lokasi</label>
                        <div class="d-flex gap-2 mb-2">
                            <button type="button" class="btn btn-sm btn-success" id="btnUseMyLocation">
                                <i class="bi bi-geo-alt-fill me-1"></i>Gunakan Lokasi Saya
                            </button>
                            <small class="text-muted align-self-center">atau klik pada peta untuk menentukan lokasi</small>
                        </div>
                        <div id="map" style="height: 500px; border-radius: 8px;"></div>
                    </div>

                    <div class="mb-4">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchMap" placeholder="Cari alamat... (contoh: Universitas Negeri Surabaya)">
                            <button class="btn btn-outline-secondary" type="button" id="btnSearchMap">
                                <i class="bi bi-search"></i> Cari Lokasi
                            </button>
                        </div>
                    </div>  

                    <div class="col-md-12 d-flex justify-content-end mt-8">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="btnSimpan">
                                <i class="bi bi-save me-1"></i>Simpan Lokasi
                            </button>
                            <a href="javascript:history.back()" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </main>

@endsection

@section('js')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let map;
            let marker;

            // Initialize Leaflet Map
            function initMap() {
                // Default coordinates (Gedung Teknik Informatika A10 Unesa)
                const defaultLat = {{ old('latitude', '-7.316350') }};
                const defaultLng = {{ old('longitude', '112.725322') }};

                map = L.map('map').setView([defaultLat, defaultLng], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                // Add click event to map
                map.on('click', function(e) {
                    const lat = e.latlng.lat;
                    const lng = e.latlng.lng;
                    
                    setMapMarker(lat, lng);
                    document.getElementById('latitude_lokasi').value = lat.toFixed(6);
                    document.getElementById('longitude_lokasi').value = lng.toFixed(6);
                });

                // Set initial marker if there are old values
                @if(old('latitude') && old('longitude'))
                    setMapMarker({{ old('latitude') }}, {{ old('longitude') }});
                @endif
            }

            // Set marker on map
            function setMapMarker(lat, lng) {
                if (marker) {
                    map.removeLayer(marker);
                }
                
                marker = L.marker([lat, lng]).addTo(map);
                map.setView([lat, lng], 15);
            }

            // Get user's current location using Geolocation API
            document.getElementById('btnUseMyLocation').addEventListener('click', function() {
                const btn = this;
                
                if (!navigator.geolocation) {
                    alert('Geolocation tidak didukung oleh browser Anda.');
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Mendapatkan lokasi...';

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        // Set marker and update inputs
                        setMapMarker(lat, lng);
                        document.getElementById('latitude_lokasi').value = lat.toFixed(6);
                        document.getElementById('longitude_lokasi').value = lng.toFixed(6);
                        
                        // Get address using reverse geocoding
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.display_name) {
                                    document.getElementById('alamat_lokasi').value = data.display_name;
                                }
                            })
                            .catch(error => {
                                console.error('Error getting address:', error);
                            });
                        
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-geo-alt-fill me-1"></i>Gunakan Lokasi Saya';
                    },
                    function(error) {
                        let errorMessage = 'Tidak dapat mengakses lokasi Anda.';
                        
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = 'Anda menolak permintaan akses lokasi. Silakan aktifkan izin lokasi di browser Anda.';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = 'Informasi lokasi tidak tersedia.';
                                break;
                            case error.TIMEOUT:
                                errorMessage = 'Permintaan lokasi timeout.';
                                break;
                        }
                        
                        alert(errorMessage);
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-geo-alt-fill me-1"></i>Gunakan Lokasi Saya';
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            });

            // Search location on map
            document.getElementById('btnSearchMap').addEventListener('click', function() {
                const query = document.getElementById('searchMap').value;
                if (!query) {
                    alert('Masukkan alamat untuk dicari');
                    return;
                }

                const btn = this;
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mencari...';

                // Using Nominatim API for geocoding
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            const lat = parseFloat(data[0].lat);
                            const lng = parseFloat(data[0].lon);
                            
                            setMapMarker(lat, lng);
                            document.getElementById('latitude_lokasi').value = lat.toFixed(6);
                            document.getElementById('longitude_lokasi').value = lng.toFixed(6);
                            document.getElementById('alamat_lokasi').value = data[0].display_name;
                        } else {
                            alert('Lokasi tidak ditemukan. Coba gunakan kata kunci yang lebih spesifik.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mencari lokasi');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-search"></i> Cari Lokasi';
                    });
            });

            // Allow search on Enter key
            document.getElementById('searchMap').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('btnSearchMap').click();
                }
            });

            // Initialize map
            initMap();

            // Form submission with loading state
            const form = document.getElementById('formTambahLokasi');
            const submitBtn = document.getElementById('btnSimpan');
            
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
            });
        });
    </script>
@endsection
