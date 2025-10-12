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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" id="kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="ti">TI</option>
                                    <option value="non-ti">Non-TI</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sub_kategori_id" class="form-label">Sub Kategori <span class="text-danger">*</span></label>
                                <select class="form-select" id="sub_kategori_id" name="sub_kategori_id" required>
                                    <option value="">Pilih Sub Kategori</option>
                                    @foreach($subKategoris as $subKategori)
                                        <option value="{{ $subKategori->id }}">{{ $subKategori->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lokasi_id" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-select" id="lokasi_id" name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($lokasis as $lokasi)
                                        <option value="{{ $lokasi->id }}">{{ $lokasi->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="penanggungjawab" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                                <select class="form-select" id="penanggungjawab" name="penanggungjawab" required>
                                    <option value="">Pilih Penanggung Jawab</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja <span class="text-danger">*</span></label>
                                <select class="form-select" id="unit_kerja_id" name="unit_kerja_id" required>
                                    <option value="">Pilih Unit Kerja</option>
                                    @foreach($unitKerjas as $unitKerja)
                                        <option value="{{ $unitKerja->id }}">{{ $unitKerja->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="vendor_id" class="form-label">Vendor <span class="text-danger">*</span></label>
                                <select class="form-select" id="vendor_id" name="vendor_id" required>
                                    <option value="">Pilih Vendor</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">{{ $vendor->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_perolehan" name="tanggal_perolehan" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nilai_perolehan" class="form-label">Nilai Perolehan (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="nilai_perolehan" name="nilai_perolehan" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-select" id="kondisi" name="kondisi" required>
                                    <option value="">Pilih Kondisi</option>
                                    <option value="baik">Baik</option>
                                    <option value="rusak-ringan">Rusak Ringan</option>
                                    <option value="rusak-berat">Rusak Berat</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="end-of-life">End of Life</option>
                                    <option value="akan-dihapus">Akan Dihapus</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_file" class="form-label">Lampiran File</label>
                                <input type="file" class="form-control" id="lampiran_file" name="lampiran_file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <small class="text-muted">Format: JPG, PNG, PDF, DOC, DOCX (Max: 2MB)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lampiran_link" class="form-label">Lampiran Link</label>
                                <input type="url" class="form-control" id="lampiran_link" name="lampiran_link" placeholder="https://example.com">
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
                });
            });

            // Handle form submission
            document.getElementById('createAssetForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('/api/assets', {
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
                        alert('Asset created successfully!');
                        window.location.href = '/assets';
                    } else {
                        alert('Error creating asset: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error creating asset');
                });
            });
        });
    </script>
@endsection