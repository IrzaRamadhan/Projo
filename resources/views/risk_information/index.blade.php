@extends('partials.layouts.master')

@section('title', 'Informasi Umum Manajemen Risiko SPBE')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Informasi Umum Manajemen Risiko SPBE</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Informasi Umum</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Peraturan Risiko Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="ri-book-2-line me-2"></i>Peraturan & Regulasi Manajemen Risiko
                        </h5>
                        @if ($canManage)
                            <a href="{{ route('risk-information.peraturan.create') }}" class="btn btn-primary btn-sm">
                                <i class="ri-add-line me-1"></i>Tambah Peraturan
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Dasar hukum dan regulasi yang mengatur pelaksanaan manajemen risiko SPBE
                        </p>

                        @if ($peraturan->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="25%">Nama Peraturan</th>
                                            <th>Amanat/Isi Peraturan</th>
                                            @if ($canManage)
                                                <th width="15%">Aksi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($peraturan as $index => $item)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td><strong>{{ $item->nama }}</strong></td>
                                                <td>{{ $item->amanat ?? '-' }}</td>
                                                @if ($canManage)
                                                    <td>
                                                        <a href="{{ route('risk-information.peraturan.edit', $item) }}"
                                                            class="btn btn-sm btn-warning">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <form
                                                            action="{{ route('risk-information.peraturan.destroy', $item) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Yakin ingin menghapus peraturan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info mb-0">
                                <i class="ri-information-line me-2"></i>Belum ada peraturan yang terdaftar
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Stakeholders Section -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="ri-team-line me-2"></i>Struktur Pelaksana & Pemangku Kepentingan
                        </h5>
                        @if ($canManage)
                            <a href="{{ route('risk-information.stakeholder.create') }}" class="btn btn-primary btn-sm">
                                <i class="ri-add-line me-1"></i>Tambah Stakeholder
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Pihak-pihak yang terlibat dalam pelaksanaan manajemen risiko SPBE</p>

                        @if ($stakeholders->count() > 0)
                            <div class="row">
                                @foreach ($stakeholders->groupBy('peran') as $peran => $items)
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3 h-100">
                                            <h6 class="text-primary mb-3">
                                                @if ($peran == 'pemilik_risiko')
                                                    <i class="ri-user-star-line me-2"></i>Pemilik Risiko
                                                @elseif($peran == 'koordinator')
                                                    <i class="ri-user-settings-line me-2"></i>Koordinator
                                                @elseif($peran == 'pelaksana')
                                                    <i class="ri-user-3-line me-2"></i>Pelaksana
                                                @elseif($peran == 'pengawas')
                                                    <i class="ri-eye-line me-2"></i>Pengawas
                                                @else
                                                    <i class="ri-user-voice-line me-2"></i>Konsultan
                                                @endif
                                            </h6>

                                            @foreach ($items as $stakeholder)
                                                <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="flex-grow-1">
                                                            <strong class="d-block">{{ $stakeholder->nama }}</strong>
                                                            @if ($stakeholder->jabatan)
                                                                <small
                                                                    class="text-muted d-block">{{ $stakeholder->jabatan }}</small>
                                                            @endif
                                                            @if ($stakeholder->unit_organisasi)
                                                                <small class="text-muted d-block">
                                                                    <i
                                                                        class="ri-building-line me-1"></i>{{ $stakeholder->unit_organisasi }}
                                                                </small>
                                                            @endif
                                                            @if ($stakeholder->email)
                                                                <small class="text-muted d-block">
                                                                    <i
                                                                        class="ri-mail-line me-1"></i>{{ $stakeholder->email }}
                                                                </small>
                                                            @endif
                                                            @if ($stakeholder->telepon)
                                                                <small class="text-muted d-block">
                                                                    <i
                                                                        class="ri-phone-line me-1"></i>{{ $stakeholder->telepon }}
                                                                </small>
                                                            @endif
                                                            @if ($stakeholder->tanggung_jawab)
                                                                <p class="text-muted mt-2 mb-0 small">
                                                                    {{ $stakeholder->tanggung_jawab }}</p>
                                                            @endif
                                                        </div>
                                                        @if ($canManage)
                                                            <div class="ms-2 d-flex flex-column gap-1">
                                                                <a href="{{ route('risk-information.stakeholder.edit', $stakeholder) }}"
                                                                    class="btn btn-warning btn-sm">
                                                                    <i class="ri-edit-line"></i>
                                                                </a>
                                                                <form
                                                                    action="{{ route('risk-information.stakeholder.destroy', $stakeholder) }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('Yakin ingin menghapus stakeholder ini?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                                        <i class="ri-delete-bin-line"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info mb-0">
                                <i class="ri-information-line me-2"></i>Belum ada stakeholder yang terdaftar
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
