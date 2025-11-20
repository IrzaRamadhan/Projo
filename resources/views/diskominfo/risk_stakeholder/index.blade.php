@extends('partials.layouts.master')

@section('title', 'Kelola Stakeholder')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Kelola Stakeholder</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('risk-information.index') }}">Informasi Umum</a></li>
                        <li class="breadcrumb-item active">Stakeholder</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Daftar Stakeholder</h5>
                    <a href="{{ route('diskominfo.risk-stakeholder.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Stakeholder
                    </a>
                </div>
                <div class="card-body">
                    @if($stakeholders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Peran</th>
                                        <th>Unit Organisasi</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th width="120" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stakeholders as $index => $stakeholder)
                                    <tr>
                                        <td>{{ $stakeholders->firstItem() + $index }}</td>
                                        <td>
                                            <strong>{{ $stakeholder->nama }}</strong>
                                        </td>
                                        <td>{{ $stakeholder->jabatan }}</td>
                                        <td>
                                            @php
                                                $peranBadges = [
                                                    'pemilik_risiko' => 'bg-danger',
                                                    'koordinator' => 'bg-primary',
                                                    'pelaksana' => 'bg-info',
                                                    'pengawas' => 'bg-warning',
                                                    'konsultan' => 'bg-success'
                                                ];
                                                $peranLabels = [
                                                    'pemilik_risiko' => 'Pemilik Risiko',
                                                    'koordinator' => 'Koordinator',
                                                    'pelaksana' => 'Pelaksana',
                                                    'pengawas' => 'Pengawas',
                                                    'konsultan' => 'Konsultan'
                                                ];
                                            @endphp
                                            <span class="badge {{ $peranBadges[$stakeholder->peran] ?? 'bg-secondary' }}">
                                                {{ $peranLabels[$stakeholder->peran] ?? ucfirst($stakeholder->peran) }}
                                            </span>
                                        </td>
                                        <td>{{ $stakeholder->unit_organisasi }}</td>
                                        <td>{{ $stakeholder->email }}</td>
                                        <td>
                                            @if($stakeholder->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('diskominfo.risk-stakeholder.edit', $stakeholder->id) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Edit">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <form action="{{ route('diskominfo.risk-stakeholder.destroy', $stakeholder->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus stakeholder {{ $stakeholder->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $stakeholders->links() }}
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="ri-information-line me-2"></i>Belum ada data stakeholder. 
                            <a href="{{ route('diskominfo.risk-stakeholder.create') }}" class="alert-link">Tambah sekarang</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
