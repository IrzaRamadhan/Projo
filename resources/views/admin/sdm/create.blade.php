@extends('partials.layouts.master')

@section('title', 'Tambah SDM | Arise Digital App')

@section('title-sub', 'SDM Management')
@section('pagetitle', 'Tambah SDM Baru')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Tambah SDM Baru</h5>
                <a href="{{ route('sdm.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('sdm.store') }}">
                @csrf
                
                <!-- Informasi Dasar -->
                <h6 class="mb-3 text-primary"><i class="ri-user-line me-2"></i>Informasi Dasar</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_sdm" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_sdm') is-invalid @enderror" 
                                   id="nama_sdm" name="nama_sdm" value="{{ old('nama_sdm') }}" 
                                   placeholder="Masukkan nama lengkap" required>
                            @error('nama_sdm')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control @error('nip') is-invalid @enderror" 
                                   id="nip" name="nip" value="{{ old('nip') }}" 
                                   placeholder="Kosongkan jika Non-ASN">
                            <small class="text-muted">Kosongkan jika Non-ASN</small>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" 
                                   id="jabatan" name="jabatan" value="{{ old('jabatan') }}" 
                                   placeholder="Misal: Staff IT" required>
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="unit_kerja" class="form-label">Unit Kerja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('unit_kerja') is-invalid @enderror" 
                                   id="unit_kerja" name="unit_kerja" value="{{ old('unit_kerja') }}" 
                                   placeholder="Misal: Seksi IT" required>
                            @error('unit_kerja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                            <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                    id="dinas_id" name="dinas_id" required>
                                <option value="">Pilih Dinas...</option>
                                @foreach($dinas as $d)
                                    <option value="{{ $d->id }}" {{ old('dinas_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('dinas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Status dan Pendidikan -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-file-list-line me-2"></i>Status & Pendidikan</h6>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status_kepegawaian" class="form-label">Status Kepegawaian <span class="text-danger">*</span></label>
                            <select class="form-select @error('status_kepegawaian') is-invalid @enderror" 
                                    id="status_kepegawaian" name="status_kepegawaian" required>
                                <option value="">Pilih Status...</option>
                                <option value="ASN" {{ old('status_kepegawaian') == 'ASN' ? 'selected' : '' }}>ASN</option>
                                <option value="Non-ASN" {{ old('status_kepegawaian') == 'Non-ASN' ? 'selected' : '' }}>Non-ASN</option>
                                <option value="Kontrak" {{ old('status_kepegawaian') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                <option value="Magang" {{ old('status_kepegawaian') == 'Magang' ? 'selected' : '' }}>Magang</option>
                            </select>
                            @error('status_kepegawaian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="tingkat_pendidikan" class="form-label">Tingkat Pendidikan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tingkat_pendidikan') is-invalid @enderror" 
                                   id="tingkat_pendidikan" name="tingkat_pendidikan" value="{{ old('tingkat_pendidikan') }}" 
                                   placeholder="Misal: S1 Informatika" required>
                            @error('tingkat_pendidikan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="pengalaman_kerja" class="form-label">Pengalaman Kerja (tahun) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('pengalaman_kerja') is-invalid @enderror" 
                                   id="pengalaman_kerja" name="pengalaman_kerja" value="{{ old('pengalaman_kerja', 0) }}" 
                                   min="0" required>
                            @error('pengalaman_kerja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Kompetensi -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-award-line me-2"></i>Kompetensi</h6>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="kompetensi" class="form-label">Kompetensi</label>
                            <textarea class="form-control @error('kompetensi') is-invalid @enderror" 
                                      id="kompetensi" name="kompetensi" rows="3" 
                                      placeholder="Misal: Administrasi Server, Keamanan Data, Network Management">{{ old('kompetensi') }}</textarea>
                            @error('kompetensi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Sertifikat -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-medal-line me-2"></i>Sertifikat</h6>
                <div class="alert alert-info">
                    <i class="ri-information-line me-2"></i>
                    <small>Tambahkan sertifikat yang dimiliki oleh SDM ini. Sertifikat akan membantu dalam identifikasi kompetensi dan penilaian risiko.</small>
                </div>

                <div id="certificates-container">
                    <div class="certificate-item border rounded p-3 mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nama Sertifikat</label>
                                    <input type="text" class="form-control" name="certificates[0][nama]" 
                                           placeholder="Misal: CompTIA Security+">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Lembaga Penerbit</label>
                                    <input type="text" class="form-control" name="certificates[0][lembaga]" 
                                           placeholder="Misal: CompTIA">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label class="form-label">Tahun Terbit</label>
                                    <input type="number" class="form-control" name="certificates[0][tahun_terbit]" 
                                           placeholder="2023" min="1990" max="2099">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label class="form-label">Masa Berlaku</label>
                                    <input type="date" class="form-control" name="certificates[0][masa_berlaku]">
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

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea class="form-control" name="certificates[0][keterangan]" rows="2" 
                                              placeholder="Keterangan tambahan tentang sertifikat (opsional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addCertificate()">
                    <i class="ri-add-line me-1"></i>Tambah Sertifikat
                </button>

                <hr class="my-4">

                <!-- Identifikasi Risiko -->
                <h6 class="mb-3 text-primary">
                    <i class="ri-shield-check-line me-2"></i>Identifikasi Risiko SDM
                </h6>
                <div class="alert alert-info">
                    <i class="ri-information-line me-2"></i>
                    <small>Identifikasi risiko yang mungkin terjadi terkait dengan SDM ini, seperti risiko kehilangan kompetensi kunci, risiko keamanan data, atau risiko operasional lainnya.</small>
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
                                        @if(isset($kategoriRisiko))
                                            @foreach ($kategoriRisiko as $kat)
                                                <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                            @endforeach
                                        @endif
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
                                @if(isset($areaDampak))
                                    @foreach ($areaDampak as $area)
                                        <option value="{{ $area->id }}">{{ $area->nama }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Level Dampak</label>
                                <select class="form-select level-dampak-select" name="risk_assessments[0][level_dampak_id]" data-risk-index="0">
                                    <option value="">-- Pilih Level Dampak --</option>
                                    @if(isset($levelDampak))
                                        @foreach ($levelDampak as $dampak)
                                            <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}">{{ $dampak->nama }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Level Kemungkinan</label>
                                <input type="number" class="form-control level-kemungkinan-input" 
                                       name="risk_assessments[0][level_kemungkinan_id]" readonly value="1" data-risk-index="0">
                                <small class="text-muted">Default: 1</small>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Besaran Risiko</label>
                                <input type="number" class="form-control besaran-input" 
                                       name="risk_assessments[0][besaran]" readonly value="0" data-risk-index="0">
                                <small class="text-muted">Otomatis dihitung</small>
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

                <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addRisk()">
                    <i class="ri-add-line me-1"></i>Tambah Risiko
                </button>

                <hr class="my-4">

                <!-- Status Sistem -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-settings-line me-2"></i>Status Sistem</h6>
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="peran_sistem" class="form-label">Peran Sistem <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('peran_sistem') is-invalid @enderror" 
                                   id="peran_sistem" name="peran_sistem" value="{{ old('peran_sistem') }}" 
                                   placeholder="Misal: User Dinas" required>
                            @error('peran_sistem')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="tingkat_risiko_sdm" class="form-label">Tingkat Risiko <span class="text-danger">*</span></label>
                            <select class="form-select @error('tingkat_risiko_sdm') is-invalid @enderror" 
                                    id="tingkat_risiko_sdm" name="tingkat_risiko_sdm" required>
                                <option value="">Pilih Tingkat Risiko...</option>
                                <option value="Low" {{ old('tingkat_risiko_sdm') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('tingkat_risiko_sdm') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('tingkat_risiko_sdm') == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('tingkat_risiko_sdm')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="status_sdm" class="form-label">Status SDM <span class="text-danger">*</span></label>
                            <select class="form-select @error('status_sdm') is-invalid @enderror" 
                                    id="status_sdm" name="status_sdm" required>
                                <option value="">Pilih Status...</option>
                                <option value="Aktif" {{ old('status_sdm') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Tidak Aktif" {{ old('status_sdm') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="Mutasi" {{ old('status_sdm') == 'Mutasi' ? 'selected' : '' }}>Mutasi</option>
                                <option value="Pensiun" {{ old('status_sdm') == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
                            </select>
                            @error('status_sdm')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="tanggal_bergabung" class="form-label">Tanggal Bergabung <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_bergabung') is-invalid @enderror" 
                                   id="tanggal_bergabung" name="tanggal_bergabung" value="{{ old('tanggal_bergabung') }}" required>
                            @error('tanggal_bergabung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Asset Assignment -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-briefcase-line me-2"></i>Asset Yang Dipegang (Opsional)</h6>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="asset_parent_id" class="form-label">Asset</label>
                            <select class="form-select @error('asset_parent_id') is-invalid @enderror" 
                                    id="asset_parent_id" name="asset_parent_id">
                                <option value="">Tidak ada asset yang dipegang</option>
                                @foreach($assets as $asset)
                                    <option value="{{ $asset->id }}" {{ old('asset_parent_id') == $asset->id ? 'selected' : '' }}>
                                        {{ $asset->nama_aset }} - {{ $asset->kode_bmd }}
                                    </option>
                                @endforeach
                            </select>
                            @error('asset_parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="ri-save-line me-1"></i>Simpan
                    </button>
                    <a href="{{ route('sdm.index') }}" class="btn btn-secondary">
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let certificateCount = 1;
        let riskCount = 1;

        // Risk calculation matrix
        const riskMatrix = {
            1: { 1: 1, 2: 3, 3: 5, 4: 8, 5: 20 },
            2: { 1: 2, 2: 7, 3: 11, 4: 13, 5: 21 },
            3: { 1: 4, 2: 10, 3: 14, 4: 17, 5: 22 },
            4: { 1: 6, 2: 12, 3: 16, 4: 19, 5: 24 },
            5: { 1: 9, 2: 15, 3: 18, 4: 23, 5: 25 }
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
                case 'Sangat Rendah': return '#17a2b8';
                case 'Rendah': return '#28a745';
                case 'Sedang': return '#ffc107';
                case 'Tinggi': return '#fd7e14';
                case 'Sangat Tinggi': return '#dc3545';
                default: return '#6c757d';
            }
        }

        // Event delegation for level dampak change
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('level-dampak-select')) {
                const riskIndex = e.target.dataset.riskIndex;
                const selectedOption = e.target.options[e.target.selectedIndex];
                const impactValue = parseInt(selectedOption.dataset.nilai || 0);

                const kemungkinanInput = document.querySelector(
                    `.level-kemungkinan-input[data-risk-index="${riskIndex}"]`);
                const possibilityValue = parseInt(kemungkinanInput.value || 1);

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
        });

        // Add Certificate function
        window.addCertificate = function() {
            const container = document.getElementById('certificates-container');
            const certificateHtml = `
                <div class="certificate-item border rounded p-3 mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Nama Sertifikat</label>
                                <input type="text" class="form-control" name="certificates[${certificateCount}][nama]" 
                                       placeholder="Misal: CompTIA Security+">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Lembaga Penerbit</label>
                                <input type="text" class="form-control" name="certificates[${certificateCount}][lembaga]" 
                                       placeholder="Misal: CompTIA">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" class="form-control" name="certificates[${certificateCount}][tahun_terbit]" 
                                       placeholder="2023" min="1990" max="2099">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Masa Berlaku</label>
                                <input type="date" class="form-control" name="certificates[${certificateCount}][masa_berlaku]">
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea class="form-control" name="certificates[${certificateCount}][keterangan]" rows="2" 
                                          placeholder="Keterangan tambahan tentang sertifikat (opsional)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', certificateHtml);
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
                                    @if(isset($kategoriRisiko))
                                        @foreach ($kategoriRisiko as $kat)
                                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                        @endforeach
                                    @endif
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
                            @if(isset($areaDampak))
                                @foreach ($areaDampak as $area)
                                    <option value="{{ $area->id }}">{{ $area->nama }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Level Dampak</label>
                            <select class="form-select level-dampak-select" name="risk_assessments[${riskCount}][level_dampak_id]" data-risk-index="${riskCount}">
                                <option value="">-- Pilih Level Dampak --</option>
                                @if(isset($levelDampak))
                                    @foreach ($levelDampak as $dampak)
                                        <option value="{{ $dampak->id }}" data-nilai="{{ $dampak->nilai }}">{{ $dampak->nama }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Level Kemungkinan</label>
                            <input type="number" class="form-control level-kemungkinan-input" 
                                   name="risk_assessments[${riskCount}][level_kemungkinan_id]" readonly value="1" data-risk-index="${riskCount}">
                            <small class="text-muted">Default: 1</small>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Besaran Risiko</label>
                            <input type="number" class="form-control besaran-input" 
                                   name="risk_assessments[${riskCount}][besaran]" readonly value="0" data-risk-index="${riskCount}">
                            <small class="text-muted">Otomatis dihitung</small>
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
            riskCount++;
        };
    });
</script>
@endpush
