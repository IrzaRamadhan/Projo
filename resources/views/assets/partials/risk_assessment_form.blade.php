{{-- Risk Assessment Form Partial --}}
{{-- Form komprehensif dengan 3 bagian: Identifikasi, Analisis, dan Penanganan --}}

@props(['assessment' => null, 'sasaranSpbe', 'areaDampak', 'levelKemungkinan', 'levelDampak', 'kategoriRisiko', 'picOptions', 'assetOptions'])

<div x-data="riskAssessmentForm()" x-init="init()">
    {{-- Bagian 1: Identifikasi Risiko --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-1-circle-fill"></i> Identifikasi Risiko</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="asset_id" class="form-label">Aset Terkait</label>
                    <select name="asset_id" id="asset_id" class="form-select @error('asset_id') is-invalid @enderror">
                        <option value="">-- Pilih Aset (Opsional) --</option>
                        @foreach($assetOptions as $id => $name)
                            <option value="{{ $id }}" {{ old('asset_id', $assessment->asset_id ?? '') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    @error('asset_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="sasaran_spbe_id" class="form-label">Sasaran SPBE</label>
                    <select name="sasaran_spbe_id" id="sasaran_spbe_id" class="form-select @error('sasaran_spbe_id') is-invalid @enderror">
                        <option value="">-- Pilih Sasaran SPBE (Opsional) --</option>
                        @foreach($sasaranSpbe as $sasaran)
                            <option value="{{ $sasaran->id }}" {{ old('sasaran_spbe_id', $assessment->sasaran_spbe_id ?? '') == $sasaran->id ? 'selected' : '' }}>
                                {{ $sasaran->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('sasaran_spbe_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="jenis_risiko" class="form-label">Jenis Risiko <span class="text-danger">*</span></label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="jenis_risiko" id="risiko_negatif" value="negatif" 
                               {{ old('jenis_risiko', $assessment->jenis_risiko ?? 'negatif') == 'negatif' ? 'checked' : '' }}
                               x-model="jenisRisiko">
                        <label class="btn btn-outline-danger" for="risiko_negatif">
                            <i class="bi bi-exclamation-triangle"></i> Risiko Negatif (Ancaman)
                        </label>

                        <input type="radio" class="btn-check" name="jenis_risiko" id="risiko_positif" value="positif"
                               {{ old('jenis_risiko', $assessment->jenis_risiko ?? '') == 'positif' ? 'checked' : '' }}
                               x-model="jenisRisiko">
                        <label class="btn btn-outline-success" for="risiko_positif">
                            <i class="bi bi-star"></i> Risiko Positif (Peluang)
                        </label>
                    </div>
                    @error('jenis_risiko')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="judul_risiko" class="form-label">Judul Risiko <span class="text-danger">*</span></label>
                    <input type="text" name="judul_risiko" id="judul_risiko" 
                           class="form-control @error('judul_risiko') is-invalid @enderror" 
                           value="{{ old('judul_risiko', $assessment->judul_risiko ?? '') }}"
                           placeholder="Contoh: Risiko keamanan data akibat serangan siber">
                    @error('judul_risiko')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="deskripsi_risiko" class="form-label">Deskripsi Risiko <span class="text-danger">*</span></label>
                    <textarea name="deskripsi_risiko" id="deskripsi_risiko" rows="3"
                              class="form-control @error('deskripsi_risiko') is-invalid @enderror"
                              placeholder="Jelaskan detail risiko yang teridentifikasi">{{ old('deskripsi_risiko', $assessment->deskripsi_risiko ?? '') }}</textarea>
                    @error('deskripsi_risiko')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 2: Analisis Risiko --}}
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-2-circle-fill"></i> Analisis Risiko</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kategori_risiko_id" class="form-label">Kategori Risiko <span class="text-danger">*</span></label>
                    <select name="kategori_risiko_id" id="kategori_risiko_id" 
                            class="form-select @error('kategori_risiko_id') is-invalid @enderror"
                            x-model="kategoriRisikoId"
                            @change="calculateRisk()">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriRisiko as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_risiko_id', $assessment->kategori_risiko_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_risiko_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="area_dampak_id" class="form-label">Area Dampak</label>
                    <select name="area_dampak_id" id="area_dampak_id" class="form-select @error('area_dampak_id') is-invalid @enderror">
                        <option value="">-- Pilih Area Dampak --</option>
                        @foreach($areaDampak as $area)
                            <option value="{{ $area->id }}" {{ old('area_dampak_id', $assessment->area_dampak_id ?? '') == $area->id ? 'selected' : '' }}>
                                {{ $area->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('area_dampak_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="level_kemungkinan_id" class="form-label">Level Kemungkinan <span class="text-danger">*</span></label>
                    <select name="level_kemungkinan_id" id="level_kemungkinan_id" 
                            class="form-select @error('level_kemungkinan_id') is-invalid @enderror"
                            x-model="levelKemungkinanId"
                            @change="calculateRisk()">
                        <option value="">-- Pilih Level --</option>
                        @foreach($levelKemungkinan as $level)
                            <option value="{{ $level->id }}" data-value="{{ $level->value }}" {{ old('level_kemungkinan_id', $assessment->level_kemungkinan_id ?? '') == $level->id ? 'selected' : '' }}>
                                {{ $level->name }} ({{ $level->value }})
                            </option>
                        @endforeach
                    </select>
                    @error('level_kemungkinan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="level_dampak_id" class="form-label">Level Dampak <span class="text-danger">*</span></label>
                    <select name="level_dampak_id" id="level_dampak_id" 
                            class="form-select @error('level_dampak_id') is-invalid @enderror"
                            x-model="levelDampakId"
                            @change="calculateRisk()">
                        <option value="">-- Pilih Level --</option>
                        @foreach($levelDampak as $level)
                            <option value="{{ $level->id }}" data-value="{{ $level->value }}" {{ old('level_dampak_id', $assessment->level_dampak_id ?? '') == $level->id ? 'selected' : '' }}>
                                {{ $level->name }} ({{ $level->value }})
                            </option>
                        @endforeach
                    </select>
                    @error('level_dampak_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Hasil Kalkulasi Real-Time --}}
                <div class="col-md-12 mb-3" x-show="showResult">
                    <div class="alert alert-light border">
                        <h6 class="alert-heading"><i class="bi bi-calculator"></i> Hasil Kalkulasi Risiko</h6>
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Besaran Risiko:</strong><br>
                                <span class="badge bg-secondary fs-5" x-text="besaranRisiko"></span>
                            </div>
                            <div class="col-md-4">
                                <strong>Kategori Risiko:</strong><br>
                                <span class="badge fs-6" :style="'background-color: ' + colorCode" x-text="riskCategory"></span>
                            </div>
                            <div class="col-md-5">
                                <strong>Keputusan Penanganan:</strong><br>
                                <span class="badge fs-6" :class="keputusanPenanganan === 'ya' ? 'bg-warning' : 'bg-success'" x-text="keputusanPenanganan === 'ya' ? 'PERLU DITANGANI' : 'TIDAK PERLU DITANGANI'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="penyebab_risiko" class="form-label">Penyebab Risiko <span class="text-danger">*</span></label>
                    <textarea name="penyebab_risiko" id="penyebab_risiko" rows="3"
                              class="form-control @error('penyebab_risiko') is-invalid @enderror"
                              placeholder="Jelaskan penyebab atau faktor pemicu risiko">{{ old('penyebab_risiko', $assessment->penyebab_risiko ?? '') }}</textarea>
                    @error('penyebab_risiko')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="dampak_risiko" class="form-label">Dampak Risiko <span class="text-danger">*</span></label>
                    <textarea name="dampak_risiko" id="dampak_risiko" rows="3"
                              class="form-control @error('dampak_risiko') is-invalid @enderror"
                              placeholder="Jelaskan dampak yang mungkin terjadi jika risiko terwujud">{{ old('dampak_risiko', $assessment->dampak_risiko ?? '') }}</textarea>
                    @error('dampak_risiko')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="sistem_pengendalian" class="form-label">Sistem Pengendalian yang Ada <span class="text-danger">*</span></label>
                    <textarea name="sistem_pengendalian" id="sistem_pengendalian" rows="3"
                              class="form-control @error('sistem_pengendalian') is-invalid @enderror"
                              placeholder="Jelaskan sistem pengendalian atau kontrol yang sudah ada saat ini">{{ old('sistem_pengendalian', $assessment->sistem_pengendalian ?? '') }}</textarea>
                    @error('sistem_pengendalian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Wajib diisi untuk analisis risiko sesuai PermenPANRB</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="kontrol_yang_ada" class="form-label">Kontrol yang Sudah Ada <span class="text-danger">*</span></label>
                    <textarea name="kontrol_yang_ada" id="kontrol_yang_ada" rows="3"
                              class="form-control @error('kontrol_yang_ada') is-invalid @enderror"
                              placeholder="Jelaskan kontrol/pengendalian yang sudah diterapkan untuk mengelola risiko ini">{{ old('kontrol_yang_ada', $assessment->kontrol_yang_ada ?? '') }}</textarea>
                    @error('kontrol_yang_ada')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Kontrol existing yang sudah diterapkan saat ini (sesuai PermenPANRB No. 5/2020)</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="pemilik_risiko" class="form-label">Pemilik Risiko</label>
                    <input type="text" name="pemilik_risiko" id="pemilik_risiko"
                           class="form-control @error('pemilik_risiko') is-invalid @enderror"
                           placeholder="Nama unit/pejabat yang bertanggung jawab atas risiko"
                           value="{{ old('pemilik_risiko', $assessment->pemilik_risiko ?? '') }}">
                    @error('pemilik_risiko')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Unit/pejabat yang bertanggung jawab atas risiko (dapat berbeda dengan PIC)</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 3: Penanganan Risiko --}}
    <div class="card mb-4" x-show="keputusanPenanganan === 'ya'">
        <div class="card-header bg-warning">
            <h5 class="mb-0"><i class="bi bi-3-circle-fill"></i> Penanganan Risiko</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Catatan:</strong> Risiko ini perlu ditangani berdasarkan selera risiko yang ditetapkan.
                Silakan lengkapi rencana penanganan di bawah ini.
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="opsi_penanganan" class="form-label">Opsi Penanganan <span class="text-danger">*</span></label>
                    <select name="opsi_penanganan" id="opsi_penanganan" 
                            class="form-select @error('opsi_penanganan') is-invalid @enderror">
                        <option value="">-- Pilih Opsi Penanganan --</option>
                        <template x-if="jenisRisiko === 'negatif'">
                            <optgroup label="Risiko Negatif">
                                <option value="mitigasi" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'mitigasi' ? 'selected' : '' }}>Mitigasi - Kurangi kemungkinan/dampak</option>
                                <option value="transfer" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'transfer' ? 'selected' : '' }}>Transfer - Alihkan ke pihak lain</option>
                                <option value="hindari" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'hindari' ? 'selected' : '' }}>Hindari - Hentikan aktivitas penyebab</option>
                                <option value="terima" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'terima' ? 'selected' : '' }}>Terima - Terima tanpa tindakan</option>
                                <option value="eskalasi" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'eskalasi' ? 'selected' : '' }}>Eskalasi - Laporkan ke manajemen</option>
                            </optgroup>
                        </template>
                        <template x-if="jenisRisiko === 'positif'">
                            <optgroup label="Risiko Positif">
                                <option value="eksploitasi" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'eksploitasi' ? 'selected' : '' }}>Eksploitasi - Manfaatkan sepenuhnya</option>
                                <option value="peningkatan" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'peningkatan' ? 'selected' : '' }}>Peningkatan - Tingkatkan peluang</option>
                                <option value="terima" {{ old('opsi_penanganan', $assessment->opsi_penanganan ?? '') == 'terima' ? 'selected' : '' }}>Terima - Terima tanpa tindakan khusus</option>
                            </optgroup>
                        </template>
                    </select>
                    @error('opsi_penanganan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="pic_id" class="form-label">Penanggung Jawab (PIC) <span class="text-danger">*</span></label>
                    <select name="pic_id" id="pic_id" class="form-select @error('pic_id') is-invalid @enderror">
                        <option value="">-- Pilih Penanggung Jawab --</option>
                        @foreach($picOptions as $id => $name)
                            <option value="{{ $id }}" {{ old('pic_id', $assessment->pic_id ?? '') == $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    @error('pic_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="rencana_tindak_lanjut" class="form-label">Rencana Tindak Lanjut <span class="text-danger">*</span></label>
                    <textarea name="rencana_tindak_lanjut" id="rencana_tindak_lanjut" rows="4"
                              class="form-control @error('rencana_tindak_lanjut') is-invalid @enderror"
                              placeholder="Jelaskan rencana tindakan yang akan dilakukan untuk menangani risiko ini">{{ old('rencana_tindak_lanjut', $assessment->rencana_tindak_lanjut ?? '') }}</textarea>
                    @error('rencana_tindak_lanjut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="target_date" class="form-label">Target Penyelesaian <span class="text-danger">*</span></label>
                    <input type="date" name="target_date" id="target_date" 
                           class="form-control @error('target_date') is-invalid @enderror"
                           value="{{ old('target_date', $assessment?->target_date?->format('Y-m-d') ?? '') }}">
                    @error('target_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status', $assessment->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $assessment->status ?? '') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="mitigated" {{ old('status', $assessment->status ?? '') == 'mitigated' ? 'selected' : '' }}>Telah Dimitigasi</option>
                        <option value="closed" {{ old('status', $assessment->status ?? '') == 'closed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Hidden field untuk keputusan penanganan --}}
    <input type="hidden" name="keputusan_penanganan" :value="keputusanPenanganan">
    <input type="hidden" name="besaran_risiko" :value="besaranRisiko">
</div>

@push('scripts')
<script>
function riskAssessmentForm() {
    return {
        jenisRisiko: '{{ old('jenis_risiko', $assessment->jenis_risiko ?? 'negatif') }}',
        levelKemungkinanId: '{{ old('level_kemungkinan_id', $assessment->level_kemungkinan_id ?? '') }}',
        levelDampakId: '{{ old('level_dampak_id', $assessment->level_dampak_id ?? '') }}',
        kategoriRisikoId: '{{ old('kategori_risiko_id', $assessment->kategori_risiko_id ?? '') }}',
        besaranRisiko: {{ $assessment->besaran_risiko ?? 0 }},
        riskCategory: '{{ $assessment->kategoriRisiko->name ?? '' }}',
        colorCode: '#d1d5db',
        keputusanPenanganan: '{{ old('keputusan_penanganan', $assessment->keputusan_penanganan ?? 'tidak') }}',
        showResult: {{ $assessment ? 'true' : 'false' }},
        
        init() {
            // Kalkulasi awal jika sedang edit
            @if($assessment)
                this.calculateRisk();
            @endif
        },
        
        async calculateRisk() {
            // Validasi input
            if (!this.levelKemungkinanId || !this.levelDampakId) {
                this.showResult = false;
                return;
            }
            
            // Ambil value dari option yang dipilih
            const kemungkinanSelect = document.getElementById('level_kemungkinan_id');
            const dampakSelect = document.getElementById('level_dampak_id');
            
            const kemungkinanValue = kemungkinanSelect.options[kemungkinanSelect.selectedIndex]?.dataset.value;
            const dampakValue = dampakSelect.options[dampakSelect.selectedIndex]?.dataset.value;
            
            if (!kemungkinanValue || !dampakValue) {
                return;
            }
            
            try {
                const response = await fetch('{{ route('risk-assessments.calculate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        level_kemungkinan: parseInt(kemungkinanValue),
                        level_dampak: parseInt(dampakValue),
                        kategori_id: this.kategoriRisikoId || null
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.besaranRisiko = result.data.besaran_risiko;
                    this.riskCategory = result.data.risk_category;
                    this.colorCode = result.data.color_code;
                    this.keputusanPenanganan = result.data.keputusan_penanganan;
                    this.showResult = true;
                } else {
                    console.error('Gagal menghitung risiko:', result);
                }
            } catch (error) {
                console.error('Error calculating risk:', error);
            }
        }
    }
}
</script>
@endpush
