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
                            <small class="text-muted">
                                Belum ada lokasi yang sesuai? 
                                <a href="{{ route('lokasi.create') }}" target="_blank" class="badge bg-primary text-decoration-none">
                                    <i class="ri-add-line"></i> Tambah Lokasi Baru
                                </a>
                            </small>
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

                <hr class="my-4">
                <h6 class="mb-3 text-primary">Informasi Detail Barang</h6>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                            <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                    id="dinas_id" 
                                    name="dinas_id"
                                    {{ in_array($userRole ?? '', ['admin dinas', 'opd']) ? 'disabled' : '' }}
                                    required>
                                <option value="">Pilih Dinas</option>
                                @foreach($dinas as $d)
                                    <option value="{{ $d->id }}" 
                                        {{ old('dinas_id', (in_array($userRole ?? '', ['admin dinas', 'opd']) && isset(auth()->user()->dinas_id)) ? auth()->user()->dinas_id : '') == $d->id ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @if(in_array($userRole ?? '', ['admin dinas', 'opd']))
                                <input type="hidden" name="dinas_id" value="{{ auth()->user()->dinas_id ?? old('dinas_id') }}">
                            @endif
                            <small class="text-muted">
                                @if(in_array($userRole ?? '', ['admin dinas', 'opd']))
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
                            <label for="unit_kerja_id" class="form-label">Unit Kerja <span class="text-danger">*</span></label>
                            <select class="form-select @error('unit_kerja_id') is-invalid @enderror" 
                                    id="unit_kerja_id" 
                                    name="unit_kerja_id"
                                    required>
                                <option value="">Pilih dinas terlebih dahulu</option>
                            </select>
                            <small class="text-muted">Unit kerja akan difilter berdasarkan dinas yang dipilih</small>
                            @error('unit_kerja_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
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
                            <small class="text-muted">Opsional - Pilih dari daftar atau ketik nama baru</small>
                            @error('penanggung_jawab')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('penanggung_jawab_manual')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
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
                            <small class="text-muted">
                                Belum ada vendor yang sesuai? 
                                <a href="{{ route('vendor.create') }}" target="_blank" class="badge bg-primary text-decoration-none">
                                    <i class="ri-add-line"></i> Tambah Vendor Baru
                                </a>
                            </small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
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
                            <small class="text-muted">Tanggal pemeliharaan akan otomatis diset saat asset dibuat + periode ini</small>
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

                <hr class="my-4">
                <h6 class="mb-3 text-primary">
                    <i class="ri-shield-check-line me-2"></i>Penilaian Risiko SPBE
                </h6>
                <div class="alert alert-info">
                    <i class="ri-information-line me-2"></i>
                    <small>Penilaian risiko sesuai PermenPANRB No. 5/2020 untuk mengidentifikasi dan mengelola risiko asset TI.</small>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="area_dampak_id" class="form-label">Area Dampak</label>
                            <select class="form-select @error('area_dampak_id') is-invalid @enderror" 
                                    id="area_dampak_id" 
                                    name="area_dampak_id">
                                <option value="">Pilih Area Dampak</option>
                                @foreach($areaDampak as $area)
                                <option value="{{ $area->id }}" {{ old('area_dampak_id') == $area->id ? 'selected' : '' }}>
                                    {{ $area->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('area_dampak_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Area yang akan terdampak jika terjadi risiko</small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="level_kemungkinan_id" class="form-label">Level Kemungkinan</label>
                            <select class="form-select @error('level_kemungkinan_id') is-invalid @enderror" 
                                    id="level_kemungkinan_id" 
                                    name="level_kemungkinan_id">
                                <option value="">Pilih Level Kemungkinan</option>
                                @foreach($levelPossibility as $level)
                                <option value="{{ $level->id }}" 
                                        data-value="{{ $level->value }}"
                                        {{ old('level_kemungkinan_id') == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }} ({{ $level->value }})
                                </option>
                                @endforeach
                            </select>
                            @error('level_kemungkinan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Seberapa sering risiko dapat terjadi</small>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="level_dampak_id" class="form-label">Level Dampak</label>
                            <select class="form-select @error('level_dampak_id') is-invalid @enderror" 
                                    id="level_dampak_id" 
                                    name="level_dampak_id">
                                <option value="">Pilih Level Dampak</option>
                                @foreach($levelImpact as $level)
                                <option value="{{ $level->id }}" 
                                        data-value="{{ $level->value }}"
                                        {{ old('level_dampak_id') == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }} ({{ $level->value }})
                                </option>
                                @endforeach
                            </select>
                            @error('level_dampak_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Seberapa besar dampak jika risiko terjadi</small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Besaran Risiko (Otomatis)</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       id="besaran_risiko_display" 
                                       readonly 
                                       placeholder="Akan dihitung otomatis">
                                <span class="input-group-text" id="kategori_risiko_badge">
                                    <span class="badge bg-secondary">Belum dinilai</span>
                                </span>
                            </div>
                            <small class="text-muted">Hasil perkalian kemungkinan × dampak</small>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="identifikasi_risiko" class="form-label">Identifikasi Risiko</label>
                            <textarea class="form-control @error('identifikasi_risiko') is-invalid @enderror" 
                                      id="identifikasi_risiko" 
                                      name="identifikasi_risiko" 
                                      rows="2" 
                                      placeholder="Jelaskan potensi risiko yang mungkin terjadi">{{ old('identifikasi_risiko') }}</textarea>
                            @error('identifikasi_risiko')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="mitigasi_risiko" class="form-label">Rencana Mitigasi</label>
                            <textarea class="form-control @error('mitigasi_risiko') is-invalid @enderror" 
                                      id="mitigasi_risiko" 
                                      name="mitigasi_risiko" 
                                      rows="2" 
                                      placeholder="Jelaskan langkah-langkah pencegahan dan penanganan risiko">{{ old('mitigasi_risiko') }}</textarea>
                            @error('mitigasi_risiko')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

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
    
    // Pastikan variabel $unitKerjas dan $userRole tersedia dari controller
    const unitKerjaData = @json($unitKerjas);
    const userRole = '{{ $userRole ?? "" }}';
    
    // --- Fungsi Peta ---
    function initMap(lat = -7.316350, lng = 112.725322) {
        if (map) {
            map.remove();
        }
        map = L.map('map').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        marker = L.marker([lat, lng], { draggable: false }).addTo(map);
        marker.bindPopup('<b>Lokasi Asset</b>').openPopup();
    }
    
    initMap();
    
    const selects = document.querySelectorAll('select:not([disabled])');
    const dinasSelectElement = document.getElementById('dinas_id');
    const unitKerjaSelectElement = document.getElementById('unit_kerja_id');
    const penanggungJawabSelectElement = document.getElementById('penanggung_jawab');
    const pjManualInput = document.getElementById('penanggung_jawab_manual');

    // Ambil referensi helper text dan hidden input dinas
    const dinasHelperText = dinasSelectElement.nextElementSibling.tagName === 'SMALL' ? dinasSelectElement.nextElementSibling : null;
    let dinasHiddenInput = null;
    let nextSibling = dinasSelectElement.nextElementSibling;
    while(nextSibling) {
        if (nextSibling.tagName === 'INPUT' && nextSibling.type === 'hidden' && nextSibling.name === 'dinas_id') {
            dinasHiddenInput = nextSibling;
            break;
        }
        nextSibling = nextSibling.nextElementSibling;
    }


    let lokasiChoiceInstance = null;
    let penanggungjawabChoiceInstance = null;
    let dinasChoiceInstance = null;
    let unitKerjaChoiceInstance = null;
    let initialUserChoices = []; // Menyimpan semua user/PJ awal untuk filtering
    
    // --- Inisialisasi Choices.js dan Logic ---
    
    selects.forEach(select => {
        if (select.disabled) return;
        
        // Logic untuk Penanggung Jawab (PJ)
        if (select.id === 'penanggung_jawab') {
            // 1. Kumpulkan data awal user (PJ)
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

            // 2. Inisialisasi Choices.js untuk PJ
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
            
            // 3. Logika Custom Search untuk mengizinkan input manual
            const searchInput = penanggungjawabChoiceInstance.input.element;
            let searchTimeout = null;

            select.addEventListener('search', function(event) {
                const searchValue = event.detail.value.trim();
                
                if (searchTimeout) clearTimeout(searchTimeout);
                if (searchValue === '') return;
                
                const finalSearchValue = searchInput.value.trim(); 

                searchTimeout = setTimeout(() => {
                    // Cek apakah ada pilihan yang sudah ada yang cocok
                    const foundExisting = initialUserChoices.some(choice => 
                        choice.label.toLowerCase().includes(finalSearchValue.toLowerCase())
                    );
                    
                    const customOptionValue = finalSearchValue;
                    
                    // Hapus pilihan custom sebelumnya dari Choices.js
                    penanggungjawabChoiceInstance.config.choices = penanggungjawabChoiceInstance.config.choices.filter(choice => 
                        !choice.customProperties || !choice.customProperties.isCustom
                    );

                    if (!foundExisting) {
                        // Tambahkan pilihan custom (teks yang diketik)
                        penanggungjawabChoiceInstance.setChoices([{
                            value: customOptionValue,
                            label: `Pilih: "${customOptionValue}"`,
                            selected: false,
                            disabled: false,
                            customProperties: { isCustom: true }
                        }], 'value', 'label', true); 
                    }
                }, 100); 
            }, false);

            searchInput.addEventListener('input', function() {
                const searchValue = this.value.trim();
                if (searchValue === '') {
                    setTimeout(() => {
                        // Reset Choices.js agar semua pilihan default (yang difilter oleh dinas saat ini) muncul kembali
                        updatePenanggungJawabOptions(dinasSelectElement.value); 
                        if (pjManualInput) {
                            pjManualInput.value = '';
                        }
                    }, 0); 
                }
            });
            
            // 4. Logika AddItem (Penanggung Jawab dipilih) - UTAMA LOGIKA DINAS OTOMATIS
            select.addEventListener('addItem', function(event) {
                const value = event.detail.value;
                const isNumeric = /^\d+$/.test(value);
                
                if (!isNumeric) {
                    // KASUS 1: Custom text entered (MANUAL INPUT)
                    if (pjManualInput) {
                        pjManualInput.value = value;
                    }
                    
                    // Reset Dinas dan Unit Kerja jika dinas tidak disabled
                    if (dinasSelectElement.disabled === false) {
                        if (dinasChoiceInstance) dinasChoiceInstance.setChoiceByValue('');
                        if (dinasHiddenInput) dinasHiddenInput.value = '';
                        if (dinasHelperText) dinasHelperText.textContent = 'Dikosongkan karena input manual';
                        
                        updateUnitKerjaOptions(''); 
                        updatePenanggungJawabOptions(''); // Reset filter PJ
                    }
                    
                } else {
                    // KASUS 2: User selected from existing options (NUMERIC ID)
                    if (pjManualInput) {
                        pjManualInput.value = '';
                    }
                    
                    const selectedChoiceData = initialUserChoices.find(choice => choice.value == value);

                    if (selectedChoiceData) {
                        const dinasId = selectedChoiceData.customProperties.dinasId;
                        
                        // Isi Dinas jika dinas tidak disabled
                        if (dinasId && dinasId !== '' && dinasChoiceInstance && dinasSelectElement.disabled === false) {
                            dinasChoiceInstance.setChoiceByValue(dinasId.toString());
                            
                            // Memicu event change agar Unit Kerja dan PJ terfilter ke dinas baru ini
                            dinasSelectElement.value = dinasId;
                            dinasSelectElement.dispatchEvent(new Event('change', { bubbles: true }));
                            
                            if (dinasHiddenInput) dinasHiddenInput.value = dinasId;
                            if (dinasHelperText) dinasHelperText.textContent = 'Otomatis terisi dari penanggung jawab';
                        } else if (dinasSelectElement.disabled) {
                            // Jika dinas disabled (admin dinas/opd), hanya pastikan PJ yang dipilih sesuai dengan dinas yang sudah fixed
                            // Jika tidak sesuai, ini adalah anomali, tapi kita biarkan karena dinas fixed.
                        } else {
                            // Reset Dinas jika tidak ditemukan dan dinas tidak dinonaktifkan
                            if (dinasChoiceInstance) dinasChoiceInstance.setChoiceByValue('');
                            if (dinasHiddenInput) dinasHiddenInput.value = '';
                            if (dinasHelperText) dinasHelperText.textContent = 'Dinas tidak ditemukan untuk penanggung jawab ini.';
                            updateUnitKerjaOptions('');
                            updatePenanggungJawabOptions('');
                        }
                    } 
                }
            }, false);
            
            // 5. Logika RemoveItem (Penanggung Jawab dihapus)
            select.addEventListener('removeItem', function(event) {
                const removedValue = event.detail.value;
                const isNumeric = /^\d+$/.test(removedValue);

                if (!isNumeric) {
                    if (pjManualInput) {
                        pjManualInput.value = '';
                    }
                }
                
                // PEMBERSIHAN DINAS DAN UNIT KERJA jika dinas tidak dinonaktifkan
                if (dinasSelectElement.disabled === false) {
                    // Kita tidak mereset dinas/unit kerja di sini karena mungkin user ingin memilih PJ lain di dinas yang sama.
                    // Cukup panggil ulang filter PJ
                }
                
                // Panggil update filter PJ berdasarkan dinas yang saat ini terpilih
                updatePenanggungJawabOptions(dinasSelectElement.value);
            }, false);
            
            return; 
        }
        
        // Logic untuk Lokasi (Map)
        if (select.id === 'lokasi_id') {
            const choiceInstance = new Choices(select, {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                shouldSort: false,
                placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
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
            
            return;
        }

        // Logic untuk Unit Kerja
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

        // Default Choices initialization for other selects
        const choiceInstance = new Choices(select, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            shouldSort: false,
            placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
        });

        // Store dinas choice instance for later use
        if (select.id === 'dinas_id') {
            dinasChoiceInstance = choiceInstance;
        }
    });

    // --- Logika Filter Unit Kerja dan Penanggung Jawab saat Dinas Berubah ---
    
    // Nonaktifkan dinas untuk peran tertentu
    if (dinasSelectElement && dinasChoiceInstance) {
        if (['admin dinas', 'opd'].includes(userRole)) {
            dinasChoiceInstance.disable();
        }
    }

    // Listener utama untuk perubahan Dinas
    if (dinasSelectElement) {
        dinasSelectElement.addEventListener('change', function() {
            const dinasId = this.value;
            
            // 1. Update Unit Kerja
            updateUnitKerjaOptions(dinasId);
            
            // 2. Update Penanggung Jawab
            updatePenanggungJawabOptions(dinasId);
            
            // 3. Reset Penanggung Jawab yang sudah dipilih jika tidak cocok dengan dinas baru
            if (penanggungJawabSelectElement.value) {
                const currentPJValue = penanggungJawabSelectElement.value;
                const isNumeric = /^\d+$/.test(currentPJValue);
                
                if (isNumeric) {
                    const currentPJ = initialUserChoices.find(choice => choice.value == currentPJValue);
                    
                    // Jika PJ saat ini dari daftar dan dinasId-nya tidak cocok
                    if (currentPJ && currentPJ.customProperties.dinasId != dinasId) {
                        if (penanggungjawabChoiceInstance) {
                            penanggungjawabChoiceInstance.removeActiveItems();
                        }
                    }
                } else {
                    // PJ adalah input manual, biarkan, tapi kosongkan hidden field PJ manual agar validasi server jalan
                    if (pjManualInput) pjManualInput.value = '';
                }
            }

        });
        
        // Pemanggilan awal
        setTimeout(() => {
            if (dinasSelectElement.value) {
                updateUnitKerjaOptions(dinasSelectElement.value);
                updatePenanggungJawabOptions(dinasSelectElement.value);
            } else {
                updateUnitKerjaOptions(''); 
                updatePenanggungJawabOptions('');
            }
        }, 100);
    }

    /**
     * Memperbarui opsi Unit Kerja berdasarkan Dinas yang dipilih.
     */
    function updateUnitKerjaOptions(dinasId) {
        if (!unitKerjaChoiceInstance) return;

        if (!dinasId || dinasId === '') {
            unitKerjaChoiceInstance.clearStore();
            unitKerjaChoiceInstance.setChoices([
                { value: '', label: 'Pilih dinas terlebih dahulu', selected: true, disabled: true }
            ], 'value', 'label', true);
            return;
        }
        
        const filteredUnitKerja = unitKerjaData.filter(uk => uk.dinas_id == dinasId);
        const currentValue = unitKerjaSelectElement.value;
        
        unitKerjaChoiceInstance.clearStore();
        unitKerjaChoiceInstance.setChoices([
            { value: '', label: 'Pilih Unit Kerja', selected: true, disabled: false },
            ...filteredUnitKerja.map(uk => ({
                value: uk.id,
                label: uk.name || uk.nama,
                selected: false
            }))
        ], 'value', 'label', true);
        
        if (currentValue && filteredUnitKerja.some(uk => uk.id == currentValue)) {
            unitKerjaChoiceInstance.setChoiceByValue(currentValue.toString());
        } else {
             unitKerjaChoiceInstance.setChoiceByValue('');
        }
    }
    
    /**
     * Memperbarui opsi Penanggung Jawab berdasarkan Dinas yang dipilih.
     */
    function updatePenanggungJawabOptions(dinasId) {
        if (!penanggungjawabChoiceInstance) return;
        
        // 1. Filter pilihan user berdasarkan dinasId
        const filteredUserChoices = initialUserChoices.filter(choice => 
            // Tampilkan semua jika dinasId kosong, atau tampilkan yang dinasId-nya cocok
            !dinasId || dinasId === '' || choice.customProperties.dinasId == dinasId
        );
        
        // Tambahkan placeholder kembali
        const choices = [{ 
            value: '', 
            label: 'Pilih atau ketik nama penanggung jawab', 
            selected: true, 
            disabled: dinasId === '' 
        }, ...filteredUserChoices];
        
        // 2. Set Choices baru
        penanggungjawabChoiceInstance.clearStore();
        penanggungjawabChoiceInstance.setChoices(choices, 'value', 'label', true);
        
        // 3. Jika dinasId kosong, disable field PJ
        if (!dinasId || dinasId === '') {
            penanggungjawabChoiceInstance.disable();
        } else {
            penanggungjawabChoiceInstance.enable();
        }
    }
    
    // --- Logika Nilai Perolehan ---
    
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

    // --- Logika Validasi File ---
    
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

    // --- Logika Perhitungan Risiko ---
    
    const levelKemungkinanSelect = document.getElementById('level_kemungkinan_id');
    const levelDampakSelect = document.getElementById('level_dampak_id');
    const besaranRisikoDisplay = document.getElementById('besaran_risiko_display');
    const kategoriRisikoBadge = document.getElementById('kategori_risiko_badge');
    
    function calculateRisk() {
        if (!levelKemungkinanSelect || !levelDampakSelect) return;
        
        const kemungkinanOption = levelKemungkinanSelect.options[levelKemungkinanSelect.selectedIndex];
        const dampakOption = levelDampakSelect.options[levelDampakSelect.selectedIndex];
        
        if (!kemungkinanOption || !dampakOption || !kemungkinanOption.value || !dampakOption.value) {
            besaranRisikoDisplay.value = '';
            kategoriRisikoBadge.innerHTML = '<span class="badge bg-secondary">Belum dinilai</span>';
            return;
        }
        
        const nilaiKemungkinan = parseInt(kemungkinanOption.getAttribute('data-value') || 0);
        const nilaiDampak = parseInt(dampakOption.getAttribute('data-value') || 0);
        const besaranRisiko = nilaiKemungkinan * nilaiDampak;
        
        besaranRisikoDisplay.value = besaranRisiko;
        
        // Tentukan kategori risiko berdasarkan skor
        let kategori = 'Belum dinilai';
        let badgeClass = 'bg-secondary';
        
        if (besaranRisiko >= 1 && besaranRisiko <= 4) {
            kategori = 'Rendah';
            badgeClass = 'bg-success';
        } else if (besaranRisiko >= 5 && besaranRisiko <= 9) {
            kategori = 'Sedang';
            badgeClass = 'bg-warning';
        } else if (besaranRisiko >= 10 && besaranRisiko <= 16) {
            kategori = 'Tinggi';
            badgeClass = 'bg-danger';
        } else if (besaranRisiko >= 17) {
            kategori = 'Sangat Tinggi';
            badgeClass = 'bg-dark';
        }
        
        kategoriRisikoBadge.innerHTML = `<span class="badge ${badgeClass}">${kategori}</span>`;
    }
    
    if (levelKemungkinanSelect) {
        levelKemungkinanSelect.addEventListener('change', calculateRisk);
    }
    if (levelDampakSelect) {
        levelDampakSelect.addEventListener('change', calculateRisk);
    }
    
    calculateRisk(); 

    // --- Logika Submit Form ---
    const form = document.getElementById('createAssetBarangForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
    });
});
</script>
@endpush