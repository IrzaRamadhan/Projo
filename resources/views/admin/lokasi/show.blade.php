@extends('partials.layouts.master')

@section('title', 'Detail Lokasi | Arise Digital App')
@section('title-sub', 'Lokasi Management')
@section('pagetitle', 'Detail Lokasi')

@section('content')
<div id="layout-wrapper">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">{{ $lokasi->nama }}</h6>
            <div class="d-flex gap-2">
                <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-warning">
                    <i class="bi bi-pencil-square me-1"></i>Edit
                </a>
                <a href="{{ route('admin.lokasi.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $lokasi->nama }}</dd>

                <dt class="col-sm-3">Alamat</dt>
                <dd class="col-sm-9">{{ $lokasi->alamat }}</dd>

                <dt class="col-sm-3">Koordinat</dt>
                <dd class="col-sm-9">Lat: <code>{{ $lokasi->latitude }}</code>, Lng: <code>{{ $lokasi->longitude }}</code></dd>

                <dt class="col-sm-3">Dibuat</dt>
                <dd class="col-sm-9">{{ $lokasi->created_at?->format('d M Y H:i') }}</dd>

                <dt class="col-sm-3">Diperbarui</dt>
                <dd class="col-sm-9">{{ $lokasi->updated_at?->format('d M Y H:i') }}</dd>
            </dl>
        </div>
    </div>
</div>
</main>
@endsection
