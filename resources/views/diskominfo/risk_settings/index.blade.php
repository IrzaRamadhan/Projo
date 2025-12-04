@extends('partials.layouts.master')

@section('title', 'Manajemen Risiko SPBE | Arise Digital App')
@section('title-sub', 'Manajemen Risiko')
@section('pagetitle', 'Konfigurasi Risiko')

@section('css')
    <!-- Sweet Alert css-->
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="row">
            <div class="col-12">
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
                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <h6 class="card-title mb-0 fw-semibold">
                                Konfigurasi Manajemen Risiko SPBE
                            </h6>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <a href="{{ route('diskominfo.risk-settings.matrix') }}" class="btn btn-light-purple">
                                    <i class="ri-grid-line me-1"></i>Matriks Risiko
                                </a>
                                <a href="{{ route('diskominfo.risk-settings.initialize') }}" class="btn btn-light-success"
                                    onclick="return confirm('Inisialisasi data default? Data yang sudah ada tidak akan terhapus.')">
                                    <i class="ri-refresh-line me-1"></i>Inisialisasi Data
                                </a>
                                {{-- <a href="{{ route('diskominfo.risk-settings.create') }}" class="btn btn-light-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Konfigurasi
                                </a> --}}
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Kategori Risiko -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="ri-bookmark-line text-primary me-2"></i>Kategori Risiko
                                </h6>
                                <a href="{{ route('diskominfo.risk-settings.kategori.create') }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="ri-add-line me-1"></i>Tambah Kategori
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama</th>
                                            <th width="120">Selera Positif</th>
                                            <th width="120">Selera Negatif</th>
                                            <th>Deskripsi</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($kategoriRisiko as $item)
                                            <tr>
                                                <td class="fw-semibold">{{ $item->nama }}</td>
                                                <td><span
                                                        class="badge bg-success-subtle text-success">{{ $item->selera_positif ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="badge bg-danger-subtle text-danger">{{ $item->selera_negatif ?? 'N/A' }}</span>
                                                </td>
                                                <td>{{ Str::limit($item->deskripsi, 60) }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $item->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('diskominfo.risk-settings.kategori.edit', $item) }}"
                                                        class="btn btn-sm btn-light-warning me-1" title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <form
                                                        action="{{ route('diskominfo.risk-settings.kategori.destroy', $item) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-light-danger"
                                                            onclick="return confirm('Yakin ingin menghapus?')"
                                                            title="Hapus">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    <i class="ri-inbox-line fs-3 d-block mb-2"></i>
                                                    Belum ada data kategori risiko
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Area Dampak -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="ri-flashlight-line text-warning me-2"></i>Area Dampak
                                </h6>
                                <a href="{{ route('diskominfo.risk-settings.area-dampak.create') }}"
                                    class="btn btn-sm btn-warning">
                                    <i class="ri-add-line me-1"></i>Tambah Area Dampak
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama</th>
                                            <th>Deskripsi</th>
                                            <th>Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($areaDampak as $item)
                                            <tr>
                                                <td class="fw-semibold">{{ $item->nama }}</td>
                                                <td>{{ Str::limit($item->deskripsi, 80) }}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $item->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('diskominfo.risk-settings.area-dampak.edit', $item) }}"
                                                        class="btn btn-sm btn-light-warning me-1" title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <form
                                                        action="{{ route('diskominfo.risk-settings.area-dampak.destroy', $item) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-light-danger"
                                                            onclick="return confirm('Yakin ingin menghapus?')"
                                                            title="Hapus">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    <i class="ri-inbox-line fs-3 d-block mb-2"></i>
                                                    Belum ada data area dampak
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Level Kemungkinan & Dampak -->
                        <div class="row">
                            <!-- Level Kemungkinan -->
                            <div class="col-md-6 mb-4">
                                <div class="card border mb-0">
                                    <div
                                        class="card-header bg-info-subtle d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 fw-semibold text-info">
                                            <i class="ri-percent-line me-2"></i>Level Kemungkinan
                                        </h6>
                                        <a href="{{ route('diskominfo.risk-settings.level-kemungkinan.create') }}"
                                            class="btn btn-sm btn-info">
                                            <i class="ri-add-line me-1"></i>Tambah
                                        </a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="80">Level</th>
                                                        <th>Nama</th>
                                                        <th width="100" class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($levelPossibility as $item)
                                                        <tr>
                                                            <td><span
                                                                    class="badge bg-info-subtle text-info">{{ $item->nilai }}</span>
                                                            </td>
                                                            <td>{{ $item->nama }}</td>
                                                            <td class="text-center">
                                                                <a href="{{ route('diskominfo.risk-settings.level-kemungkinan.edit', $item) }}"
                                                                    class="btn btn-sm btn-light-warning me-1"
                                                                    title="Edit">
                                                                    <i class="ri-edit-line"></i>
                                                                </a>
                                                                <form
                                                                    action="{{ route('diskominfo.risk-settings.level-kemungkinan.destroy', $item) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-light-danger"
                                                                        onclick="return confirm('Yakin ingin menghapus?')"
                                                                        title="Hapus">
                                                                        <i class="ri-delete-bin-line"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted py-3">Belum
                                                                ada data</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Level Dampak -->
                            <div class="col-md-6 mb-4">
                                <div class="card border mb-0">
                                    <div
                                        class="card-header bg-danger-subtle d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 fw-semibold text-danger">
                                            <i class="ri-fire-line me-2"></i>Level Dampak
                                        </h6>
                                        <a href="{{ route('diskominfo.risk-settings.level-dampak.create') }}"
                                            class="btn btn-sm btn-danger">
                                            <i class="ri-add-line me-1"></i>Tambah
                                        </a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="80">Level</th>
                                                        <th>Nama</th>
                                                        <th width="100" class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($levelImpact as $item)
                                                        <tr>
                                                            <td><span
                                                                    class="badge bg-danger-subtle text-danger">{{ $item->nilai }}</span>
                                                            </td>
                                                            <td>{{ $item->nama }}</td>
                                                            <td class="text-center">
                                                                <a href="{{ route('diskominfo.risk-settings.level-dampak.edit', $item) }}"
                                                                    class="btn btn-sm btn-light-warning me-1"
                                                                    title="Edit">
                                                                    <i class="ri-edit-line"></i>
                                                                </a>
                                                                <form
                                                                    action="{{ route('diskominfo.risk-settings.level-dampak.destroy', $item) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-sm btn-light-danger"
                                                                        onclick="return confirm('Yakin ingin menghapus?')"
                                                                        title="Hapus">
                                                                        <i class="ri-delete-bin-line"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted py-3">Belum
                                                                ada data</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js')
    <!-- Sweet Alert js -->
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
@endsection
