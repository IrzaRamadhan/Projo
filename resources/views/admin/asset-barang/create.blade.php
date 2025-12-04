@extends('partials.layouts.master')

@section('title', 'Create Asset Barang | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Tambah Asset Barang')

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

        #modalMap {
            height: 350px;
            z-index: 1;
        }

        /* Fix modal z-index issues with Leaflet */
        .modal {
            z-index: 1050;
        }

        .modal-backdrop {
            z-index: 1040;
        }

        /* Make modal map clickable */
        #modalMap .leaflet-container {
            cursor: crosshair;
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
                <form id="createAssetBarangForm" method="POST" action="{{ route('asset-barang.store') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <h6 class="mb-3 text-primary">Informasi Dasar Asset</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nama_asset" class="form-label">Nama Asset <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_asset') is-invalid @enderror"
                                    id="nama_asset" name="nama_asset" value="{{ old('nama_asset') }}"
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
                                    id="kode_bmd" name="kode_bmd" value="{{ old('kode_bmd') }}"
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
                                    id="nomor_seri" name="nomor_seri" value="{{ old('nomor_seri') }}"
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
                                    <option value="ti" {{ old('kategori') == 'ti' ? 'selected' : '' }}>TI</option>
                                    <option value="non-ti" {{ old('kategori') == 'non-ti' ? 'selected' : '' }}>Non-TI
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
                                            {{ old('sub_kategori_id') == $subKat->id ? 'selected' : '' }}>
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
                                <select class="form-select @error('lokasi_id') is-invalid @enderror" id="lokasi_id"
                                    name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach ($lokasi as $l)
                                        <option value="{{ $l->id }}" data-lat="{{ $l->latitude }}"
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
                                    <button type="button" class="badge bg-primary text-decoration-none border-0"
                                        data-bs-toggle="modal" data-bs-target="#modalTambahLokasi">
                                        <i class="ri-add-line"></i> Tambah Lokasi Baru
                                    </button>
                                </small>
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
                                                data-dinas-id="{{ $user->dinas_id ?? '' }}"
                                                data-unit-kerja-id="{{ $user->unit_kerja_id ?? '' }}" data-type="user"
                                                {{ old('penanggung_jawab') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                <input type="hidden" name="penanggung_jawab_manual" id="penanggung_jawab_manual"
                                    value="{{ old('penanggung_jawab_manual') }}">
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
                                        <option value="{{ $d->id }}"
                                            {{ old('dinas_id', in_array($userRole ?? '', ['admin dinas', 'opd']) && auth()->user()->dinas_id ? auth()->user()->dinas_id : '') == $d->id ? 'selected' : '' }}>
                                            {{ $d->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @if (in_array($userRole ?? '', ['admin dinas', 'opd']))
                                    <input type="hidden" name="dinas_id"
                                        value="{{ auth()->user()->dinas_id ?? old('dinas_id') }}">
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
                                <label for="unit_kerja_id" class="form-label">Unit Kerja <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror"
                                    id="unit_kerja_id" name="unit_kerja_id" required>
                                    <option value="">Pilih dinas terlebih dahulu</option>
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
                                            {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Belum ada vendor yang sesuai?
                                    <button type="button" class="badge bg-primary text-decoration-none border-0"
                                        data-bs-toggle="modal" data-bs-target="#modalTambahVendor">
                                        <i class="ri-add-line"></i> Tambah Vendor Baru
                                    </button>
                                </small>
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
                                    <option value="3" {{ old('periode_pemeliharaan') == '3' ? 'selected' : '' }}>3
                                        Bulan</option>
                                    <option value="6" {{ old('periode_pemeliharaan') == '6' ? 'selected' : '' }}>6
                                        Bulan</option>
                                    <option value="12" {{ old('periode_pemeliharaan') == '12' ? 'selected' : '' }}>12
                                        Bulan</option>
                                </select>
                                <small class="text-muted">Tanggal pemeliharaan akan otomatis diset saat asset dibuat +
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
                                        value="{{ old('nilai_perolehan', 0) }}">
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
                                    value="{{ old('tanggal_perolehan') }}" max="{{ date('Y-m-d') }}">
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
                                <input type="file" class="form-control @error('lampiran_file') is-invalid @enderror"
                                    id="lampiran_file" name="lampiran_file" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Format: PDF, JPG, PNG (Max: 5MB)</small>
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
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                    rows="3" placeholder="Masukkan keterangan tambahan">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Identifikasi Risiko Section --}}
                    <h6 class="mb-3 text-primary">
                        <i class="ri-shield-check-line me-2"></i>Identifikasi Risiko
                    </h6>
                    <div class="alert alert-info">
                        <i class="ri-information-line me-2"></i>
                        <small>Identifikasi risiko yang mungkin terjadi pada asset ini, baik risiko positif (peluang) maupun
                            risiko negatif (ancaman).</small>
                    </div>

                    <div id="risks-container">
                        <div class="risk-item border rounded p-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                                        <select class="form-select" name="risk_assessments[0][jenis]" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="negatif">Negatif (Ancaman)</option>
                                            <option value="positif">Positif (Peluang)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori Risiko <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" name="risk_assessments[0][kategori_risiko_id]"
                                            required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($kategoriRisiko as $kategori)
                                                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kejadian <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="risk_assessments[0][kejadian]" rows="3"
                                    placeholder="Jelaskan potensi risiko yang mungkin terjadi..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Penyebab <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="risk_assessments[0][penyebab]" rows="3"
                                    placeholder="Jelaskan penyebab atau faktor pemicu risiko..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Area Dampak <span class="text-danger">*</span></label>
                                <select class="form-select" name="risk_assessments[0][area_dampak_id]" required>
                                    <option value="">-- Pilih Area Dampak --</option>
                                    @foreach ($areaDampak as $area)
                                        <option value="{{ $area->id }}">{{ $area->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Level Dampak <span class="text-danger">*</span></label>
                                    <select class="form-select level-dampak-select"
                                        name="risk_assessments[0][level_dampak_id]" required data-risk-index="0">
                                        <option value="">-- Pilih Level Dampak --</option>
                                        @foreach ($levelDampak as $dampak)
                                            <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}">
                                                {{ $dampak->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Level Kemungkinan <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control level-kemungkinan-input"
                                        name="risk_assessments[0][level_kemungkinan_id]" required readonly value="1"
                                        data-risk-index="0">
                                    <small class="text-muted">Default: 1 (Asset Baru)</small>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Besaran Risiko<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control besaran-input"
                                        name="risk_assessments[0][besaran]" required readonly value="0"
                                        data-risk-index="0">
                                    <small class="text-muted">Otomatis dihitung</small>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Klasifikasi Risiko <span
                                            class="text-danger">*</span></label>
                                    <div class="d-flex align-items-center" style="height: 38px;">
                                        <span class="badge klasifikasi-badge" data-risk-index="0"
                                            style="font-size: 0.875rem; padding: 0.5rem 1rem; background-color: #6c757d;">
                                            Belum Dihitung
                                        </span>
                                    </div>
                                    <input type="hidden" class="klasifikasi-input"
                                        name="risk_assessments[0][klasifikasi]" value="" data-risk-index="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addRisk()">
                        <i class="ri-add-line me-1"></i>Tambah Risiko
                    </button> --}}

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

    <!-- Modal Tambah Lokasi -->
    <div class="modal fade" id="modalTambahLokasi" tabindex="-1" aria-labelledby="modalTambahLokasiLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahLokasiLabel">
                        <i class="ri-map-pin-line me-2"></i>Tambah Lokasi Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formTambahLokasi">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            <small>Lokasi yang ditambahkan akan langsung tersedia di dropdown tanpa reload halaman.</small>
                        </div>

                        <div class="mb-3">
                            <label for="modal_lokasi_nama" class="form-label">Nama Lokasi <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="modal_lokasi_nama" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="modal_lokasi_alamat" class="form-label">Alamat <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="modal_lokasi_alamat" name="alamat" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Peta Lokasi</label>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btnUseMyLocation">
                                    <i class="ri-map-pin-user-line me-1"></i>Gunakan Lokasi Saya
                                </button>
                            </div>
                            <small class="text-muted d-block mb-2">Klik pada peta untuk menentukan lokasi, atau drag marker
                                untuk mengubah posisi</small>
                            <div id="modalMap" style="height: 350px; border-radius: 8px; border: 1px solid #ddd;"></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modal_lokasi_latitude" class="form-label">Latitude</label>
                                    <input type="text" class="form-control" id="modal_lokasi_latitude"
                                        name="latitude" placeholder="-7.316350" readonly>
                                    <small class="text-muted">Klik pada peta untuk mengisi</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modal_lokasi_longitude" class="form-label">Longitude</label>
                                    <input type="text" class="form-control" id="modal_lokasi_longitude"
                                        name="longitude" placeholder="112.725322" readonly>
                                    <small class="text-muted">Klik pada peta untuk mengisi</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="modal_lokasi_keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="modal_lokasi_keterangan" name="keterangan" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanLokasi">
                            <i class="ri-save-line me-1"></i>Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Vendor -->
    <div class="modal fade" id="modalTambahVendor" tabindex="-1" aria-labelledby="modalTambahVendorLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahVendorLabel">
                        <i class="ri-store-2-line me-2"></i>Tambah Vendor Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formTambahVendor">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            <small>Vendor yang ditambahkan akan langsung tersedia di dropdown tanpa reload halaman.</small>
                        </div>

                        <div class="mb-3">
                            <label for="modal_vendor_nama" class="form-label">Nama Vendor <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="modal_vendor_nama" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="modal_vendor_kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control" id="modal_vendor_kontak" name="kontak"
                                placeholder="Nomor telepon atau email">
                        </div>

                        <div class="mb-3">
                            <label for="modal_vendor_alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="modal_vendor_alamat" name="alamat" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="modal_vendor_keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="modal_vendor_keterangan" name="keterangan" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="ri-close-line me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanVendor">
                            <i class="ri-save-line me-1"></i>Simpan Vendor
                        </button>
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

            // Pastikan variabel $unitKerjas dan $userRole tersedia dari controller
            const unitKerjaData = @json($unitKerjas);
            const userRole = '{{ $userRole ?? '' }}';
            // current user's unit_kerja_id (used to derive dinas for OPD role filtering)
            const currentUserUnitKerjaId = '{{ auth()->user()->unit_kerja_id ?? '' }}';

            // initial data logged only when needed (removed verbose logs)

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
                marker = L.marker([lat, lng], {
                    draggable: false
                }).addTo(map);
                marker.bindPopup('<b>Lokasi Asset</b>').openPopup();
            }

            initMap();

            const selects = document.querySelectorAll('select:not([disabled])');
            const dinasSelectElement = document.getElementById('dinas_id');
            const unitKerjaSelectElement = document.getElementById('unit_kerja_id');
            const penanggungJawabSelectElement = document.getElementById('penanggung_jawab');
            const pjManualInput = document.getElementById('penanggung_jawab_manual');

            // Instrumentation: wrap dinas select setter to trace who clears the value
            if (dinasSelectElement) {
                try {
                    const protoDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
                    if (protoDesc && typeof protoDesc.set === 'function') {
                        const originalSetter = protoDesc.set;
                        Object.defineProperty(dinasSelectElement, 'value', {
                            configurable: true,
                            enumerable: true,
                            get: protoDesc.get,
                            set: function(v) {
                                try {
                                    if (v === '' || v === null) {
                                        console.warn(
                                            'TRACE: dinasSelectElement.value being set to empty');
                                        console.trace();
                                    } else {
                                        // instrumented trace removed
                                    }
                                } catch (e) {
                                    // instrumentation error ignored
                                }
                                return originalSetter.call(this, v);
                            }
                        });
                    }
                } catch (e) {
                    // Could not instrument dinas select (silent)
                }
            }

            // Ambil referensi helper text dan hidden input dinas
            const dinasHelperText = dinasSelectElement.nextElementSibling.tagName === 'SMALL' ? dinasSelectElement
                .nextElementSibling : null;
            let dinasHiddenInput = null;
            let nextSibling = dinasSelectElement.nextElementSibling;
            while (nextSibling) {
                if (nextSibling.tagName === 'INPUT' && nextSibling.type === 'hidden' && nextSibling.name ===
                    'dinas_id') {
                    dinasHiddenInput = nextSibling;
                    break;
                }
                nextSibling = nextSibling.nextElementSibling;
            }


            let lokasiChoiceInstance = null;
            let penanggungjawabChoiceInstance = null;
            let dinasChoiceInstance = null; // Tidak digunakan - Dinas pakai native select
            let unitKerjaChoiceInstance = null;
            let vendorChoiceInstance = null; // Instance untuk vendor select
            let initialUserChoices = []; // Menyimpan semua user/PJ awal untuk filtering
            let isUpdatingUnitKerja = false; // Flag untuk mencegah infinite loop di Unit Kerja
            let isUpdatingPenanggungJawab = false; // Flag untuk mencegah infinite loop di Penanggung Jawab
            let lastUnitKerjaUpdate = {
                id: null,
                time: 0
            };
            let lastUserDinasSelection = {
                id: null,
                time: 0
            };

            // TIDAK INISIALISASI Choices.js untuk Dinas - gunakan native select saja
            // Dinas tidak perlu search karena jumlah opsi terbatas

            // --- Inisialisasi Choices.js dan Logic ---

            selects.forEach(select => {
                if (select.disabled) return;

                // Skip Dinas karena sudah diinisialisasi di atas
                if (select.id === 'dinas_id') {
                    return;
                }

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
                                unitKerjaId: option.getAttribute('data-unit-kerja-id'),
                                type: option.getAttribute('data-type')
                            }
                        });
                    });

                    // If the logged-in user is an OPD role, filter PJ list to same dinas only.
                    if (userRole && userRole.toLowerCase() === 'opd') {
                        try {
                            let currentDinasId = null;
                            if (currentUserUnitKerjaId && unitKerjaData && Array.isArray(unitKerjaData)) {
                                const found = unitKerjaData.find(uk => uk.id == currentUserUnitKerjaId || uk
                                    .id == Number(currentUserUnitKerjaId));
                                if (found) currentDinasId = found.dinas_id != null ? found.dinas_id : null;
                            }

                            if (currentDinasId !== null) {
                                initialUserChoices = initialUserChoices.filter(choice => {
                                    const ukId = choice.customProperties && choice.customProperties
                                        .unitKerjaId ? choice.customProperties.unitKerjaId : null;
                                    if (!ukId) return false;
                                    const ukFound = unitKerjaData.find(uk => uk.id == ukId || uk
                                        .id == Number(ukId));
                                    return !!ukFound && (ukFound.dinas_id == currentDinasId ||
                                        ukFound.dinas_id == Number(currentDinasId));
                                });
                            } else {
                                // if we couldn't derive dinas for OPD user, show none (safer)
                                initialUserChoices = [];
                            }
                        } catch (e) {
                            console.warn('Failed to filter PJ list for OPD role', e);
                        }
                    }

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
                                choice.label.toLowerCase().includes(finalSearchValue
                                    .toLowerCase())
                            );

                            const customOptionValue = finalSearchValue;

                            // Hapus pilihan custom sebelumnya dari Choices.js
                            penanggungjawabChoiceInstance.config.choices =
                                penanggungjawabChoiceInstance.config.choices.filter(
                                    choice =>
                                    !choice.customProperties || !choice.customProperties
                                    .isCustom
                                );

                            if (!foundExisting) {
                                // Tambahkan pilihan custom (teks yang diketik)
                                penanggungjawabChoiceInstance.setChoices([{
                                    value: customOptionValue,
                                    label: `Pilih: "${customOptionValue}"`,
                                    selected: false,
                                    disabled: false,
                                    customProperties: {
                                        isCustom: true
                                    }
                                }], 'value', 'label', true);
                            }
                        }, 100);
                    }, false);

                    searchInput.addEventListener('input', function() {
                        const searchValue = this.value.trim();
                        if (searchValue === '') {
                            setTimeout(() => {
                                // Reset Choices.js agar semua pilihan default muncul kembali
                                updatePenanggungJawabOptions('');
                                if (pjManualInput) {
                                    pjManualInput.value = '';
                                }
                            }, 0);
                        }
                    });

                    // 4. Logika AddItem (Penanggung Jawab dipilih)
                    select.addEventListener('addItem', function(event) {
                        const value = event.detail.value;
                        const isNumeric = /^\d+$/.test(value);

                        // Debug: log selection event details for PJ
                        try {
                            // Log only penanggung_jawab and penanggung_jawab_manual for debugging
                            try {
                                console.log('PJ values:', {
                                    penanggung_jawab: penanggungJawabSelectElement ?
                                        penanggungJawabSelectElement.value : null,
                                    penanggung_jawab_manual: pjManualInput ? pjManualInput
                                        .value : null
                                });
                            } catch (e) {}
                        } catch (e) {
                            console.warn('PJ addItem logging failed', e);
                        }

                        if (!isNumeric) {
                            // Manual input: store in hidden manual input. Do NOT touch Dinas/UnitKerja here.
                            // remove any existing active token to avoid duplicate manual tokens
                            try {
                                if (penanggungjawabChoiceInstance &&
                                    typeof penanggungjawabChoiceInstance.removeActiveItems ===
                                    'function') {
                                    penanggungjawabChoiceInstance.removeActiveItems();
                                }
                            } catch (e) {
                                /* ignore */
                            }

                            if (pjManualInput) pjManualInput.value = value;

                            // Make sure the typed value appears as a selected token in Choices.js
                            try {
                                const customChoice = [{
                                    value: value,
                                    label: `Pilih: "${value}"`,
                                    disabled: false,
                                    customProperties: {
                                        isCustom: true
                                    }
                                }];

                                // Keep existing configured choices (if present)
                                const existingChoices = Array.isArray(penanggungjawabChoiceInstance
                                        .config && penanggungjawabChoiceInstance.config.choices) ?
                                    penanggungjawabChoiceInstance.config.choices : [];

                                // Prepend the custom choice so it can be selected immediately
                                penanggungjawabChoiceInstance.setChoices(customChoice.concat(
                                    existingChoices), 'value', 'label', true);

                                try {
                                    penanggungjawabChoiceInstance.setChoiceByValue(value);
                                } catch (e) {
                                    /* ignore if not ready */
                                }

                                // For manual input: set native select to the typed value and keep hidden manual input
                                try {
                                    if (penanggungJawabSelectElement) penanggungJawabSelectElement
                                        .value = value;
                                } catch (e) {
                                    /* ignore */
                                }
                            } catch (e) {
                                console.warn('Failed to add/display manual PJ choice', e);
                            }

                            try {
                                console.log('PJ values:', {
                                    penanggung_jawab: '',
                                    penanggung_jawab_manual: value
                                });
                            } catch (e) {}
                            return;
                        }

                        // Selected existing user by id
                        if (pjManualInput) pjManualInput.value = '';

                        const selectedChoiceData = initialUserChoices.find(choice => choice.value ==
                            value);
                        if (!selectedChoiceData) return;

                        // Ensure the selected item is shown in Choices immediately
                        try {
                            // remove any existing active token so we don't duplicate
                            if (penanggungjawabChoiceInstance &&
                                typeof penanggungjawabChoiceInstance.removeActiveItems ===
                                'function') {
                                try {
                                    penanggungjawabChoiceInstance.removeActiveItems();
                                } catch (e) {
                                    /* ignore */
                                }
                            }

                            // Sync native select value
                            if (penanggungJawabSelectElement) penanggungJawabSelectElement.value =
                                value;
                        } catch (e) {}
                        try {
                            penanggungjawabChoiceInstance.setChoiceByValue(value.toString());
                        } catch (e) {
                            // ignore if value not present yet
                        }

                        // Selected existing user — do not touch Dinas/UnitKerja here (detach behaviour).
                        // Derive unit_kerja_id and dinas_id (dinas may be reachable via unitKerjaData)
                        try {
                            const unitKerjaIdRaw = selectedChoiceData.customProperties &&
                                selectedChoiceData.customProperties.unitKerjaId ? selectedChoiceData
                                .customProperties.unitKerjaId : null;
                            const unit_kerja_id = unitKerjaIdRaw && unitKerjaIdRaw !== '' ?
                                unitKerjaIdRaw : null;

                            let derived_dinas_id = null;
                            if (unit_kerja_id && Array.isArray(unitKerjaData)) {
                                const foundUk = unitKerjaData.find(uk => uk.id == unit_kerja_id ||
                                    uk.id == Number(unit_kerja_id));
                                if (foundUk) {
                                    derived_dinas_id = foundUk.dinas_id != null ? foundUk.dinas_id :
                                        null;
                                }
                            }

                            try {
                                console.log('PJ values:', {
                                    penanggung_jawab: value,
                                    penanggung_jawab_manual: ''
                                });
                            } catch (e) {}

                            // If PJ has a dinas_id (derived via unit_kerja), auto-select that dinas
                            if (derived_dinas_id !== null && derived_dinas_id !== '') {
                                try {
                                    // Set native dinas select value (if exists)
                                    if (dinasSelectElement) {
                                        dinasSelectElement.value = derived_dinas_id;
                                    }
                                    // Also update hidden dinas input if present
                                    if (dinasHiddenInput) {
                                        dinasHiddenInput.value = derived_dinas_id;
                                    }

                                    // Dispatch a change event so listeners react (unitKerja update)
                                    try {
                                        const evt = new Event('change', {
                                            bubbles: true,
                                            cancelable: true
                                        });
                                        if (dinasSelectElement && typeof dinasSelectElement
                                            .dispatchEvent === 'function') {
                                            dinasSelectElement.dispatchEvent(evt);
                                        } else {
                                            // Fallback: directly update unit kerjas if select not available
                                            updateUnitKerjaOptions(derived_dinas_id);
                                        }
                                    } catch (e) {
                                        /* ignore dispatch errors */
                                    }

                                    // PJ-driven dinas auto-selected (silent)
                                } catch (e) {
                                    console.warn('Failed to auto-select dinas from PJ', e);
                                }
                            }
                        } catch (e) {
                            console.warn('Failed to compute PJ unit/dinas ids', e);
                        }
                        try {
                            console.log('PJ values:', {
                                penanggung_jawab: value,
                                penanggung_jawab_manual: ''
                            });
                        } catch (e) {}
                    }, false);

                    // 5. Logika RemoveItem (Penanggung Jawab dihapus)
                    select.addEventListener('removeItem', function(event) {
                        const removedValue = event.detail.value;
                        const isNumeric = /^\d+$/.test(removedValue);

                        // Debug: log removal details
                        try {
                            try {
                                console.log('PJ values after remove:', {
                                    penanggung_jawab: penanggungJawabSelectElement ?
                                        penanggungJawabSelectElement.value : null,
                                    penanggung_jawab_manual: pjManualInput ? pjManualInput
                                        .value : null
                                });
                            } catch (e) {}
                        } catch (e) {
                            console.warn('PJ removeItem logging failed', e);
                        }

                        if (!isNumeric && pjManualInput) {
                            pjManualInput.value = '';
                        }

                        // Always refresh the PJ choices (we keep full list available)
                        // NOTE: do not pass dinas id — PJ should be independent now
                        updatePenanggungJawabOptions('');

                        // If PJ was cleared (no value selected anymore), reset dinas selection as well
                        try {
                            const hasAny = penanggungJawabSelectElement &&
                                penanggungJawabSelectElement.value && penanggungJawabSelectElement
                                .value !== '';
                            if (!hasAny) {
                                // If user is OPD, keep the auto-selected dinas (it's disabled and should not be reset).
                                if (userRole && userRole.toLowerCase() === 'opd') {
                                    // OPD user - keeping dinas after PJ removal
                                    // Ensure hidden input exists so submission remains correct
                                    if (!dinasHiddenInput && dinasSelectElement) {
                                        const hidden = document.createElement('input');
                                        hidden.type = 'hidden';
                                        hidden.name = 'dinas_id';
                                        hidden.value = dinasSelectElement.value || '';
                                        dinasSelectElement.parentNode.insertBefore(hidden,
                                            dinasSelectElement.nextSibling);
                                        dinasHiddenInput = hidden;
                                    }
                                } else {
                                    if (dinasSelectElement) dinasSelectElement.value = '';
                                    if (dinasHiddenInput) dinasHiddenInput.value = '';
                                    try {
                                        const evt = new Event('change', {
                                            bubbles: true,
                                            cancelable: true
                                        });
                                        if (dinasSelectElement && typeof dinasSelectElement
                                            .dispatchEvent === 'function') {
                                            dinasSelectElement.dispatchEvent(evt);
                                        } else {
                                            updateUnitKerjaOptions('');
                                        }
                                    } catch (e) {
                                        /* ignore */
                                    }
                                }
                            }
                        } catch (e) {
                            /* ignore */
                        }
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
                    // Disable unit kerja until a Dinas is selected (chained dropdown)
                    try {
                        unitKerjaChoiceInstance.disable();
                    } catch (e) {
                        /* ignore for older Choices versions */
                    }
                    return;
                }

                // Logic untuk Vendor - simpan instance
                if (select.id === 'vendor_id') {
                    vendorChoiceInstance = new Choices(select, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholder: true,
                        shouldSort: false,
                        placeholderValue: 'Pilih Vendor'
                    });
                    return;
                }

                // Default Choices initialization for other selects
                const choiceInstance = new Choices(select, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    shouldSort: false,
                    placeholderValue: select.querySelector('option[value=""]')?.textContent ||
                        'Pilih...'
                });
            });

            // Ensure unitKerjaChoiceInstance exists even if select loop didn't initialize it
            if (!unitKerjaChoiceInstance && unitKerjaSelectElement) {
                try {
                    unitKerjaChoiceInstance = new Choices(unitKerjaSelectElement, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholder: true,
                        shouldSort: false,
                        placeholderValue: 'Pilih Unit Kerja'
                    });
                    unitKerjaChoiceInstance.clearStore();
                    unitKerjaChoiceInstance.setChoices([{
                        value: '',
                        label: 'Pilih dinas terlebih dahulu',
                        selected: true,
                        disabled: true
                    }], 'value', 'label', true);
                    try {
                        unitKerjaChoiceInstance.disable();
                    } catch (e) {}
                } catch (e) {
                    // ignore initialization errors
                }
            }

            // --- Logika Filter Unit Kerja dan Penanggung Jawab saat Dinas Berubah ---

            // Dinas menggunakan native select, jadi disable via HTML attribute sudah dihandle di template
            // Tidak perlu Choices.js untuk Dinas

            // Listener UTAMA untuk perubahan Dinas - native change event
            if (dinasSelectElement) {
                dinasSelectElement.addEventListener('change', function(event) {
                    const dinasId = this.value;
                    // Dinas changed (silent)
                    // Track user-triggered selection so we can ignore spurious clears immediately after
                    if (event && event.isTrusted && dinasId) {
                        lastUserDinasSelection.id = dinasId;
                        lastUserDinasSelection.time = Date.now();
                    }

                    // Always refresh unit kerja and PJ choices. If dinasId is empty the update functions will disable/reset unit kerja.
                    // Use setTimeout to avoid racing with other DOM updates.
                    setTimeout(() => {
                        // Only update Unit Kerja on Dinas change. Do NOT rebuild/alter PJ here.
                        updateUnitKerjaOptions(dinasId);
                    }, 0);

                    // 3. Reset Penanggung Jawab yang sudah dipilih jika tidak cocok dengan dinas baru
                    if (penanggungJawabSelectElement.value) {
                        const currentPJValue = penanggungJawabSelectElement.value;
                        const isNumeric = /^\d+$/.test(currentPJValue);

                        if (isNumeric) {
                            const currentPJ = initialUserChoices.find(choice => choice.value ==
                                currentPJValue);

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
                }, false);

                // If the logged-in user is OPD, auto-select their dinas (derived from their unit_kerja)
                // and disable the dinas select so they can't change it. We still keep a hidden input
                // named 'dinas_id' for form submission (disabled inputs are not submitted).
                try {
                    if (userRole && userRole.toLowerCase() === 'opd') {
                        let currentDinasId = null;
                        if (currentUserUnitKerjaId && unitKerjaData && Array.isArray(unitKerjaData)) {
                            const found = unitKerjaData.find(uk => uk.id == currentUserUnitKerjaId || uk.id ==
                                Number(currentUserUnitKerjaId));
                            if (found) currentDinasId = found.dinas_id != null ? found.dinas_id : null;
                        }

                        if (currentDinasId !== null) {
                            try {
                                if (dinasSelectElement) {
                                    // set visible select value
                                    dinasSelectElement.value = currentDinasId;
                                    // ensure hidden input exists and set its value for submission
                                    if (dinasHiddenInput) {
                                        dinasHiddenInput.value = currentDinasId;
                                    } else {
                                        const hidden = document.createElement('input');
                                        hidden.type = 'hidden';
                                        hidden.name = 'dinas_id';
                                        hidden.value = currentDinasId;
                                        dinasSelectElement.parentNode.insertBefore(hidden, dinasSelectElement
                                            .nextSibling);
                                        dinasHiddenInput = hidden;
                                    }
                                    // visually disable the select so OPD cannot change it
                                    dinasSelectElement.setAttribute('disabled', 'disabled');

                                    // track as a user selection to avoid spurious clears
                                    lastUserDinasSelection.id = String(currentDinasId);
                                    lastUserDinasSelection.time = Date.now();

                                    // dispatch change to update Unit Kerja options
                                    const evt = new Event('change', {
                                        bubbles: true,
                                        cancelable: true
                                    });
                                    dinasSelectElement.dispatchEvent(evt);
                                    // OPD auto-selected dinas (silent)
                                }
                            } catch (e) {
                                console.warn('Failed to auto-select/disable dinas for OPD user', e);
                            }
                        }
                    }
                } catch (e) {
                    console.warn('OPD auto-select logic failed', e);
                }

                // Pemanggilan awal untuk set nilai default jika ada
                setTimeout(() => {
                    if (dinasSelectElement.value) {
                        updateUnitKerjaOptions(dinasSelectElement.value);
                    } else {
                        updateUnitKerjaOptions('');
                    }
                    // Populate PJ choices once on load, detached from dinas
                    updatePenanggungJawabOptions('');
                }, 100);
            }

            /**
             * Memperbarui opsi Unit Kerja berdasarkan Dinas yang dipilih.
             */
            function updateUnitKerjaOptions(dinasId) {
                // updateUnitKerjaOptions called (silent)
                // Guard: ignore spurious empty calls that happen right after a valid dinas selection
                const now = Date.now();
                if ((!dinasId || dinasId === '') && lastUserDinasSelection.id && (now - lastUserDinasSelection
                        .time) < 2000) {
                    // Ignored spurious empty updateUnitKerjaOptions call (recent USER selection exists)
                    return;
                }
                if ((!dinasId || dinasId === '') && lastUnitKerjaUpdate.id && (now - lastUnitKerjaUpdate.time) <
                    600) {
                    // Ignored spurious empty updateUnitKerjaOptions call (recent successful update)
                    return;
                }
                if (!unitKerjaChoiceInstance || isUpdatingUnitKerja) {
                    // Skipped - no instance or already updating
                    return;
                }

                isUpdatingUnitKerja = true;

                try {
                    if (!dinasId || dinasId === '') {
                        // Dinas ID kosong, set placeholder
                        unitKerjaChoiceInstance.clearStore();
                        unitKerjaChoiceInstance.setChoices([{
                            value: '',
                            label: 'Pilih dinas terlebih dahulu',
                            selected: true,
                            disabled: true
                        }], 'value', 'label', true);
                        // disable unit kerja until dinas dipilih (chained dropdown)
                        try {
                            unitKerjaChoiceInstance.disable();
                        } catch (e) {
                            /* ignore for older Choices versions */
                        }
                        // reset last update when explicitly empty
                        lastUnitKerjaUpdate.id = null;
                        lastUnitKerjaUpdate.time = 0;
                        return;
                    }

                    const filteredUnitKerja = unitKerjaData.filter(uk => uk.dinas_id == dinasId);
                    // Filtered unit kerja: (debug suppressed)

                    const currentValue = unitKerjaSelectElement.value;
                    unitKerjaChoiceInstance.clearStore();
                    unitKerjaChoiceInstance.setChoices([{
                            value: '',
                            label: 'Pilih Unit Kerja',
                            selected: true,
                            disabled: false
                        },
                        ...filteredUnitKerja.map(uk => ({
                            value: uk.id,
                            label: uk.name || uk.nama,
                            selected: false
                        }))
                    ], 'value', 'label', true);

                    // enable unit kerja now that dinas is selected
                    try {
                        unitKerjaChoiceInstance.enable();
                    } catch (e) {
                        /* ignore for older Choices versions */
                    }
                    if (currentValue && filteredUnitKerja.some(uk => uk.id == currentValue)) {
                        unitKerjaChoiceInstance.setChoiceByValue(currentValue.toString());
                    } else {
                        unitKerjaChoiceInstance.setChoiceByValue('');
                    }
                    // record successful update for this dinas
                    lastUnitKerjaUpdate.id = dinasId;
                    lastUnitKerjaUpdate.time = Date.now();
                } finally {
                    isUpdatingUnitKerja = false;
                }
            }

            /**
             * Memperbarui opsi Penanggung Jawab berdasarkan Dinas yang dipilih.
             */
            function updatePenanggungJawabOptions(dinasId) {
                if (!penanggungjawabChoiceInstance || isUpdatingPenanggungJawab) return;

                isUpdatingPenanggungJawab = true;

                try {
                    // Read current native select value (could be an id or a manual string)
                    const currentValue = penanggungJawabSelectElement ? penanggungJawabSelectElement.value : '';

                    // Build choices from initialUserChoices only. Do NOT include a "placeholder"
                    // as an actual choice item — let Choices.js show its placeholder via config.
                    const choices = initialUserChoices.map(choice => ({
                        value: choice.value,
                        label: choice.label,
                        disabled: choice.disabled,
                        customProperties: choice.customProperties
                    }));

                    // Replace Choices options with the computed list
                    penanggungjawabChoiceInstance.clearStore();
                    penanggungjawabChoiceInstance.setChoices(choices, 'value', 'label', true);

                    // If there's a current value, select it. For numeric IDs we can set by value;
                    // for manual input (non-numeric) add a custom choice and select it.
                    if (currentValue && currentValue !== '') {
                        const isNumeric = /^\d+$/.test(currentValue);
                        if (isNumeric) {
                            try {
                                penanggungjawabChoiceInstance.setChoiceByValue(currentValue.toString());
                                // ensure hidden manual input is cleared when numeric id selected
                                if (pjManualInput) pjManualInput.value = '';
                            } catch (e) {
                                // ignore if not present
                            }
                        } else {
                            // manual input: add a custom choice representing the typed value
                            const customChoice = [{
                                value: currentValue,
                                label: `Pilih: "${currentValue}"`,
                                disabled: false,
                                customProperties: {
                                    isCustom: true
                                }
                            }];
                            // append custom choice and select it
                            penanggungjawabChoiceInstance.setChoices(customChoice.concat(choices), 'value', 'label',
                                true);
                            try {
                                penanggungjawabChoiceInstance.setChoiceByValue(currentValue);
                            } catch (e) {}

                            // For manual input: set hidden manual input and keep native select value
                            if (pjManualInput) pjManualInput.value = currentValue;
                            try {
                                if (penanggungJawabSelectElement) penanggungJawabSelectElement.value = currentValue;
                            } catch (e) {}
                        }
                    }

                    // Ensure the field is enabled so users can type/select freely
                    try {
                        penanggungjawabChoiceInstance.enable();
                    } catch (e) {
                        /* ignore */
                    }
                } finally {
                    isUpdatingPenanggungJawab = false;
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

            // --- Logika Tambah/Hapus Risiko ---
            let riskCount = 1;

            // Risk calculation matrix (from RisikoMatrix.php getBesaranRisiko)
            const riskMatrix = {
                1: {
                    1: 1,
                    2: 3,
                    3: 5,
                    4: 8,
                    5: 20
                },
                2: {
                    1: 2,
                    2: 7,
                    3: 11,
                    4: 13,
                    5: 21
                },
                3: {
                    1: 4,
                    2: 10,
                    3: 14,
                    4: 17,
                    5: 22
                },
                4: {
                    1: 6,
                    2: 12,
                    3: 16,
                    4: 19,
                    5: 24
                },
                5: {
                    1: 9,
                    2: 15,
                    3: 18,
                    4: 23,
                    5: 25
                }
            };

            function calculateBesaran(possibility, impact) {
                if (riskMatrix[possibility] && riskMatrix[possibility][impact]) {
                    return riskMatrix[possibility][impact];
                }
                return 0;
            }

            // Get risk classification based on besaran (from RisikoMatrix.php getKlasifikasi)
            function getKlasifikasi(besaran) {
                if (besaran >= 1 && besaran <= 5) return 'Sangat Rendah';
                if (besaran >= 6 && besaran <= 10) return 'Rendah';
                if (besaran >= 11 && besaran <= 15) return 'Sedang';
                if (besaran >= 16 && besaran <= 20) return 'Tinggi';
                if (besaran >= 21 && besaran <= 25) return 'Sangat Tinggi';
                return 'Tidak Terdefinisi';
            }

            // Get badge color based on classification
            function getBadgeColor(klasifikasi) {
                switch (klasifikasi) {
                    case 'Sangat Rendah':
                        return '#17a2b8'; // blue (info)
                    case 'Rendah':
                        return '#28a745'; // green (success)
                    case 'Sedang':
                        return '#ffc107'; // yellow (warning)
                    case 'Tinggi':
                        return '#fd7e14'; // orange
                    case 'Sangat Tinggi':
                        return '#dc3545'; // red (danger)
                    default:
                        return '#6c757d'; // gray (secondary)
                }
            }

            // Event delegation for level dampak change
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('level-dampak-select')) {
                    const riskIndex = e.target.dataset.riskIndex;
                    const selectedOption = e.target.options[e.target.selectedIndex];
                    const impactValue = parseInt(selectedOption.dataset.nilai || 0);

                    // Get corresponding kemungkinan input
                    const kemungkinanInput = document.querySelector(
                        `.level-kemungkinan-input[data-risk-index="${riskIndex}"]`);
                    const possibilityValue = parseInt(kemungkinanInput.value || 1);

                    // Calculate besaran
                    const besaran = calculateBesaran(possibilityValue, impactValue);

                    // Get klasifikasi
                    const klasifikasi = getKlasifikasi(besaran);
                    const badgeColor = getBadgeColor(klasifikasi);

                    // Update besaran input
                    const besaranInput = document.querySelector(
                        `.besaran-input[data-risk-index="${riskIndex}"]`);
                    if (besaranInput) {
                        besaranInput.value = besaran;
                    }

                    // Update klasifikasi badge
                    const klasifikasiBadge = document.querySelector(
                        `.klasifikasi-badge[data-risk-index="${riskIndex}"]`);
                    if (klasifikasiBadge) {
                        klasifikasiBadge.textContent = klasifikasi;
                        klasifikasiBadge.style.backgroundColor = badgeColor;
                        klasifikasiBadge.style.color = '#fff';
                    }

                    // Update hidden klasifikasi input
                    const klasifikasiInput = document.querySelector(
                        `.klasifikasi-input[data-risk-index="${riskIndex}"]`);
                    if (klasifikasiInput) {
                        klasifikasiInput.value = klasifikasi;
                    }

                    console.log(
                        `Risk ${riskIndex} - Possibility: ${possibilityValue}, Impact: ${impactValue}, Besaran: ${besaran}, Klasifikasi: ${klasifikasi}`
                    );
                }
            });

            function addRisk() {
                const container = document.getElementById('risks-container');
                const riskHtml = `
            <div class="risk-item border rounded p-3 mb-3 position-relative">
                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" 
                        onclick="this.closest('.risk-item').remove()">
                    <i class="ri-close-line"></i>
                </button>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jenis <span class="text-danger">*</span></label>
                            <select class="form-select" name="risk_assessments[${riskCount}][jenis]" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="negatif">Negatif (Ancaman)</option>
                                <option value="positif">Positif (Peluang)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kategori Risiko <span class="text-danger">*</span></label>
                            <select class="form-select" name="risk_assessments[${riskCount}][kategori_risiko_id]" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoriRisiko as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kejadian <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="risk_assessments[${riskCount}][kejadian]" rows="3" 
                              placeholder="Jelaskan potensi risiko yang mungkin terjadi..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penyebab <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="risk_assessments[${riskCount}][penyebab]" rows="3" 
                              placeholder="Jelaskan penyebab atau faktor pemicu risiko..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Area Dampak <span class="text-danger">*</span></label>
                    <select class="form-select" name="risk_assessments[${riskCount}][area_dampak_id]" required>
                        <option value="">-- Pilih Area Dampak --</option>
                        @foreach ($areaDampak as $area)
                            <option value="{{ $area->id }}">{{ $area->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Level Dampak <span class="text-danger">*</span></label>
                        <select class="form-select level-dampak-select" name="risk_assessments[${riskCount}][level_dampak_id]" required data-risk-index="${riskCount}">
                            <option value="">-- Pilih Level Dampak --</option>
                            @foreach ($levelDampak as $dampak)
                                <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}">{{ $dampak->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Level Kemungkinan <span class="text-danger">*</span></label>
                        <input type="number" class="form-control level-kemungkinan-input" name="risk_assessments[${riskCount}][level_kemungkinan_id]" required readonly value="1" data-risk-index="${riskCount}">
                        <small class="text-muted">Default: 1 (Asset Baru)</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Besaran Risiko <span class="text-danger">*</span></label>
                        <input type="number" class="form-control besaran-input" name="risk_assessments[${riskCount}][besaran]" required readonly value="0" data-risk-index="${riskCount}">
                        <small class="text-muted">Otomatis dihitung</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Klasifikasi Risiko <span class="text-danger">*</span></label>
                        <div class="d-flex align-items-center" style="height: 38px;">
                            <span class="badge klasifikasi-badge" data-risk-index="${riskCount}" 
                                  style="font-size: 0.875rem; padding: 0.5rem 1rem; background-color: #6c757d;">
                                Belum Dihitung
                            </span>
                        </div>
                        <input type="hidden" class="klasifikasi-input" 
                               name="risk_assessments[${riskCount}][klasifikasi]" 
                               value="" data-risk-index="${riskCount}">
                    </div>
                </div>
            </div>
        `;

                container.insertAdjacentHTML('beforeend', riskHtml);
                riskCount++;
            }

            // --- Logika Submit Form ---
            const form = document.getElementById('createAssetBarangForm');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function(event) {
                // Normalize Penanggung Jawab values before submit by inspecting the Choices instance.
                try {
                    if (penanggungjawabChoiceInstance) {
                        let selectedValues = null;
                        let selectedItems = null;
                        try {
                            const v = penanggungjawabChoiceInstance.getValue(true);
                            selectedValues = Array.isArray(v) ? v : [v];
                        } catch (e) {
                            try {
                                const items = penanggungjawabChoiceInstance.getValue();
                                selectedItems = Array.isArray(items) ? items : [items];
                                selectedValues = selectedItems.map(i => i.value);
                            } catch (ee) {
                                selectedValues = null;
                            }
                        }

                        let isCustom = false;
                        let activeValue = null;
                        if (selectedItems && selectedItems.length) {
                            activeValue = selectedItems[0].value;
                            if (selectedItems[0].customProperties && selectedItems[0].customProperties
                                .isCustom) {
                                isCustom = true;
                            }
                        } else if (selectedValues && selectedValues.length) {
                            activeValue = selectedValues[0];
                            if (!/^\d+$/.test(String(activeValue))) {
                                isCustom = true;
                            }
                        }

                        if (isCustom && activeValue) {
                            // Manual/custom value: set both hidden input and native select to the text
                            if (pjManualInput) pjManualInput.value = String(activeValue);
                            try {
                                if (penanggungJawabSelectElement) penanggungJawabSelectElement.value =
                                    String(activeValue);
                            } catch (e) {}
                        } else {
                            if (pjManualInput) pjManualInput.value = '';
                        }
                    } else if (penanggungJawabSelectElement) {
                        const pv = penanggungJawabSelectElement.value || '';
                        if (pv && !/^\d+$/.test(String(pv))) {
                            if (pjManualInput) pjManualInput.value = pv;
                            try {
                                penanggungJawabSelectElement.value = pv;
                            } catch (e) {}
                        } else {
                            if (pjManualInput) pjManualInput.value = '';
                        }
                    }
                } catch (e) {
                    console.warn('Failed to normalize penanggung jawab before submit', e);
                }

                // Log final penanggung_jawab values for debugging
                try {
                    console.log('PJ final values before submit:', {
                        penanggung_jawab: penanggungJawabSelectElement ?
                            penanggungJawabSelectElement.value : null,
                        penanggung_jawab_manual: pjManualInput ? pjManualInput.value : null
                    });
                } catch (e) {}

                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
            });

            // --- Handle Modal Tambah Lokasi ---
            const formTambahLokasi = document.getElementById('formTambahLokasi');
            const btnSimpanLokasi = document.getElementById('btnSimpanLokasi');
            const modalTambahLokasi = document.getElementById('modalTambahLokasi');
            let modalMap = null;
            let modalMarker = null;

            // Initialize modal map when modal is shown
            if (modalTambahLokasi) {
                modalTambahLokasi.addEventListener('shown.bs.modal', function() {
                    if (!modalMap) {
                        // Initialize map centered on Surabaya
                        modalMap = L.map('modalMap').setView([-7.316350, 112.725322], 13);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap contributors',
                            maxZoom: 19
                        }).addTo(modalMap);

                        // Add click event to map
                        modalMap.on('click', function(e) {
                            const lat = e.latlng.lat.toFixed(6);
                            const lng = e.latlng.lng.toFixed(6);

                            // Update input fields
                            document.getElementById('modal_lokasi_latitude').value = lat;
                            document.getElementById('modal_lokasi_longitude').value = lng;

                            // Remove existing marker if any
                            if (modalMarker) {
                                modalMap.removeLayer(modalMarker);
                            }

                            // Add new marker
                            modalMarker = L.marker([lat, lng], {
                                draggable: true
                            }).addTo(modalMap);

                            modalMarker.bindPopup(
                                    `<b>Lokasi Dipilih</b><br>Lat: ${lat}<br>Lng: ${lng}`)
                                .openPopup();

                            // Update coordinates when marker is dragged
                            modalMarker.on('dragend', function(event) {
                                const position = modalMarker.getLatLng();
                                const newLat = position.lat.toFixed(6);
                                const newLng = position.lng.toFixed(6);

                                document.getElementById('modal_lokasi_latitude').value =
                                    newLat;
                                document.getElementById('modal_lokasi_longitude').value =
                                    newLng;

                                modalMarker.setPopupContent(
                                    `<b>Lokasi Dipilih</b><br>Lat: ${newLat}<br>Lng: ${newLng}`
                                    );
                            });
                        });
                    } else {
                        // Invalidate size to fix map display issues
                        setTimeout(() => {
                            modalMap.invalidateSize();
                        }, 100);
                    }
                });

                // Reset map when modal is hidden
                modalTambahLokasi.addEventListener('hidden.bs.modal', function() {
                    if (modalMarker) {
                        modalMap.removeLayer(modalMarker);
                        modalMarker = null;
                    }
                    // Reset to default center
                    if (modalMap) {
                        modalMap.setView([-7.316350, 112.725322], 13);
                    }
                });
            }

            // Handle "Gunakan Lokasi Saya" button
            const btnUseMyLocation = document.getElementById('btnUseMyLocation');
            if (btnUseMyLocation) {
                btnUseMyLocation.addEventListener('click', function() {
                    if (!navigator.geolocation) {
                        showNotification('error', 'Geolocation tidak didukung oleh browser Anda');
                        return;
                    }

                    // Disable button and show loading
                    btnUseMyLocation.disabled = true;
                    btnUseMyLocation.innerHTML =
                        '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Mencari lokasi...';

                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude.toFixed(6);
                            const lng = position.coords.longitude.toFixed(6);

                            // Update input fields
                            document.getElementById('modal_lokasi_latitude').value = lat;
                            document.getElementById('modal_lokasi_longitude').value = lng;

                            // Update map
                            if (modalMap) {
                                modalMap.setView([lat, lng], 16);

                                // Remove existing marker if any
                                if (modalMarker) {
                                    modalMap.removeLayer(modalMarker);
                                }

                                // Add new marker
                                modalMarker = L.marker([lat, lng], {
                                    draggable: true
                                }).addTo(modalMap);

                                modalMarker.bindPopup(
                                    `<b>Lokasi Anda</b><br>Lat: ${lat}<br>Lng: ${lng}`).openPopup();

                                // Update coordinates when marker is dragged
                                modalMarker.on('dragend', function(event) {
                                    const position = modalMarker.getLatLng();
                                    const newLat = position.lat.toFixed(6);
                                    const newLng = position.lng.toFixed(6);

                                    document.getElementById('modal_lokasi_latitude').value =
                                        newLat;
                                    document.getElementById('modal_lokasi_longitude').value =
                                        newLng;

                                    modalMarker.setPopupContent(
                                        `<b>Lokasi Dipilih</b><br>Lat: ${newLat}<br>Lng: ${newLng}`
                                        );
                                });
                            }

                            // Re-enable button
                            btnUseMyLocation.disabled = false;
                            btnUseMyLocation.innerHTML =
                                '<i class="ri-map-pin-user-line me-1"></i>Gunakan Lokasi Saya';

                            showNotification('success', 'Lokasi Anda berhasil terdeteksi');
                        },
                        function(error) {
                            let errorMsg = 'Gagal mendapatkan lokasi';
                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    errorMsg =
                                        'Izin akses lokasi ditolak. Silakan izinkan akses lokasi di browser Anda.';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    errorMsg = 'Informasi lokasi tidak tersedia';
                                    break;
                                case error.TIMEOUT:
                                    errorMsg = 'Waktu permintaan lokasi habis';
                                    break;
                            }
                            showNotification('error', errorMsg);

                            // Re-enable button
                            btnUseMyLocation.disabled = false;
                            btnUseMyLocation.innerHTML =
                                '<i class="ri-map-pin-user-line me-1"></i>Gunakan Lokasi Saya';
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                });
            }

            if (formTambahLokasi) {
                formTambahLokasi.addEventListener('submit', function(e) {
                    e.preventDefault();

                    btnSimpanLokasi.disabled = true;
                    btnSimpanLokasi.innerHTML =
                        '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';

                    const formData = new FormData(formTambahLokasi);

                    fetch('{{ route('lokasi.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Accept': 'application/json',
                            },
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload lokasi options
                                reloadLokasiOptions(data.lokasi);

                                // Reset form and clear map
                                formTambahLokasi.reset();
                                document.getElementById('modal_lokasi_latitude').value = '';
                                document.getElementById('modal_lokasi_longitude').value = '';

                                // Clear marker from map
                                if (modalMarker) {
                                    modalMap.removeLayer(modalMarker);
                                    modalMarker = null;
                                }

                                // Close modal
                                const modal = bootstrap.Modal.getInstance(modalTambahLokasi);
                                if (modal) modal.hide();

                                // Show success message
                                showNotification('success', 'Lokasi berhasil ditambahkan!');
                            } else {
                                showNotification('error', data.message || 'Gagal menambahkan lokasi');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showNotification('error', 'Terjadi kesalahan saat menambahkan lokasi');
                        })
                        .finally(() => {
                            btnSimpanLokasi.disabled = false;
                            btnSimpanLokasi.innerHTML =
                            '<i class="ri-save-line me-1"></i>Simpan Lokasi';
                        });
                });
            }

            // --- Handle Modal Tambah Vendor ---
            const formTambahVendor = document.getElementById('formTambahVendor');
            const btnSimpanVendor = document.getElementById('btnSimpanVendor');
            const modalTambahVendor = document.getElementById('modalTambahVendor');

            if (formTambahVendor) {
                formTambahVendor.addEventListener('submit', function(e) {
                    e.preventDefault();

                    btnSimpanVendor.disabled = true;
                    btnSimpanVendor.innerHTML =
                        '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';

                    const formData = new FormData(formTambahVendor);

                    fetch('{{ route('vendor.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Accept': 'application/json',
                            },
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload vendor options
                                reloadVendorOptions(data.vendor);

                                // Reset form
                                formTambahVendor.reset();

                                // Close modal
                                const modal = bootstrap.Modal.getInstance(modalTambahVendor);
                                if (modal) modal.hide();

                                // Show success message
                                showNotification('success', 'Vendor berhasil ditambahkan!');
                            } else {
                                showNotification('error', data.message || 'Gagal menambahkan vendor');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showNotification('error', 'Terjadi kesalahan saat menambahkan vendor');
                        })
                        .finally(() => {
                            btnSimpanVendor.disabled = false;
                            btnSimpanVendor.innerHTML =
                            '<i class="ri-save-line me-1"></i>Simpan Vendor';
                        });
                });
            }

            // --- Function to reload Lokasi options ---
            function reloadLokasiOptions(newLokasi) {
                if (!lokasiChoiceInstance) return;

                // Get current value
                const currentValue = document.getElementById('lokasi_id').value;

                // Add new lokasi to Choices.js
                lokasiChoiceInstance.setChoices([{
                    value: newLokasi.id,
                    label: newLokasi.nama,
                    selected: true,
                    customProperties: {
                        lat: newLokasi.latitude,
                        lng: newLokasi.longitude
                    }
                }], 'value', 'label', false);

                // Set the new lokasi as selected
                lokasiChoiceInstance.setChoiceByValue(newLokasi.id.toString());

                // Update map if coordinates available
                if (newLokasi.latitude && newLokasi.longitude) {
                    initMap(parseFloat(newLokasi.latitude), parseFloat(newLokasi.longitude));
                }
            }

            // --- Function to reload Vendor options ---
            function reloadVendorOptions(newVendor) {
                if (!vendorChoiceInstance) return;

                // Add new vendor to Choices.js
                vendorChoiceInstance.setChoices([{
                    value: newVendor.id,
                    label: newVendor.nama,
                    selected: true
                }], 'value', 'label', false);

                // Set the new vendor as selected
                vendorChoiceInstance.setChoiceByValue(newVendor.id.toString());
            }

            // --- Notification helper function ---
            function showNotification(type, message) {
                // Create a simple notification
                const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                const iconClass = type === 'success' ? 'ri-checkbox-circle-line' : 'ri-error-warning-line';

                const alertHtml = `
                    <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                        <i class="${iconClass} me-2"></i>${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;

                // Find alert container or create one
                let alertContainer = document.querySelector('.alert-container');
                if (!alertContainer) {
                    alertContainer = document.createElement('div');
                    alertContainer.className = 'alert-container';
                    const cardBody = document.querySelector('.card-body');
                    if (cardBody) {
                        cardBody.insertBefore(alertContainer, cardBody.firstChild);
                    }
                }

                alertContainer.innerHTML = alertHtml;

                // Auto dismiss after 5 seconds
                setTimeout(() => {
                    const alert = alertContainer.querySelector('.alert');
                    if (alert) {
                        alert.classList.remove('show');
                        setTimeout(() => alert.remove(), 150);
                    }
                }, 5000);
            }

        });
    </script>
@endpush
