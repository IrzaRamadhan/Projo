@extends('partials.layouts.master')

@section('title', 'Edit Asset SDM | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Edit Asset SDM')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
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
                    <h6 class="mb-0">Edit Asset SDM: {{ $assetSdm->nama_asset }}</h6>
                    <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form id="editAssetSdmForm" method="POST" action="{{ route('asset-sdm.update', $assetSdm->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Basic Asset Information -->
                    <h6 class="mb-3 text-primary">Informasi Dasar Asset</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_asset" class="form-label">Nama Asset <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_asset') is-invalid @enderror"
                                    id="nama_asset" name="nama_asset" value="{{ old('nama_asset', $assetSdm->nama_asset) }}"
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
                                    <option value="ti"
                                        {{ old('kategori', $assetSdm->kategori) == 'ti' ? 'selected' : '' }}>TI (Teknologi
                                        Informasi)</option>
                                    <option value="non-ti"
                                        {{ old('kategori', $assetSdm->kategori) == 'non-ti' ? 'selected' : '' }}>Non-TI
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
                                    name="dinas_id" disabled>
                                    <option value="">-- Pilih Dinas --</option>
                                    @foreach ($dinas as $d)
                                        <option value="{{ $d->id }}"
                                            {{ old('dinas_id', $assetSdm->unitKerja->dinas_id ?? '') == $d->id ? 'selected' : '' }}>
                                            {{ $d->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Dinas otomatis sesuai dengan unit kerja yang dipilih</small>
                                @error('dinas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_kerja_id" class="form-label">Unit Kerja <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('unit_kerja_id') is-invalid @enderror" id="unit_kerja_id"
                                    name="unit_kerja_id" required>
                                    <option value="">-- Pilih Unit Kerja --</option>
                                    @foreach ($unitKerjas as $uk)
                                        <option value="{{ $uk->id }}" data-dinas-id="{{ $uk->dinas_id }}"
                                            {{ old('unit_kerja_id', $assetSdm->unit_kerja_id) == $uk->id ? 'selected' : '' }}>
                                            {{ $uk->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_kerja_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Pilih unit kerja untuk asset ini</small>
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
                                    value="@if ($assetSdm->status == 'pending') Pending (Menunggu Persetujuan)
                                          @elseif($assetSdm->status == 'aktif') Aktif
                                          @elseif($assetSdm->status == 'ditolak') Ditolak
                                          @elseif($assetSdm->status == 'pemeliharaan') Pemeliharaan
                                          @elseif($assetSdm->status == 'non_aktif') Non-Aktif
                                          @elseif($assetSdm->status == 'dihapus') Dihapus
                                          @else {{ ucfirst($assetSdm->status) }} @endif"
                                    readonly disabled style="background-color: #e9ecef;">
                                <small class="text-muted">Status tidak dapat diubah melalui form edit. Gunakan tombol
                                    action yang sesuai.</small>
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
                                    id="nip" name="nip"
                                    value="{{ old('nip', $assetSdm->assetSdm->nip ?? '') }}" placeholder="Masukkan NIP">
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
                                    @foreach ($jabatans as $jabatan)
                                        <option value="{{ $jabatan->id }}"
                                            {{ old('jabatan_id', $assetSdm->assetSdm->jabatan_id ?? '') == $jabatan->id ? 'selected' : '' }}>
                                            {{ $jabatan->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jabatan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3"
                                    placeholder="Masukkan catatan tambahan">{{ old('catatan', $assetSdm->assetSdm->catatan ?? '') }}</textarea>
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
                        <small>Tambahkan sertifikat yang dimiliki oleh SDM ini. Sertifikat akan membantu dalam identifikasi kompetensi dan penilaian risiko.</small>
                    </div>

                    <div id="certificates-container">
                        @forelse($assetSdm->assetSdm->sertifikat ?? [] as $index => $cert)
                        <div class="certificate-item border rounded p-3 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Kompetensi <span class="text-danger">*</span></label>
                                        <select class="form-select" name="certificates[{{ $index }}][kompetensi_id]" required>
                                            <option value="">-- Pilih Kompetensi --</option>
                                            @foreach($kompetensis as $kompetensi)
                                                <option value="{{ $kompetensi->id }}" {{ $cert->kompetensi_id == $kompetensi->id ? 'selected' : '' }}>
                                                    {{ $kompetensi->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Sertifikat <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="certificates[{{ $index }}][nama]" 
                                               value="{{ $cert->nama }}" placeholder="Misal: CompTIA Security+" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Lampiran</label>
                                        <input type="file" class="form-control" name="certificates[{{ $index }}][lampiran]" 
                                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        @if($cert->lampiran)
                                        <small class="text-muted">File saat ini: <a href="{{ Storage::url($cert->lampiran) }}" target="_blank">Lihat</a></small>
                                        @endif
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
                        @empty
                        @endforelse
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
                        <small>Identifikasi risiko yang mungkin terjadi pada asset SDM ini, baik risiko positif (peluang) maupun risiko negatif (ancaman).</small>
                    </div>

                    <div id="risks-container">
                        @forelse($assetSdm->risikoPenilaians ?? [] as $index => $risk)
                        <div class="risk-item border rounded p-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori Risiko</label>
                                        <select class="form-select" name="risk_assessments[{{ $index }}][kategori_risiko_id]">
                                            <option value="">-- Pilih Kategori Risiko --</option>
                                            @foreach ($kategoriRisiko as $kat)
                                                <option value="{{ $kat->id }}" {{ $risk->kategori_risiko_id == $kat->id ? 'selected' : '' }}>
                                                    {{ $kat->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kejadian</label>
                                <textarea class="form-control" name="risk_assessments[{{ $index }}][kejadian]" rows="3" 
                                          placeholder="Jelaskan potensi risiko yang mungkin terjadi...">{{ $risk->kejadian }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Penyebab</label>
                                <textarea class="form-control" name="risk_assessments[{{ $index }}][penyebab]" rows="3" 
                                          placeholder="Jelaskan penyebab atau faktor pemicu risiko...">{{ $risk->penyebab }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Area Dampak</label>
                                <select class="form-select" name="risk_assessments[{{ $index }}][area_dampak_id]">
                                    <option value="">-- Pilih Area Dampak --</option>
                                    @foreach ($areaDampak as $area)
                                        <option value="{{ $area->id }}" {{ $risk->area_dampak_id == $area->id ? 'selected' : '' }}>
                                            {{ $area->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Level Dampak</label>
                                    <select class="form-select level-dampak-select" name="risk_assessments[{{ $index }}][level_dampak_id]" data-risk-index="{{ $index }}">
                                        <option value="">-- Pilih Level Dampak --</option>
                                        @foreach ($levelDampak as $dampak)
                                            <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}" 
                                                {{ $risk->level_dampak_id == $dampak->id ? 'selected' : '' }}>
                                                {{ $dampak->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Level Kemungkinan</label>
                                    <select class="form-select level-kemungkinan-select" name="risk_assessments[{{ $index }}][level_kemungkinan_id]" data-risk-index="{{ $index }}">
                                        <option value="">-- Pilih Level Kemungkinan --</option>
                                        @foreach ($levelKemungkinan as $kemungkinan)
                                            <option value="{{ $kemungkinan->id }}" data-nilai="{{ $kemungkinan->nilai }}"
                                                {{ $risk->level_kemungkinan_id == $kemungkinan->id ? 'selected' : '' }}>
                                                {{ $kemungkinan->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Besaran Risiko</label>
                                    <input type="text" class="form-control besaran-display" readonly 
                                           data-risk-index="{{ $index }}" style="background-color: #e9ecef;">
                                    <small class="text-muted">Otomatis dihitung</small>
                                </div>
                            </div>

                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="this.closest('.risk-item').remove()">
                                <i class="ri-delete-bin-line me-1"></i>Hapus Risiko
                            </button>
                        </div>
                        @empty
                        @endforelse
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addRisk()">
                        <i class="ri-add-line me-1"></i>Tambah Risiko
                    </button>

                    <!-- Action Buttons -->
                    <hr class="my-4">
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data from backend
            const unitKerjaData = @json($unitKerjas);
            const userRole = @json($userRole);
            const kompetensisData = @json($kompetensis);
            const kategoriRisikoData = @json($kategoriRisiko);
            const areaDampakData = @json($areaDampak);
            const levelDampakData = @json($levelDampak);
            const levelKemungkinanData = @json($levelKemungkinan ?? []);

            let certificateCount = {{ count($assetSdm->assetSdm->sertifikat ?? []) }};
            let riskCount = {{ count($assetSdm->risikoPenilaians ?? []) }};

            // Initialize Choices.js for select elements
            let choicesInstances = {};
            const selects = document.querySelectorAll('select');
            selects.forEach(select => {
                choicesInstances[select.id] = new Choices(select, {
                    searchEnabled: true,
                    itemSelectText: '',
                    placeholder: true,
                    placeholderValue: select.querySelector('option[value=""]')?.textContent ||
                        'Pilih...'
                });
            });

            // Handle Unit Kerja change to update Dinas display
            const dinasSelect = document.getElementById('dinas_id');
            const unitKerjaSelect = document.getElementById('unit_kerja_id');

            if (unitKerjaSelect && dinasSelect) {
                unitKerjaSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const dinasId = selectedOption.getAttribute('data-dinas-id');

                    if (dinasId && choicesInstances['dinas_id']) {
                        choicesInstances['dinas_id'].setChoiceByValue(dinasId);
                    }
                });
            }

            // Add Certificate function
            window.addCertificate = function() {
                const container = document.getElementById('certificates-container');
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
                const newSelect = container.querySelector(`select[name="certificates[${certificateCount}][kompetensi_id]"]`);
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
                const kategoriOptions = kategoriRisikoData.map(k => 
                    `<option value="${k.id}">${k.nama}</option>`
                ).join('');
                const areaOptions = areaDampakData.map(a => 
                    `<option value="${a.id}">${a.nama}</option>`
                ).join('');
                const dampakOptions = levelDampakData.map(d => 
                    `<option value="${d.id}" data-nilai="${d.nilai}">${d.nama}</option>`
                ).join('');
                const kemungkinanOptions = levelKemungkinanData.map(k => 
                    `<option value="${k.id}" data-nilai="${k.nilai}">${k.nama}</option>`
                ).join('');
                
                const riskHtml = `
                    <div class="risk-item border rounded p-3 mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Kategori Risiko</label>
                                    <select class="form-select" name="risk_assessments[${riskCount}][kategori_risiko_id]">
                                        <option value="">-- Pilih Kategori Risiko --</option>
                                        ${kategoriOptions}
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
                                ${areaOptions}
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Level Dampak</label>
                                <select class="form-select level-dampak-select" name="risk_assessments[${riskCount}][level_dampak_id]" data-risk-index="${riskCount}">
                                    <option value="">-- Pilih Level Dampak --</option>
                                    ${dampakOptions}
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Level Kemungkinan</label>
                                <select class="form-select level-kemungkinan-select" name="risk_assessments[${riskCount}][level_kemungkinan_id]" data-risk-index="${riskCount}">
                                    <option value="">-- Pilih Level Kemungkinan --</option>
                                    ${kemungkinanOptions}
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Besaran Risiko</label>
                                <input type="text" class="form-control besaran-display" readonly 
                                       data-risk-index="${riskCount}" style="background-color: #e9ecef;">
                                <small class="text-muted">Otomatis dihitung</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger" 
                                onclick="this.closest('.risk-item').remove()">
                            <i class="ri-delete-bin-line me-1"></i>Hapus Risiko
                        </button>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', riskHtml);
                
                // Initialize Choices.js for new selects
                const newSelects = [
                    container.querySelector(`select[name="risk_assessments[${riskCount}][kategori_risiko_id]"]`),
                    container.querySelector(`select[name="risk_assessments[${riskCount}][area_dampak_id]"]`),
                    container.querySelector(`.level-dampak-select[data-risk-index="${riskCount}"]`),
                    container.querySelector(`.level-kemungkinan-select[data-risk-index="${riskCount}"]`)
                ];
                
                newSelects.forEach(select => {
                    if (select) {
                        new Choices(select, {
                            searchEnabled: true,
                            itemSelectText: '',
                            placeholder: true,
                            placeholderValue: select.querySelector('option[value=""]')?.textContent || 'Pilih...'
                        });
                    }
                });
                
                attachRiskCalculation(riskCount);
                riskCount++;
            };

            // Risk calculation
            function calculateBesaran(dampakNilai, kemungkinanNilai) {
                return dampakNilai * kemungkinanNilai;
            }

            function attachRiskCalculation(index) {
                const dampakSelect = document.querySelector(`.level-dampak-select[data-risk-index="${index}"]`);
                const kemungkinanSelect = document.querySelector(`.level-kemungkinan-select[data-risk-index="${index}"]`);
                const besaranDisplay = document.querySelector(`.besaran-display[data-risk-index="${index}"]`);

                function updateBesaran() {
                    const dampakOption = dampakSelect?.options[dampakSelect.selectedIndex];
                    const kemungkinanOption = kemungkinanSelect?.options[kemungkinanSelect.selectedIndex];
                    
                    const dampakNilai = parseInt(dampakOption?.dataset.nilai || 0);
                    const kemungkinanNilai = parseInt(kemungkinanOption?.dataset.nilai || 0);

                    if (dampakNilai && kemungkinanNilai) {
                        const besaran = calculateBesaran(dampakNilai, kemungkinanNilai);
                        if (besaranDisplay) besaranDisplay.value = besaran;
                    } else {
                        if (besaranDisplay) besaranDisplay.value = '';
                    }
                }

                dampakSelect?.addEventListener('change', updateBesaran);
                kemungkinanSelect?.addEventListener('change', updateBesaran);
                
                // Initial calculation
                updateBesaran();
            }

            // Attach calculation to existing risks
            document.querySelectorAll('.level-dampak-select').forEach(select => {
                const index = select.dataset.riskIndex;
                attachRiskCalculation(index);
            });

            // Form submission with loading state
            const form = document.getElementById('editAssetSdmForm');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML =
                    '<i class="ri-loader-4-line spinner-border spinner-border-sm me-1"></i>Menyimpan...';
            });
        });
    </script>
@endpush
