@extends('partials.layouts.master')

@section('title', 'Tambah Penilaian Risiko')

@push('css')
<link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Tambah Penilaian Risiko</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('risk-assessments.index') }}">Penilaian Risiko</a></li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Form Penilaian Risiko SPBE</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('risk-assessments.store') }}" method="POST">
                        @csrf
                        
                        <!-- Informasi Dasar -->
                        <h6 class="mb-3 text-primary">Informasi Dasar</h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="judul_risiko" class="form-label">Judul Risiko <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('judul_risiko') is-invalid @enderror" 
                                           id="judul_risiko" 
                                           name="judul_risiko" 
                                           value="{{ old('judul_risiko') }}"
                                           placeholder="Contoh: Risiko Keamanan Data Pribadi"
                                           required>
                                    @error('judul_risiko')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dinas_id" class="form-label">Dinas <span class="text-danger">*</span></label>
                                    <select class="form-select @error('dinas_id') is-invalid @enderror" 
                                            id="dinas_id" 
                                            name="dinas_id"
                                            required>
                                        <option value="">Pilih Dinas</option>
                                        @foreach($dinas as $d)
                                        <option value="{{ $d->id }}" {{ old('dinas_id') == $d->id ? 'selected' : '' }}>
                                            {{ $d->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('dinas_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="asset_id" class="form-label">Asset Terkait <span class="text-danger">*</span></label>
                                    <select class="form-select @error('asset_id') is-invalid @enderror" 
                                            id="asset_id" 
                                            name="asset_id"
                                            required>
                                        <option value="">Pilih Asset</option>
                                        @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->kode_bmd }} - {{ $asset->nama_asset }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('asset_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="deskripsi_risiko" class="form-label">Deskripsi Risiko <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('deskripsi_risiko') is-invalid @enderror" 
                                              id="deskripsi_risiko" 
                                              name="deskripsi_risiko" 
                                              rows="3"
                                              placeholder="Jelaskan risiko secara detail..."
                                              required>{{ old('deskripsi_risiko') }}</textarea>
                                    @error('deskripsi_risiko')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Analisis Risiko -->
                        <hr class="my-4">
                        <h6 class="mb-3 text-primary">Analisis Risiko</h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="area_dampak_id" class="form-label">Area Dampak <span class="text-danger">*</span></label>
                                    <select class="form-select @error('area_dampak_id') is-invalid @enderror" 
                                            id="area_dampak_id" 
                                            name="area_dampak_id"
                                            required>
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
                                    <small class="text-muted">Area yang akan terdampak jika risiko terjadi</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level_kemungkinan_id" class="form-label">Level Kemungkinan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('level_kemungkinan_id') is-invalid @enderror" 
                                            id="level_kemungkinan_id" 
                                            name="level_kemungkinan_id"
                                            required>
                                        <option value="">Pilih Level</option>
                                        @foreach($levelKemungkinan as $level)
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
                                    <label for="level_dampak_id" class="form-label">Level Dampak <span class="text-danger">*</span></label>
                                    <select class="form-select @error('level_dampak_id') is-invalid @enderror" 
                                            id="level_dampak_id" 
                                            name="level_dampak_id"
                                            required>
                                        <option value="">Pilih Level</option>
                                        @foreach($levelDampak as $level)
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
                                    <small class="text-muted">Hasil: Kemungkinan × Dampak</small>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Risiko -->
                        <hr class="my-4">
                        <h6 class="mb-3 text-primary">Detail Risiko</h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="penyebab_risiko" class="form-label">Penyebab Risiko</label>
                                    <textarea class="form-control @error('penyebab_risiko') is-invalid @enderror" 
                                              id="penyebab_risiko" 
                                              name="penyebab_risiko" 
                                              rows="3"
                                              placeholder="Jelaskan faktor penyebab risiko...">{{ old('penyebab_risiko') }}</textarea>
                                    @error('penyebab_risiko')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dampak_risiko" class="form-label">Dampak Risiko</label>
                                    <textarea class="form-control @error('dampak_risiko') is-invalid @enderror" 
                                              id="dampak_risiko" 
                                              name="dampak_risiko" 
                                              rows="3"
                                              placeholder="Jelaskan dampak jika risiko terjadi...">{{ old('dampak_risiko') }}</textarea>
                                    @error('dampak_risiko')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Mitigasi dan Rencana -->
                        <hr class="my-4">
                        <h6 class="mb-3 text-primary">Mitigasi & Rencana Tindak Lanjut</h6>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="mitigasi_risiko" class="form-label">Strategi Mitigasi Risiko</label>
                                    <textarea class="form-control @error('mitigasi_risiko') is-invalid @enderror" 
                                              id="mitigasi_risiko" 
                                              name="mitigasi_risiko" 
                                              rows="3"
                                              placeholder="Jelaskan langkah-langkah pencegahan risiko...">{{ old('mitigasi_risiko') }}</textarea>
                                    @error('mitigasi_risiko')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="rencana_tindak_lanjut" class="form-label">Rencana Tindak Lanjut</label>
                                    <textarea class="form-control @error('rencana_tindak_lanjut') is-invalid @enderror" 
                                              id="rencana_tindak_lanjut" 
                                              name="rencana_tindak_lanjut" 
                                              rows="3"
                                              placeholder="Jelaskan rencana tindak lanjut penanganan risiko...">{{ old('rencana_tindak_lanjut') }}</textarea>
                                    @error('rencana_tindak_lanjut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pic_id" class="form-label">Penanggung Jawab (PIC)</label>
                                    <select class="form-select @error('pic_id') is-invalid @enderror" 
                                            id="pic_id" 
                                            name="pic_id">
                                        <option value="">Pilih PIC</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('pic_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} - {{ $user->role->name ?? '' }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('pic_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="target_date" class="form-label">Target Penyelesaian</label>
                                    <input type="date" 
                                           class="form-control @error('target_date') is-invalid @enderror" 
                                           id="target_date" 
                                           name="target_date" 
                                           value="{{ old('target_date') }}">
                                    @error('target_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status"
                                            required>
                                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="mitigated" {{ old('status') == 'mitigated' ? 'selected' : '' }}>Dimitigasi</option>
                                        <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Simpan Penilaian Risiko
                            </button>
                            <a href="{{ route('risk-assessments.index') }}" class="btn btn-outline-secondary">
                                <i class="ri-close-line me-1"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Choices.js
    const selects = document.querySelectorAll('select:not([multiple])');
    selects.forEach(select => {
        new Choices(select, {
            searchEnabled: true,
            itemSelectText: '',
            placeholder: true,
            shouldSort: false
        });
    });
    
    // Risk calculation
    const levelKemungkinanSelect = document.getElementById('level_kemungkinan_id');
    const levelDampakSelect = document.getElementById('level_dampak_id');
    const besaranRisikoDisplay = document.getElementById('besaran_risiko_display');
    const kategoriRisikoBadge = document.getElementById('kategori_risiko_badge');
    
    function calculateRisk() {
        const kemungkinanOption = levelKemungkinanSelect.options[levelKemungkinanSelect.selectedIndex];
        const dampakOption = levelDampakSelect.options[levelDampakSelect.selectedIndex];
        
        if (!kemungkinanOption.value || !dampakOption.value) {
            besaranRisikoDisplay.value = '';
            kategoriRisikoBadge.innerHTML = '<span class="badge bg-secondary">Belum dinilai</span>';
            return;
        }
        
        const nilaiKemungkinan = parseInt(kemungkinanOption.getAttribute('data-value'));
        const nilaiDampak = parseInt(dampakOption.getAttribute('data-value'));
        const besaranRisiko = nilaiKemungkinan * nilaiDampak;
        
        besaranRisikoDisplay.value = besaranRisiko;
        
        // Determine category
        let kategori, badgeClass;
        if (besaranRisiko >= 1 && besaranRisiko <= 6) {
            kategori = 'Rendah';
            badgeClass = 'bg-success';
        } else if (besaranRisiko >= 7 && besaranRisiko <= 12) {
            kategori = 'Sedang';
            badgeClass = 'bg-warning';
        } else if (besaranRisiko >= 13 && besaranRisiko <= 20) {
            kategori = 'Tinggi';
            badgeClass = 'bg-danger';
        } else if (besaranRisiko >= 21 && besaranRisiko <= 25) {
            kategori = 'Sangat Tinggi';
            badgeClass = 'bg-dark';
        } else {
            kategori = 'Tidak Terdefinisi';
            badgeClass = 'bg-secondary';
        }
        
        kategoriRisikoBadge.innerHTML = `<span class="badge ${badgeClass}">${kategori}</span>`;
    }
    
    levelKemungkinanSelect.addEventListener('change', calculateRisk);
    levelDampakSelect.addEventListener('change', calculateRisk);
});
</script>
@endpush
