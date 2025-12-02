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
                <form id="createAssetSdmForm" method="POST" action="{{ route('asset-sdm.store') }}"
                    enctype="multipart/form-data">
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

                    <!-- Sertifikat Section -->
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary"><i class="ri-medal-line me-2"></i>Sertifikat SDM</h6>
                    <div class="alert alert-info">
                        <i class="ri-information-line me-2"></i>
                        <small>Tambahkan sertifikat yang dimiliki oleh SDM ini. Sertifikat akan membantu dalam identifikasi
                            kompetensi dan penilaian risiko.</small>
                    </div>

                    <div id="certificates-container">
                        <div class="certificate-item border rounded p-3 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Kompetensi <span class="text-danger">*</span></label>
                                        <select class="form-select" name="certificates[0][kompetensi_id]" required>
                                            <option value="">-- Pilih Kompetensi --</option>
                                            @foreach ($kompetensis as $kompetensi)
                                                <option value="{{ $kompetensi->id }}">{{ $kompetensi->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Sertifikat <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="certificates[0][nama]"
                                            placeholder="Misal: CompTIA Security+" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Lampiran</label>
                                        <input type="file" class="form-control" name="certificates[0][lampiran]"
                                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <small class="text-muted">PDF, JPG, PNG, DOC (max 2MB)</small>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-sm btn-danger w-100"
                                            onclick="this.closest('.certificate-item').remove()">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addCertificate()">
                        <i class="ri-add-line me-1"></i>Tambah Sertifikat
                    </button>

                    <!-- Identifikasi Risiko Section -->
                    <hr class="my-4">
                    <h6 class="mb-3 text-primary">
                        <i class="ri-shield-check-line me-2"></i>Identifikasi Risiko
                    </h6>
                    <div class="alert alert-info">
                        <i class="ri-information-line me-2"></i>
                        <small>Identifikasi risiko yang mungkin terjadi pada asset SDM ini, baik risiko positif (peluang)
                            maupun risiko negatif (ancaman).</small>
                    </div>

                    <div id="risks-container">
                        <div class="risk-item border rounded p-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Jenis</label>
                                        <select class="form-select" name="risk_assessments[0][jenis]">
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="Negatif">Negatif (Ancaman)</option>
                                            <option value="Positif">Positif (Peluang)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori Risiko</label>
                                        <select class="form-select" name="risk_assessments[0][kategori_risiko_id]">
                                            <option value="">-- Pilih Kategori Risiko --</option>
                                            @foreach ($kategoriRisiko as $kat)
                                                <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kejadian</label>
                                <textarea class="form-control" name="risk_assessments[0][kejadian]" rows="3"
                                    placeholder="Jelaskan potensi risiko yang mungkin terjadi..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Penyebab</label>
                                <textarea class="form-control" name="risk_assessments[0][penyebab]" rows="3"
                                    placeholder="Jelaskan penyebab atau faktor pemicu risiko..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Area Dampak</label>
                                <select class="form-select" name="risk_assessments[0][area_dampak_id]">
                                    <option value="">-- Pilih Area Dampak --</option>
                                    @foreach ($areaDampak as $area)
                                        <option value="{{ $area->id }}">{{ $area->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Level Dampak</label>
                                    <select class="form-select level-dampak-select"
                                        name="risk_assessments[0][level_dampak_id]" data-risk-index="0">
                                        <option value="">-- Pilih Level Dampak --</option>
                                        @foreach ($levelDampak as $dampak)
                                            <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}">
                                                {{ $dampak->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Level Kemungkinan <span
                                            class="text-muted">(Auto)</span></label>
                                    <input type="number" class="form-control level-kemungkinan-input"
                                        name="risk_assessments[0][level_kemungkinan_id]" readonly value="5"
                                        data-risk-index="0" style="background-color: #f8f9fa;">
                                    <small class="text-muted">Dihitung otomatis dari sertifikat kompetensi yang relevan
                                        dengan jabatan</small>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Besaran Risiko</label>
                                    <input type="number" class="form-control besaran-input"
                                        name="risk_assessments[0][besaran]" readonly value="0" data-risk-index="0">
                                    <small class="text-muted">Otomatis dihitung (Matriks : Kemungkinan x Dampak)</small>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Klasifikasi Risiko</label>
                                    <div class="d-flex align-items-center" style="height: 38px;">
                                        <span class="badge klasifikasi-badge" data-risk-index="0"
                                            style="background-color: #6c757d; color: #fff; padding: 8px 12px;">
                                            Tidak Terdefinisi
                                        </span>
                                    </div>
                                    <input type="hidden" class="klasifikasi-input"
                                        name="risk_assessments[0][klasifikasi]" value="" data-risk-index="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <hr class="my-4">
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
            const kompetensisData = @json($kompetensis);
            const kategoriRisikoData = @json($kategoriRisiko);
            const areaDampakData = @json($areaDampak);
            const levelDampakData = @json($levelDampak);
            const levelKemungkinanData = @json($levelKemungkinan ?? []);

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

            // --- Certificate and Risk Functions ---
            let certificateCount = 1;
            let riskCount = 1;

            // Function to calculate likelihood based on certificates and position
            function calculateLikelihood() {
                const jabatanId = document.getElementById('jabatan_id').value;

                if (!jabatanId) {
                    // Reset all likelihood values to 5 if no position selected
                    document.querySelectorAll('.level-kemungkinan-input').forEach(input => {
                        input.value = 5;
                        updateRiskCalculation(input.dataset.riskIndex);
                    });
                    return;
                }

                // Collect all certificate competencies
                const competencies = [];
                document.querySelectorAll('select[name*="[kompetensi_id]"]').forEach(select => {
                    if (select.value) {
                        competencies.push(select.value);
                    }
                });

                // Call API to calculate likelihood
                fetch('/api/calculate-likelihood', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify({
                            jabatan_id: parseInt(jabatanId),
                            kompetensi_ids: competencies.map(id => parseInt(id))
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.text();
                    })
                    .then(text => {
                        try {
                            const data = JSON.parse(text);
                            if (data.success) {
                                const likelihood = data.likelihood;
                                console.log('Likelihood calculated:', likelihood, 'Points:', data.points);
                                // Update all risk assessments with new likelihood
                                document.querySelectorAll('.level-kemungkinan-input').forEach(input => {
                                    input.value = likelihood;
                                    updateRiskCalculation(input.dataset.riskIndex);
                                });
                            } else {
                                console.error('API Error:', data);
                            }
                        } catch (e) {
                            console.error('JSON Parse Error:', e);
                            console.log('Response text:', text);
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        // Set default likelihood on error
                        document.querySelectorAll('.level-kemungkinan-input').forEach(input => {
                            input.value = 5;
                            updateRiskCalculation(input.dataset.riskIndex);
                        });
                    });
            }

            // Function to update risk calculation for specific index
            function updateRiskCalculation(riskIndex) {
                const kemungkinanInput = document.querySelector(
                    `.level-kemungkinan-input[data-risk-index="${riskIndex}"]`);
                const dampakSelect = document.querySelector(
                    `.level-dampak-select[data-risk-index="${riskIndex}"]`);

                if (!kemungkinanInput || !dampakSelect) return;

                const possibilityValue = parseInt(kemungkinanInput.value || 5);
                const selectedOption = dampakSelect.options[dampakSelect.selectedIndex];
                const impactValue = parseInt(selectedOption?.dataset?.nilai || 0);

                if (impactValue > 0) {
                    const besaran = calculateBesaran(possibilityValue, impactValue);
                    const klasifikasi = getKlasifikasi(besaran);
                    const badgeColor = getBadgeColor(klasifikasi);

                    const besaranInput = document.querySelector(
                        `.besaran-input[data-risk-index="${riskIndex}"]`);
                    if (besaranInput) besaranInput.value = besaran;

                    const klasifikasiBadge = document.querySelector(
                        `.klasifikasi-badge[data-risk-index="${riskIndex}"]`);
                    if (klasifikasiBadge) {
                        klasifikasiBadge.textContent = klasifikasi;
                        klasifikasiBadge.style.backgroundColor = badgeColor;
                        klasifikasiBadge.style.color = '#fff';
                    }

                    const klasifikasiInput = document.querySelector(
                        `.klasifikasi-input[data-risk-index="${riskIndex}"]`);
                    if (klasifikasiInput) klasifikasiInput.value = klasifikasi;
                }
            }

            // Risk calculation matrix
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

            function getKlasifikasi(besaran) {
                if (besaran >= 1 && besaran <= 5) return 'Sangat Rendah';
                if (besaran >= 6 && besaran <= 10) return 'Rendah';
                if (besaran >= 11 && besaran <= 15) return 'Sedang';
                if (besaran >= 16 && besaran <= 20) return 'Tinggi';
                if (besaran >= 21 && besaran <= 25) return 'Sangat Tinggi';
                return 'Tidak Terdefinisi';
            }

            function getBadgeColor(klasifikasi) {
                switch (klasifikasi) {
                    case 'Sangat Rendah':
                        return '#17a2b8';
                    case 'Rendah':
                        return '#28a745';
                    case 'Sedang':
                        return '#ffc107';
                    case 'Tinggi':
                        return '#fd7e14';
                    case 'Sangat Tinggi':
                        return '#dc3545';
                    default:
                        return '#6c757d';
                }
            }



            // Add Certificate function
            window.addCertificate = function() {
                const container = document.getElementById('certificates-container');

                // Generate kompetensi options
                const kompetensiOptions = kompetensisData.map(k =>
                    `<option value="${k.id}">${k.nama}</option>`
                ).join('');

                const certificateHtml = `
                    <div class="certificate-item border rounded p-3 mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Kompetensi <span class="text-danger">*</span></label>
                                    <select class="form-select" name="certificates[${certificateCount}][kompetensi_id]" required>
                                        <option value="">-- Pilih Kompetensi --</option>
                                        ${kompetensiOptions}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nama Sertifikat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="certificates[${certificateCount}][nama]" 
                                           placeholder="Misal: CompTIA Security+" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Lampiran</label>
                                    <input type="file" class="form-control" name="certificates[${certificateCount}][lampiran]" 
                                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                    <small class="text-muted">PDF, JPG, PNG, DOC (max 2MB)</small>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="button" class="btn btn-sm btn-danger w-100" 
                                            onclick="this.closest('.certificate-item').remove()">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', certificateHtml);

                // Initialize Choices.js for new select
                const newSelect = container.querySelector(
                    `select[name="certificates[${certificateCount}][kompetensi_id]"]`);
                if (newSelect) {
                    new Choices(newSelect, {
                        searchEnabled: true,
                        itemSelectText: '',
                        placeholder: true,
                        placeholderValue: '-- Pilih Kompetensi --'
                    });
                }

                certificateCount++;
            };

            // Add Risk function
            window.addRisk = function() {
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
                                    <label class="form-label">Jenis</label>
                                    <select class="form-select" name="risk_assessments[${riskCount}][jenis]">
                                        <option value="">-- Pilih Jenis --</option>
                                        <option value="Negatif">Negatif (Ancaman)</option>
                                        <option value="Positif">Positif (Peluang)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Kategori Risiko</label>
                                    <select class="form-select" name="risk_assessments[${riskCount}][kategori_risiko_id]">
                                        <option value="">-- Pilih Kategori Risiko --</option>
                                        @foreach ($kategoriRisiko as $kat)
                                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kejadian</label>
                            <textarea class="form-control" name="risk_assessments[${riskCount}][kejadian]" rows="3" 
                                      placeholder="Jelaskan potensi risiko yang mungkin terjadi..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Penyebab</label>
                            <textarea class="form-control" name="risk_assessments[${riskCount}][penyebab]" rows="3" 
                                      placeholder="Jelaskan penyebab atau faktor pemicu risiko..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Area Dampak</label>
                            <select class="form-select" name="risk_assessments[${riskCount}][area_dampak_id]">
                                <option value="">-- Pilih Area Dampak --</option>
                                @foreach ($areaDampak as $area)
                                    <option value="{{ $area->id }}">{{ $area->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Level Dampak</label>
                                <select class="form-select level-dampak-select" name="risk_assessments[${riskCount}][level_dampak_id]" data-risk-index="${riskCount}">
                                    <option value="">-- Pilih Level Dampak --</option>
                                    @foreach ($levelDampak as $dampak)
                                        <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}">{{ $dampak->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Level Kemungkinan <span class="text-muted">(Auto)</span></label>
                                <input type="number" class="form-control level-kemungkinan-input" 
                                       name="risk_assessments[${riskCount}][level_kemungkinan_id]" readonly value="5" data-risk-index="${riskCount}" 
                                       style="background-color: #f8f9fa;">
                                <small class="text-muted">Dihitung otomatis dari sertifikat kompetensi yang relevan dengan jabatan</small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Besaran Risiko</label>
                                <input type="number" class="form-control besaran-input" 
                                       name="risk_assessments[${riskCount}][besaran]" readonly value="0" data-risk-index="${riskCount}">
                                <small class="text-muted">Otomatis dihitung Otomatis dihitung</small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Klasifikasi Risiko</label>
                                <div class="d-flex align-items-center" style="height: 38px;">
                                    <span class="badge klasifikasi-badge" data-risk-index="${riskCount}" 
                                          style="background-color: #6c757d; color: #fff; padding: 8px 12px;">
                                        Tidak Terdefinisi
                                    </span>
                                </div>
                                <input type="hidden" class="klasifikasi-input" 
                                       name="risk_assessments[${riskCount}][klasifikasi]" value="" data-risk-index="${riskCount}">
                            </div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', riskHtml);

                // Initialize Choices.js for new selects
                const newSelects = [
                    container.querySelector(
                        `select[name="risk_assessments[${riskCount}][kategori_risiko_id]"]`),
                    container.querySelector(
                        `select[name="risk_assessments[${riskCount}][area_dampak_id]"]`),
                    container.querySelector(`.level-dampak-select[data-risk-index="${riskCount}"]`),
                    container.querySelector(`.level-kemungkinan-select[data-risk-index="${riskCount}"]`)
                ];

                newSelects.forEach(select => {
                    if (select) {
                        new Choices(select, {
                            searchEnabled: true,
                            itemSelectText: '',
                            placeholder: true,
                            placeholderValue: select.querySelector('option[value=""]')
                                ?.textContent || 'Pilih...'
                        });
                    }
                });

                riskCount++;
            };

            // Event listeners for likelihood calculation
            // Listen for jabatan changes
            document.getElementById('jabatan_id').addEventListener('change', function() {
                setTimeout(() => {
                    calculateLikelihood();
                }, 100);
            });

            // Listen for certificate kompetensi changes using event delegation
            document.addEventListener('change', function(e) {
                if (e.target.name && e.target.name.includes('[kompetensi_id]')) {
                    setTimeout(() => {
                        calculateLikelihood();
                    }, 100);
                }
            });

            // Listen for level dampak changes to recalculate besaran
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('level-dampak-select')) {
                    const riskIndex = e.target.dataset.riskIndex;
                    if (riskIndex) {
                        updateRiskCalculation(riskIndex);
                    }
                }
            });

            // Initial calculation on page load
            setTimeout(() => {
                calculateLikelihood();
            }, 500);
        });
    </script>
@endpush
