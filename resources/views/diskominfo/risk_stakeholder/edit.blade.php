@extends('partials.layouts.master')

@section('title', 'Edit Stakeholder')

@push('css')
<link rel="stylesheet" href="{{ asset('assets/libs/choices.js/public/assets/styles/choices.min.css') }}">
@endpush

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Stakeholder</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('diskominfo.risk-stakeholder.index') }}">Stakeholder</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Form Edit Stakeholder/Pemangku Kepentingan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('diskominfo.risk-stakeholder.update', $stakeholder) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama', $stakeholder->nama) }}"
                                           placeholder="Nama stakeholder atau unit"
                                           required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jabatan" class="form-label">Jabatan</label>
                                    <input type="text" 
                                           class="form-control @error('jabatan') is-invalid @enderror" 
                                           id="jabatan" 
                                           name="jabatan" 
                                           value="{{ old('jabatan', $stakeholder->jabatan) }}"
                                           placeholder="Jabatan/posisi">
                                    @error('jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="unit_organisasi" class="form-label">Unit Organisasi</label>
                                    <input type="text" 
                                           class="form-control @error('unit_organisasi') is-invalid @enderror" 
                                           id="unit_organisasi" 
                                           name="unit_organisasi" 
                                           value="{{ old('unit_organisasi', $stakeholder->unit_organisasi) }}"
                                           placeholder="Nama dinas/unit organisasi">
                                    @error('unit_organisasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="peran" class="form-label">Peran <span class="text-danger">*</span></label>
                                    <select class="form-select @error('peran') is-invalid @enderror" 
                                            id="peran" 
                                            name="peran"
                                            required>
                                        @foreach($peranOptions as $key => $label)
                                        <option value="{{ $key }}" {{ old('peran', $stakeholder->peran) == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('peran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $stakeholder->email) }}"
                                           placeholder="email@example.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Telepon</label>
                                    <input type="text" 
                                           class="form-control @error('telepon') is-invalid @enderror" 
                                           id="telepon" 
                                           name="telepon" 
                                           value="{{ old('telepon', $stakeholder->telepon) }}"
                                           placeholder="08xx-xxxx-xxxx">
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tanggung_jawab" class="form-label">Tanggung Jawab</label>
                            <textarea class="form-control @error('tanggung_jawab') is-invalid @enderror" 
                                      id="tanggung_jawab" 
                                      name="tanggung_jawab" 
                                      rows="3"
                                      placeholder="Deskripsikan tanggung jawab dalam manajemen risiko...">{{ old('tanggung_jawab', $stakeholder->tanggung_jawab) }}</textarea>
                            @error('tanggung_jawab')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" 
                                       class="form-check-input" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       {{ old('is_active', $stakeholder->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Aktif
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('diskominfo.risk-stakeholder.index') }}" class="btn btn-light">
                                <i class="ri-arrow-left-line me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Update
                            </button>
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
    const peranSelect = document.getElementById('peran');
    new Choices(peranSelect, {
        searchEnabled: true,
        itemSelectText: '',
        placeholder: true,
        shouldSort: false
    });
});
</script>
@endpush
