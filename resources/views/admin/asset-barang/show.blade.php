@extends('partials.layouts.master')

@section('title', 'Detail Asset Barang | Arise Digital App')

@section('title-sub', 'Asset Barang Management')
@section('pagetitle', 'Detail Asset Barang')

@push('css')
<style>
    .info-row {
        border-bottom: 1px solid #f0f0f0;
        padding: 0.75rem 0;
    }
    .info-row:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    @include('components.alert')
    
    <div class="card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0">Detail Asset Barang</h6>
                <div class="btn-group">
                    @if(in_array(auth()->user()->role->name, ['diskominfo', 'admin dinas', 'opd']))
                    <a href="{{ route('asset-barang.edit', $assetBarang->id) }}" class="btn btn-warning">
                        <i class="ri-edit-line me-1"></i>Edit
                    </a>
                    @endif
                    <a href="{{ route('asset-barang.index') }}" class="btn btn-outline-secondary">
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
                            <td>{{ $assetBarang->nama_asset }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Kode BMD</td>
                            <td>
                                @if($assetBarang->kode_bmd)
                                    <span class="badge bg-info">{{ $assetBarang->kode_bmd }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Nomor Seri</td>
                            <td>{{ $assetBarang->nomor_seri ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Kategori</td>
                            <td>{{ $assetBarang->kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Sub Kategori</td>
                            <td>{{ $assetBarang->assetBarang->subKategori->nama ?? '-' }}</td>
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
                                    $color = $statusColors[$assetBarang->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ ucfirst($assetBarang->status) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Kondisi</td>
                            <td>
                                @php
                                    $kondisiColors = [
                                        'baik' => 'success',
                                        'rusak-ringan' => 'warning',
                                        'rusak-berat' => 'danger'
                                    ];
                                    $kondisi = $assetBarang->assetBarang->kondisi ?? 'baik';
                                    $color = $kondisiColors[$kondisi] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    {{ ucfirst(str_replace('-', ' ', $kondisi)) }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">Dinas</td>
                            <td>{{ $assetBarang->dinas->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Lokasi</td>
                            <td>
                                {{ $assetBarang->lokasi->nama ?? '-' }}
                                @if(in_array(auth()->user()->role->name, ['diskominfo', 'admin dinas', 'opd']))
                                    <br>
                                    <small class="text-muted">
                                        <a href="{{ route('lokasi.create') }}" target="_blank" class="badge bg-primary text-decoration-none mt-1">
                                            <i class="ri-add-line"></i> Tambah Lokasi Baru
                                        </a>
                                    </small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Penanggung Jawab</td>
                            <td>{{ $assetBarang->assetBarang->penanggungJawab->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Vendor</td>
                            <td>
                                {{ $assetBarang->assetBarang->vendor->nama ?? '-' }}
                                @if(in_array(auth()->user()->role->name, ['diskominfo', 'admin dinas', 'opd']))
                                    <br>
                                    <small class="text-muted">
                                        <a href="{{ route('vendor.create') }}" target="_blank" class="badge bg-primary text-decoration-none mt-1">
                                            <i class="ri-add-line"></i> Tambah Vendor Baru
                                        </a>
                                    </small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Dibuat</td>
                            <td>{{ $assetBarang->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Diupdate</td>
                            <td>{{ $assetBarang->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Barang Details -->
            <hr>
            <h6 class="text-primary mb-3">Informasi Detail Barang</h6>
            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">Nilai Perolehan</td>
                            <td>
                                @if($assetBarang->assetBarang && $assetBarang->assetBarang->nilai_perolehan)
                                    <strong class="text-success">Rp {{ number_format($assetBarang->assetBarang->nilai_perolehan, 0, ',', '.') }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Tanggal Perolehan</td>
                            <td>
                                @if($assetBarang->assetBarang && $assetBarang->assetBarang->tanggal_perolehan)
                                    {{ \Carbon\Carbon::parse($assetBarang->assetBarang->tanggal_perolehan)->format('d M Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Asset Parent</td>
                            <td>
                                @if($assetBarang->assetBarang && $assetBarang->assetBarang->asset_parent_id)
                                    @php
                                        $parent = \App\Models\Asset::find($assetBarang->assetBarang->asset_parent_id);
                                    @endphp
                                    <a href="{{ route('asset-barang.show', $parent->id) }}" class="text-primary">
                                        {{ $parent->nama_asset ?? 'Asset #' . $assetBarang->assetBarang->asset_parent_id }}
                                    </a>
                                    <span class="badge bg-info ms-2">Child Asset</span>
                                @else
                                    <span class="text-muted">Tidak ada parent</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status Relasi</td>
                            <td>
                                @if($assetBarang->assetBarang && $assetBarang->assetBarang->is_parent)
                                    <span class="badge bg-success">Parent Asset</span>
                                    @php
                                        $childCount = \App\Models\AssetBarang::where('asset_parent_id', $assetBarang->id)->count();
                                    @endphp
                                    <small class="text-muted ms-2">({{ $childCount }} child assets)</small>
                                @elseif($assetBarang->assetBarang && $assetBarang->assetBarang->is_child)
                                    <span class="badge bg-info">Child Asset</span>
                                @else
                                    <span class="badge bg-secondary">Standalone Asset</span>
                                @endif
                            </td>
                        </tr>
                        @if($assetBarang->assetBarang && $assetBarang->assetBarang->is_parent)
                        <tr>
                            <td class="fw-bold">Child Assets</td>
                            <td>
                                @php
                                    $children = \App\Models\AssetBarang::where('asset_parent_id', $assetBarang->id)->with('asset')->get();
                                @endphp
                                @if($children->count() > 0)
                                    <ul class="list-unstyled mb-0">
                                        @foreach($children as $child)
                                            <li>
                                                <a href="{{ route('asset-barang.show', $child->asset_id) }}" class="text-primary">
                                                    <i class="ri-corner-down-right-line me-1"></i>{{ $child->asset->nama_asset ?? 'Asset #' . $child->asset_id }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">Tidak ada child assets</span>
                                @endif
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
                
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="fw-bold">Lampiran File</td>
                            <td>
                                @if($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_file)
                                    <a href="{{ Storage::url($assetBarang->assetBarang->lampiran_file) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-info">
                                        <i class="ri-file-line me-1"></i>Lihat File
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Lampiran Link</td>
                            <td>
                                @if($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_link)
                                    <a href="{{ $assetBarang->assetBarang->lampiran_link }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="ri-external-link-line me-1"></i>Buka Link
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Keterangan</td>
                            <td>{{ $assetBarang->assetBarang->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Lifecycle Management Section --}}
    @include('admin.asset-barang.partials.lifecycle-buttons')
</div>
</main>
@endsection
