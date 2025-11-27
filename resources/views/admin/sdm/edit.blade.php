@extends('partials.layouts.master')

@section('title', 'Edit SDM | Arise Digital App')

@section('title-sub', 'SDM Management')
@section('pagetitle', 'Edit SDM')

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
                <h5 class="mb-0">Edit SDM: {{ $sdm->nama_sdm }}</h5>
                <a href="{{ route('sdm.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('sdm.update', $sdm->sdm_id) }}">
                @csrf
                @method('PUT')
                
                <!-- Informasi Dasar -->
                <h6 class="mb-3 text-primary"><i class="ri-user-line me-2"></i>Informasi Dasar</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_sdm" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_sdm') is-invalid @enderror" 
                                   id="nama_sdm" name="nama_sdm" value="{{ old('nama_sdm', $sdm->nama_sdm) }}" 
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
                                   id="nip" name="nip" value="{{ old('nip', $sdm->nip) }}" 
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
                                   id="jabatan" name="jabatan" value="{{ old('jabatan', $sdm->jabatan) }}" 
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
                                   id="unit_kerja" name="unit_kerja" value="{{ old('unit_kerja', $sdm->unit_kerja) }}" 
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
                                    // <option value="{{ $d->id }}" {{ old('dinas_id', $sdm->dinas_id) == $d->id ? 'selected' : '' }}> // TODO: Field removed from migration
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
                                <option value="ASN" {{ old('status_kepegawaian', $sdm->status_kepegawaian) == 'ASN' ? 'selected' : '' }}>ASN</option>
                                <option value="Non-ASN" {{ old('status_kepegawaian', $sdm->status_kepegawaian) == 'Non-ASN' ? 'selected' : '' }}>Non-ASN</option>
                                <option value="Kontrak" {{ old('status_kepegawaian', $sdm->status_kepegawaian) == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                <option value="Magang" {{ old('status_kepegawaian', $sdm->status_kepegawaian) == 'Magang' ? 'selected' : '' }}>Magang</option>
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
                                   id="tingkat_pendidikan" name="tingkat_pendidikan" value="{{ old('tingkat_pendidikan', $sdm->tingkat_pendidikan) }}" 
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
                                   id="pengalaman_kerja" name="pengalaman_kerja" value="{{ old('pengalaman_kerja', $sdm->pengalaman_kerja) }}" 
                                   min="0" required>
                            @error('pengalaman_kerja')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Kompetensi -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-award-line me-2"></i>Kompetensi & Sertifikasi</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kompetensi" class="form-label">Kompetensi</label>
                            <textarea class="form-control @error('kompetensi') is-invalid @enderror" 
                                      id="kompetensi" name="kompetensi" rows="3" 
                                      placeholder="Misal: Administrasi Server, Keamanan Data">{{ old('kompetensi', $sdm->kompetensi) }}</textarea>
                            @error('kompetensi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="sertifikasi" class="form-label">Sertifikasi</label>
                            <textarea class="form-control @error('sertifikasi') is-invalid @enderror" 
                                      id="sertifikasi" name="sertifikasi" rows="3" 
                                      placeholder="Misal: CompTIA Security+, CCNA">{{ old('sertifikasi', $sdm->sertifikasi) }}</textarea>
                            @error('sertifikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Status Sistem -->
                <h6 class="mb-3 mt-4 text-primary"><i class="ri-settings-line me-2"></i>Status Sistem</h6>
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="peran_sistem" class="form-label">Peran Sistem <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('peran_sistem') is-invalid @enderror" 
                                   id="peran_sistem" name="peran_sistem" value="{{ old('peran_sistem', $sdm->peran_sistem) }}" 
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
                                <option value="Low" {{ old('tingkat_risiko_sdm', $sdm->tingkat_risiko_sdm) == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('tingkat_risiko_sdm', $sdm->tingkat_risiko_sdm) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('tingkat_risiko_sdm', $sdm->tingkat_risiko_sdm) == 'High' ? 'selected' : '' }}>High</option>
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
                                <option value="Aktif" {{ old('status_sdm', $sdm->status_sdm) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Tidak Aktif" {{ old('status_sdm', $sdm->status_sdm) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="Mutasi" {{ old('status_sdm', $sdm->status_sdm) == 'Mutasi' ? 'selected' : '' }}>Mutasi</option>
                                <option value="Pensiun" {{ old('status_sdm', $sdm->status_sdm) == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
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
                                   id="tanggal_bergabung" name="tanggal_bergabung" 
                                   value="{{ old('tanggal_bergabung', $sdm->tanggal_bergabung->format('Y-m-d')) }}" required>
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
                                    <option value="{{ $asset->id }}" {{ old('asset_parent_id', $sdm->asset_parent_id) == $asset->id ? 'selected' : '' }}>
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
                        <i class="ri-save-line me-1"></i>Update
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
