@extends('partials.layouts.master')

@section('title', 'Edit Konfigurasi Risiko | Arise Digital App')
@section('title-sub', 'Manajemen Risiko')
@section('pagetitle', 'Edit Konfigurasi')

@section('content')
    <!-- Begin page -->
    <div id="layout-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Edit Konfigurasi Risiko</h6>
                    <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('diskominfo.risk-settings.update', $riskSetting) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type" class="form-label">Tipe Konfigurasi <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select" disabled>
                                    <option value="kategori_risiko" {{ $riskSetting->type == 'kategori_risiko' ? 'selected' : '' }}>Kategori Risiko</option>
                                    <option value="area_dampak" {{ $riskSetting->type == 'area_dampak' ? 'selected' : '' }}>Area Dampak</option>
                                    <option value="level_possibility" {{ $riskSetting->type == 'level_possibility' ? 'selected' : '' }}>Level Kemungkinan</option>
                                    <option value="level_impact" {{ $riskSetting->type == 'level_impact' ? 'selected' : '' }}>Level Dampak</option>
                                </select>
                                <input type="hidden" name="type" value="{{ $riskSetting->type }}">
                                <small class="text-muted">Tipe tidak dapat diubah</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $riskSetting->name) }}" required placeholder="Masukkan nama konfigurasi">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if(in_array($riskSetting->type, ['level_possibility', 'level_impact']))
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="value" class="form-label">Nilai (1-5) <span class="text-danger">*</span></label>
                                <input type="number" name="value" id="value" class="form-control @error('value') is-invalid @enderror" 
                                       value="{{ old('value', $riskSetting->value) }}" min="1" max="5" required>
                                @error('value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="order_index" class="form-label">Urutan</label>
                                <input type="number" name="order_index" id="order_index" class="form-control @error('order_index') is-invalid @enderror" 
                                       value="{{ old('order_index', $riskSetting->order_index) }}" min="0">
                                @error('order_index')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($riskSetting->type == 'kategori_risiko')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="selera_risiko_min" class="form-label">Selera Risiko Minimal (1-25)</label>
                                <input type="number" name="selera_risiko_min" id="selera_risiko_min" 
                                       class="form-control @error('selera_risiko_min') is-invalid @enderror" 
                                       value="{{ old('selera_risiko_min', $riskSetting->selera_risiko_min) }}" min="1" max="25">
                                @error('selera_risiko_min')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Batas minimal besaran risiko yang perlu ditangani</small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Deskripsi detail konfigurasi">{{ old('description', $riskSetting->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($riskSetting->type == 'kategori_risiko')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="sasaran_spbe_text" class="form-label">Sasaran SPBE</label>
                                <textarea name="sasaran_spbe_text" id="sasaran_spbe_text" rows="3" 
                                          class="form-control @error('sasaran_spbe_text') is-invalid @enderror" 
                                          placeholder="Deskripsi sasaran SPBE yang terkait dengan kategori risiko ini">{{ old('sasaran_spbe_text', $riskSetting->sasaran_spbe_text) }}</textarea>
                                @error('sasaran_spbe_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Sesuai PermenPANRB - Sasaran SPBE yang ingin dicapai</small>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="struktur_pelaksana_text" class="form-label">Struktur Pelaksana / Pemilik Risiko</label>
                                <textarea name="struktur_pelaksana_text" id="struktur_pelaksana_text" rows="3" 
                                          class="form-control @error('struktur_pelaksana_text') is-invalid @enderror" 
                                          placeholder="Struktur atau koordinator yang bertanggung jawab terhadap risiko ini">{{ old('struktur_pelaksana_text', $riskSetting->struktur_pelaksana_text) }}</textarea>
                                @error('struktur_pelaksana_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Koordinator/PIC yang mengelola risiko kategori ini</small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input" 
                                   {{ old('is_active', $riskSetting->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Aktif
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('diskominfo.risk-settings.index') }}" class="btn btn-light">
                            <i class="ri-close-line me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
