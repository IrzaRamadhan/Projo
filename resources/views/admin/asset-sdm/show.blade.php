@extends('partials.layouts.master')

@section('title', 'Detail Asset SDM | Arise Digital App')

@section('title-sub', 'Asset SDM Management')
@section('pagetitle', 'Detail Asset SDM')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0">Detail Asset SDM</h6>
                <div class="btn-group">
                    @if(in_array(auth()->user()->role->name, ['diskominfo', 'admin dinas', 'opd']))
                    <a href="{{ route('asset-sdm.edit', $assetSdm->id) }}" class="btn btn-warning">
                        <i class="ri-edit-line me-1"></i>Edit
                    </a>
                    @endif
                    <a href="{{ route('asset-sdm.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Basic Information -->
            <h6 class="text-primary mb-3">Informasi Dasar Asset</h6>
            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">Nama Asset</td>
                            <td>{{ $assetSdm->nama_asset }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Kode BMD</td>
                            <td>
                                @if($assetSdm->kode_bmd)
                                    <span class="badge bg-info">{{ $assetSdm->kode_bmd }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Kategori</td>
                            <td>{{ $assetSdm->kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'aktif' => 'success',
                                        'non-aktif' => 'secondary',
                                        'dalam-perbaikan' => 'warning',
                                        'decommissioned' => 'danger',
                                        'disposed' => 'dark'
                                    ];
                                    $color = $statusColors[$assetSdm->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ ucfirst($assetSdm->status) }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">Dinas</td>
                            <td>{{ $assetSdm->dinas->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Lokasi</td>
                            <td>{{ $assetSdm->lokasi->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Dibuat</td>
                            <td>{{ $assetSdm->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Diupdate</td>
                            <td>{{ $assetSdm->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- SDM Information -->
            <hr>
            <h6 class="text-primary mb-3">Informasi SDM</h6>
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">NIP</td>
                            <td>{{ $assetSdm->assetSdm->nip ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jabatan</td>
                            <td>{{ $assetSdm->assetSdm->jabatan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Unit Kerja</td>
                            <td>{{ $assetSdm->assetSdm->unitKerja->nama ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">SDM Parent</td>
                            <td>
                                @if($assetSdm->assetSdm && $assetSdm->assetSdm->sdm_parent_id)
                                    @php
                                        $parent = \App\Models\AssetSdm::find($assetSdm->assetSdm->sdm_parent_id);
                                    @endphp
                                    {{ $parent->asset->nama_asset ?? 'Asset #' . $assetSdm->assetSdm->sdm_parent_id }}
                                @else
                                    <span class="text-muted">Tidak ada parent</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Catatan</td>
                            <td>{{ $assetSdm->assetSdm->catatan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</main>
@endsection
