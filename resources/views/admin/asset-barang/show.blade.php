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
                        @if (in_array(auth()->user()->role->nama, ['diskominfo', 'admin dinas', 'opd']))
                            <a href="{{ route('asset-barang.edit', $assetBarang->id) }}" class="btn btn-warning">
                                <i class="ri-edit-line me-1"></i>Edit
                            </a>
                        @endif
                        
                        {{-- Tombol Verifikasi untuk Verifikator --}}
                        @if (auth()->user()->role->nama === 'verifikator')
                            @if ($assetBarang->status === 'pending')
                                <form action="{{ route('asset-barang.approve', $assetBarang->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui permohonan asset ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="ri-check-line me-1"></i>Setujui
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger" onclick="showRejectModal('{{ route('asset-barang.reject', $assetBarang->id) }}')">
                                    <i class="ri-close-line me-1"></i>Tolak
                                </button>
                            @elseif ($assetBarang->status === 'pending_decommission')
                                <form action="{{ route('asset-barang.decommission.approve', $assetBarang->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui penonaktifan asset ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="ri-check-line me-1"></i>Setujui Penonaktifan
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger" onclick="showRejectModal('{{ route('asset-barang.decommission.reject', $assetBarang->id) }}')">
                                    <i class="ri-close-line me-1"></i>Tolak Penonaktifan
                                </button>
                            @elseif ($assetBarang->status === 'pending_disposal')
                                <form action="{{ route('asset-barang.disposal.approve', $assetBarang->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui penghapusan asset ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="ri-check-line me-1"></i>Setujui Penghapusan
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger" onclick="showRejectModal('{{ route('asset-barang.disposal.reject', $assetBarang->id) }}')">
                                    <i class="ri-close-line me-1"></i>Tolak Penghapusan
                                </button>
                            @endif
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
                                    @if ($assetBarang->kode_bmd)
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
                                            'pending' => 'warning',
                                            'aktif' => 'success',
                                            'non_aktif' => 'secondary',
                                            'pending_decommission' => 'warning',
                                            'pending_disposal' => 'danger',
                                            'pemeliharaan' => 'info',
                                            'rusak' => 'danger',
                                            'ditolak' => 'danger',
                                            'dihapus' => 'dark',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Pending',
                                            'aktif' => 'Aktif',
                                            'non_aktif' => 'Non-Aktif',
                                            'pending_decommission' => 'Pending Penonaktifan',
                                            'pending_disposal' => 'Pending Penghapusan',
                                            'pemeliharaan' => 'Pemeliharaan',
                                            'rusak' => 'Rusak',
                                            'ditolak' => 'Ditolak',
                                            'dihapus' => 'Dihapus',
                                        ];
                                        $color = $statusColors[$assetBarang->status] ?? 'secondary';
                                        $label = $statusLabels[$assetBarang->status] ?? ucfirst($assetBarang->status);
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ $label }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kondisi</td>
                                <td>
                                    @php
                                        $kondisiColors = [
                                            'baik' => 'success',
                                            'rusak-ringan' => 'warning',
                                            'rusak-berat' => 'danger',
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
                                <td>{{ $assetBarang->unitKerja->dinas->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Unit Kerja</td>
                                <td>{{ $assetBarang->unitKerja->nama ?? '-' }}</td>
                            <tr>
                                <td class="fw-bold">Lokasi</td>
                                <td>{{ $assetBarang->assetBarang->lokasi->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Penanggung Jawab</td>
                                <td>{{ $assetBarang->penanggung_jawab ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Vendor</td>
                                <td>{{ $assetBarang->assetBarang->vendor->nama ?? '-' }}</td>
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
                                    @if ($assetBarang->assetBarang && $assetBarang->assetBarang->nilai_perolehan)
                                        <strong class="text-success">Rp
                                            {{ number_format($assetBarang->assetBarang->nilai_perolehan, 0, ',', '.') }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Perolehan</td>
                                <td>
                                    @if ($assetBarang->assetBarang && $assetBarang->assetBarang->tanggal_perolehan)
                                        {{ \Carbon\Carbon::parse($assetBarang->assetBarang->tanggal_perolehan)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">Lampiran File</td>
                                <td>
                                    @if ($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_file)
                                        <a href="{{ Storage::url($assetBarang->assetBarang->lampiran_file) }}"
                                            target="_blank" class="btn btn-sm btn-outline-info">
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
                                    @if ($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_link)
                                        <a href="{{ $assetBarang->assetBarang->lampiran_link }}" target="_blank"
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

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required placeholder="Masukkan alasan penolakan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="ri-close-line me-1"></i>Tolak Permohonan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function showRejectModal(actionUrl) {
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    const form = document.getElementById('rejectForm');
    form.action = actionUrl;
    modal.show();
}
</script>
@endpush
