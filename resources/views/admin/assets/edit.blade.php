@extends('partials.layouts.master')

@section('title', 'Edit Asset | Arise Digital App')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endsection
@section('title-sub', 'Asset Management')
@section('pagetitle', 'Edit Asset')
@section('content')

    <!-- Begin page -->
    <div id="layout-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Edit Asset #{{ $asset->id }}</h6>
                    <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Details
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="editAssetForm" enctype="multipart/form-data" method="POST" action="{{ route('assets.update', $asset->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Asset Identification Fields -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="kode_bmd" class="form-label">Kode BMD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_bmd') is-invalid @enderror" 
                                       id="kode_bmd" name="kode_bmd" value="{{ old('kode_bmd', $asset->kode_bmd) }}" 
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
                                       id="nomor_seri" name="nomor_seri" value="{{ old('nomor_seri', $asset->nomor_seri) }}" 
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
                                       id="nama_aset" name="nama_aset" value="{{ old('nama_aset', $asset->nama_aset) }}" 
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
                                    <option value="ti" {{ old('kategori', $asset->kategori) === 'ti' ? 'selected' : '' }}>TI</option>
                                    <option value="non-ti" {{ old('kategori', $asset->kategori) === 'non-ti' ? 'selected' : '' }}>Non-TI</option>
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
                                        <option value="{{ $subKategori->id }}" {{ old('sub_kategori_id', $asset->sub_kategori_id) == $subKategori->id ? 'selected' : '' }}>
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
                                        <option value="{{ $lokasi->id }}" {{ old('lokasi_id', $asset->lokasi_id) == $lokasi->id ? 'selected' : '' }}>
                                            {{ $lokasi->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="penanggungjawab" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                                <select class="form-select @error('penanggungjawab') is-invalid @enderror" id="penanggungjawab" name="penanggungjawab" required>
                                    <option value="">Pilih Penanggung Jawab</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('penanggungjawab', $asset->penanggungjawab) == $user->id ? 'selected' : '' }}>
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
                                        <option value="{{ $unitKerja->id }}" {{ old('unit_kerja_id', $asset->unit_kerja_id) == $unitKerja->id ? 'selected' : '' }}>
                                            {{ $unitKerja->name }}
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
                                <label for="vendor_id" class="form-label">Vendor <span class="text-danger">*</span></label>
                                <select class="form-select @error('vendor_id') is-invalid @enderror" id="vendor_id" name="vendor_id" required>
                                    <option value="">Pilih Vendor</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('vendor_id', $asset->vendor_id) == $vendor->id ? 'selected' : '' }}>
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
                                <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_perolehan" name="tanggal_perolehan" 
                                       value="{{ $asset->tanggal_perolehan->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nilai_perolehan" class="form-label">Nilai Perolehan (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_perolehan" name="nilai_perolehan" 
                                       value="{{ $asset->nilai_perolehan }}" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="kondisi" name="kondisi" required>
                                    <option value="">Pilih Kondisi</option>
                                    <option value="baik" {{ $asset->kondisi === 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak-ringan" {{ $asset->kondisi === 'rusak-ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak-berat" {{ $asset->kondisi === 'rusak-berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="aktif" {{ $asset->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="maintenance" {{ $asset->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="end-of-life" {{ $asset->status === 'end-of-life' ? 'selected' : '' }}>End of Life</option>
                                    <option value="akan-dihapus" {{ $asset->status === 'akan-dihapus' ? 'selected' : '' }}>Akan Dihapus</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_file" class="form-label">Lampiran File</label>
                                @if($asset->lampiran_file)
                                    <div class="mb-2">
                                        <small class="text-muted">Current file: 
                                            <a href="{{ asset('storage/' . $asset->lampiran_file) }}" target="_blank">
                                                {{ basename($asset->lampiran_file) }}
                                            </a>
                                        </small>
                                    </div>
                                @endif
                                <input type="file" class="form-control" id="lampiran_file" name="lampiran_file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <small class="text-muted">Format: JPG, PNG, PDF, DOC, DOCX (Max: 2MB). Leave empty to keep current file.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_link" class="form-label">Lampiran Link</label>
                                <input type="url" class="form-control" id="lampiran_link" name="lampiran_link" 
                                       value="{{ $asset->lampiran_link }}" placeholder="https://example.com">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Update Asset
                        </button>
                        <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-outline-secondary">Cancel</a>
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
                });
            });

            // Handle form submission
            document.getElementById('editAssetForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch(`/api/assets/{{ $asset->id }}`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Asset updated successfully!');
                        window.location.href = '/assets/{{ $asset->id }}';
                    } else {
                        alert('Error updating asset: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating asset');
                });
            });
        });
    </script>
@endsection