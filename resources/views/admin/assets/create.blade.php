@extends('partials.layouts.master')

@section('title', 'Create Asset | Arise Digital App')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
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
                                    <option value="">Pilih Kategori</option>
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
                                    <option value="">Pilih Sub Kategori</option>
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

                    <!-- Location & Responsibility -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lokasi_id" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('lokasi_id') is-invalid @enderror" id="lokasi_id" name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($lokasis as $lokasi)
                                        <option value="{{ $lokasi->id }}" {{ (old('lokasi_id') == $lokasi->id || session('new_lokasi_id') == $lokasi->id) ? 'selected' : '' }}>
                                            {{ $lokasi->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2">
                                    <a href="{{ route('lokasi.create') }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Lokasi Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="penanggungjawab" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                                <select class="form-select @error('penanggungjawab') is-invalid @enderror" id="penanggungjawab" name="penanggungjawab" required>
                                    <option value="">Pilih Penanggung Jawab</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('penanggungjawab') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('penanggungjawab')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Unit Kerja & Vendor -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja <span class="text-danger">*</span></label>
                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror" id="unit_kerja_id" name="unit_kerja_id" required>
                                    <option value="">Pilih Unit Kerja</option>
                                    @foreach($unitKerjas as $unitKerja)
                                        <option value="{{ $unitKerja->id }}" {{ (old('unit_kerja_id') == $unitKerja->id || session('new_unit_kerja_id') == $unitKerja->id) ? 'selected' : '' }}>
                                            {{ $unitKerja->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_kerja_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="mt-2">
                                    <a href="{{ route('unit-kerja.create') }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Unit Kerja Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="vendor_id" class="form-label">Vendor <span class="text-danger">*</span></label>
                                <select class="form-select @error('vendor_id') is-invalid @enderror" id="vendor_id" name="vendor_id" required>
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

                    <!-- Acquisition Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_perolehan') is-invalid @enderror" 
                                       id="tanggal_perolehan" name="tanggal_perolehan" value="{{ old('tanggal_perolehan') }}" required>
                                @error('tanggal_perolehan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nilai_perolehan" class="form-label">Nilai Perolehan (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('nilai_perolehan') is-invalid @enderror" 
                                           id="nilai_perolehan" name="nilai_perolehan" value="{{ old('nilai_perolehan') }}" 
                                           min="0" step="1000" placeholder="0" required>
                                </div>
                                @error('nilai_perolehan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Masukkan nilai dalam Rupiah</small>
                            </div>
                        </div>
                    </div>

                    <!-- Condition & Status -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
                                    <option value="">Pilih Kondisi</option>
                                    <option value="baik" {{ old('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak-ringan" {{ old('kondisi') == 'rusak-ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak-berat" {{ old('kondisi') == 'rusak-berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                                @error('kondisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="">Pilih Status</option>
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

@section('script')
    <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Choices.js for select elements
            const selects = document.querySelectorAll('select');
            selects.forEach(select => {
                new Choices(select, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...',
                });
            });

            // Format number input for nilai_perolehan
            const nilaiInput = document.getElementById('nilai_perolehan');
            if (nilaiInput) {
                nilaiInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = value;
                });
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

            // Auto reload page after new lokasi/unit kerja added (from another tab)
            @if(session('new_lokasi_id') || session('new_unit_kerja_id'))
                // Show success message
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            @endif
        });
    </script>
@endsection