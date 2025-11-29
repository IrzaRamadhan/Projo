@extends('partials.layouts.master')

@section('title', 'Create Asset SDM | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Tambah Asset SDM')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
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
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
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
                                <label for="nama_asset" class="form-label">Nama Asset <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_asset') is-invalid @enderror"
                                    id="nama_asset" name="nama_asset" value="{{ old('nama_asset') }}"
                                    placeholder="Masukkan nama asset SDM" required>
                                @error('nama_asset')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori"
                                    name="kategori" required>
                                    <option value="ti" {{ old('kategori') == 'ti' ? 'selected' : '' }}>TI (Teknologi
                                        Informasi)</option>
                                    <option value="non-ti" {{ old('kategori') == 'non-ti' ? 'selected' : '' }}>Non-TI
                                    </option>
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
                                <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                                <select class="form-select @error('dinas_id') is-invalid @enderror" id="dinas_id"
                                    name="dinas_id"
                                    {{ in_array($userRole, ['admin dinas', 'opd']) ? 'readonly disabled' : '' }} required>
                                    <option value="">-- Pilih Dinas --</option>
                                    @foreach ($dinas as $d)
                                        <option value="{{ $d->id }}"
                                            {{ old('dinas_id', $userDinasId) == $d->id ? 'selected' : '' }}>
                                            {{-- * TODO: Field removed from migration --}}
                                            {{ $d->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @if (in_array($userRole, ['admin dinas', 'opd']))
                                    <input type="hidden" name="dinas_id" value="{{ $userDinasId }}">
                                    <small class="text-muted">Dinas otomatis sesuai dengan OPD Anda</small>
                                @else
                                    <small class="text-muted">Pilih dinas terlebih dahulu</small>
                                @endif
                                @error('dinas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja</label>
                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror" id="unit_kerja_id"
                                    name="unit_kerja_id">
                                    @foreach ($unitKerjas as $uk)
                                        <option value="{{ $uk->id }}"
                                            {{ old('unit_kerja_id') == $uk->id ? 'selected' : '' }}>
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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan (Bulan)</label>
                                <select class="form-select @error('periode_pemeliharaan') is-invalid @enderror"
                                    id="periode_pemeliharaan" name="periode_pemeliharaan" disabled>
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
                                <input type="text" class="form-control" id="status"
                                    value="Pending (Menunggu Persetujuan)" readonly disabled
                                    style="background-color: #e9ecef;">
                                <small class="text-muted">Status awal asset adalah pending, menunggu persetujuan
                                    verifikator</small>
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
                                <input type="text" class="form-control @error('nip') is-invalid @enderror"
                                    id="nip" name="nip" value="{{ old('nip') }}"
                                    placeholder="Masukkan NIP">
                                @error('nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jabatan_id" class="form-label">Jabatan</label>
                                <select class="form-select @error('jabatan_id') is-invalid @enderror" id="jabatan_id"
                                    name="jabatan_id">
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach ($jabatans as $jab)
                                        <option value="{{ $jab->id }}"
                                            {{ old('jabatan_id') == $jab->id ? 'selected' : '' }}>
                                            {{ $jab->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jabatan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja</label>
                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror"
                                    id="unit_kerja_id" name="unit_kerja_id">
                                    @foreach ($unitKerjas as $uk)
                                        <option value="{{ $uk->id }}"
                                            {{ old('unit_kerja_id') == $uk->id ? 'selected' : '' }}>
                                            {{ $uk->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_kerja_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div> --}}

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3"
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
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let map = null;
            let marker = null;

            // Data from backend
            const unitKerjaData = @json($unitKerjas);
            const userRole = @json($userRole);

            // Initialize Choices.js for select elements
            let choicesInstances = {};
            let dinasChoiceInstance = null;
            let unitKerjaChoiceInstance = null;

            const selects = document.querySelectorAll('select');
            const dinasSelectElement = document.getElementById('dinas_id');
            const unitKerjaSelectElement = document.getElementById('unit_kerja_id');

            selects.forEach(select => {
                if (select.disabled) return;

                // Unit Kerja select - initialize with Choices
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

                // Determine placeholder based on select field
                let placeholderText = 'Pilih...';
                const label = document.querySelector(`label[for="${select.id}"]`);
                if (label) {
                    placeholderText = label.textContent.replace('*', '').trim();
                }

                const choiceInstance = new Choices(select, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    placeholderValue: placeholderText,
                    shouldSort: false
                });

                choicesInstances[select.id] = choiceInstance;

                // Store dinas choice instance for later use
                if (select.id === 'dinas_id') {
                    dinasChoiceInstance = choiceInstance;
                }
            });

            // Handle Dinas change to filter Unit Kerja
            if (dinasSelectElement && unitKerjaSelectElement && unitKerjaChoiceInstance) {
                // Disable dinas for OPD roles
                if (['admin dinas', 'opd'].includes(userRole)) {
                    if (dinasChoiceInstance) {
                        dinasChoiceInstance.disable();
                    }
                }

                // Filter unit kerja when dinas changes
                dinasSelectElement.addEventListener('change', function() {
                    updateUnitKerjaOptions(this.value);
                });

                // Initial load - filter unit kerja if dinas is already selected
                // Use setTimeout to ensure Choices.js is fully initialized
                setTimeout(() => {
                    if (dinasSelectElement.value) {
                        updateUnitKerjaOptions(dinasSelectElement.value);
                    }
                }, 100);
            }

            function updateUnitKerjaOptions(dinasId) {
                if (!unitKerjaChoiceInstance || !dinasId) {
                    // Clear unit kerja if no dinas selected
                    if (unitKerjaChoiceInstance) {
                        unitKerjaChoiceInstance.clearStore();
                        unitKerjaChoiceInstance.setChoices([{
                            value: '',
                            label: 'Pilih Dinas terlebih dahulu',
                            selected: true,
                            disabled: true
                        }], 'value', 'label', true);
                    }
                    return;
                }

                // Filter unit kerja by dinas
                const filteredUnitKerja = unitKerjaData.filter(uk => uk.dinas_id == dinasId);

                // Get current value before clearing
                const currentValue = unitKerjaSelectElement.value;

                // Clear and rebuild choices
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

                // Restore value if it's still valid
                if (currentValue && filteredUnitKerja.some(uk => uk.id == currentValue)) {
                    unitKerjaChoiceInstance.setChoiceByValue(currentValue);
                }
            }

            // Form submission with loading state
            const form = document.getElementById('createAssetSdmForm');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
            });
        });
    </script>
@endpush
