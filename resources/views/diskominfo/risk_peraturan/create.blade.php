@extends('partials.layouts.master')

@section('title', 'Tambah Peraturan Risiko')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Tambah Peraturan Risiko</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('diskominfo.risk-peraturan.index') }}">Peraturan Risiko</a></li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Form Peraturan Risiko</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('diskominfo.risk-peraturan.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nama_peraturan" class="form-label">Nama Peraturan <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_peraturan') is-invalid @enderror" 
                                   id="nama_peraturan" 
                                   name="nama_peraturan" 
                                   value="{{ old('nama_peraturan') }}"
                                   placeholder="Contoh: PermenPANRB No. 5 Tahun 2020"
                                   required>
                            @error('nama_peraturan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amanat" class="form-label">Amanat/Isi Peraturan</label>
                            <textarea class="form-control @error('amanat') is-invalid @enderror" 
                                      id="amanat" 
                                      name="amanat" 
                                      rows="5"
                                      placeholder="Jelaskan amanat atau isi dari peraturan ini...">{{ old('amanat') }}</textarea>
                            @error('amanat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('diskominfo.risk-peraturan.index') }}" class="btn btn-light">
                                <i class="ri-arrow-left-line me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
