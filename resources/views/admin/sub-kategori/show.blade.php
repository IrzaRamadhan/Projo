@extends('partials.layouts.master')

@section('title', 'Detail Sub Kategori | Arise Digital App')
@section('title-sub', 'Sub Kategori Management')
@section('pagetitle', 'Detail Sub Kategori')

@section('content')
    <div id="layout-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Detail Sub Kategori</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('sub-kategori.edit', $subKategori->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i>Edit
                        </a>
                        <a href="{{ route('admin.sub-kategori.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-medium" width="150">ID:</td>
                                <td>{{ $subKategori->id }}</td>
                            </tr>
                            <tr>
                                <td class="fw-medium">Nama Sub Kategori:</td>
                                <td><strong>{{ $subKategori->nama }}</strong></td>
                            </tr>
                            <tr>
                                <td class="fw-medium">Jumlah Asset Barang:</td>
                                <td><span class="badge bg-primary">{{ $subKategori->assetBarangs()->count() }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-medium">Dibuat:</td>
                                <td>{{ $subKategori->created_at?->format('d M Y H:i:s') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-medium">Diperbarui:</td>
                                <td>{{ $subKategori->updated_at?->format('d M Y H:i:s') ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if ($subKategori->assetBarangs()->count() > 0)
                    <div class="mt-4">
                        <h6 class="fw-semibold mb-3">Asset Barang yang Menggunakan Sub Kategori Ini:</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Asset</th>
                                        <th>Kode BMD</th>
                                        <th>Status</th>
                                        <th>Dibuat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($subKategori->assetBarangs()->with('asset')->take(10)->get() as $assetBarang)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $assetBarang->asset->nama_asset ?? '-' }}</td>
                                            <td>{{ $assetBarang->asset->kode_bmd ?? '-' }}</td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'aktif' => 'success',
                                                        'non_aktif' => 'secondary',
                                                        'rusak' => 'danger',
                                                    ];
                                                    $status = $assetBarang->asset->status ?? 'pending';
                                                    $color = $statusColors[$status] ?? 'secondary';
                                                @endphp
                                                <span
                                                    class="badge bg-{{ $color }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                                            </td>
                                            <td>{{ $assetBarang->created_at?->format('d M Y') ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if ($subKategori->assetBarangs()->count() > 10)
                                <p class="text-muted mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Menampilkan 10 dari {{ $subKategori->assetBarangs()->count() }} asset barang.
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    </main>
@endsection
