@extends('partials.layouts.master')

@section('title', 'Verifikasi Permohonan Asset | Arise Digital App')

@section('title-sub', 'Verifikasi Permohonan Asset')
@section('pagetitle', 'Daftar Permohonan Asset yang Butuh Verifikasi')

@push('css')
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body,
        html {
            overflow-x: hidden !important;
        }

        .table-responsive {
            border-radius: 0.375rem;
            max-height: calc(100vh - 300px);
            overflow-y: auto;
            overflow-x: auto;
            position: relative;
        }

        .table-responsive table {
            margin-bottom: 0;
            width: 100%;
            table-layout: auto;
        }

        .table-responsive table td,
        .table-responsive table th {
            vertical-align: middle;
            white-space: normal;
            word-wrap: break-word;
        }

        .table-responsive table th {
            font-size: 0.875rem;
            padding: 0.75rem 0.5rem;
        }

        .table-responsive table td {
            font-size: 0.875rem;
            padding: 0.75rem 0.5rem;
        }

        .table-responsive thead th {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
        }

        .badge-pending {
            background-color: #ffc107;
            color: #000;
        }

        .badge-decommission {
            background-color: #ff9800;
            color: #fff;
        }

        .badge-disposal {
            background-color: #f44336;
            color: #fff;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <!-- Flash data holder for SweetAlert messages -->
        <div id="flash-data" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display:none">
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title mb-0">
                            <i class="ri-check-double-line"></i> Permohonan Asset Butuh Verifikasi
                        </h5>
                        <small class="text-muted">Total: <span
                                id="total-pending">{{ $pendingApprovals->count() + $pendingDecommissions->count() + $pendingDisposals->count() }}</span>
                            permohonan menunggu</small>
                    </div>
                </div>
            </div>

            <!-- Nav Tabs -->
            <div class="card-body">
                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#pending-approval" role="tab">
                            <span class="d-block d-sm-none"><i class="ri-time-line"></i></span>
                            <span class="d-none d-sm-block">
                                <i class="ri-time-line me-2"></i>Asset Baru
                                <span class="badge bg-warning ms-2">{{ $pendingApprovals->count() }}</span>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#pending-decommission" role="tab">
                            <span class="d-block d-sm-none"><i class="ri-pause-circle-line"></i></span>
                            <span class="d-none d-sm-block">
                                <i class="ri-pause-circle-line me-2"></i>Penonaktifan
                                <span class="badge bg-warning ms-2">{{ $pendingDecommissions->count() }}</span>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#pending-disposal" role="tab">
                            <span class="d-block d-sm-none"><i class="ri-delete-bin-line"></i></span>
                            <span class="d-none d-sm-block">
                                <i class="ri-delete-bin-line me-2"></i>Penghapusan
                                <span class="badge bg-warning ms-2">{{ $pendingDisposals->count() }}</span>
                            </span>
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content pt-3">
                    <!-- Pending Approval (Asset Baru) -->
                    <div class="tab-pane active" id="pending-approval" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 12%;">Kode BMD</th>
                                        <th style="width: 20%;">Nama Asset</th>
                                        <th style="width: 10%;">Kategori</th>
                                        <th style="width: 15%;">Unit Kerja</th>
                                        <th style="width: 10%;">Tanggal Pengajuan</th>
                                        <th style="width: 8%;">Status</th>
                                        <th style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendingApprovals as $index => $asset)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $asset->kode_bmd ?? '-' }}</td>
                                            <td>
                                                <strong>{{ $asset->nama_asset }}</strong>
                                                <br><small class="text-muted">{{ $asset->nomor_seri ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ strtoupper($asset->kategori) }}</span>
                                            </td>
                                            <td>{{ $asset->unitKerja->nama ?? '-' }}</td>
                                            <td>{{ $asset->created_at->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge badge-pending">Pending</span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('asset-barang.show', $asset->id) }}"
                                                        class="btn btn-info" title="Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    {{-- <form action="{{ route('asset-barang.approve', $asset->id) }}" method="POST" style="display: inline;" class="approve-form">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Setujui">
                                                    <i class="ri-check-line"></i>
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-danger" title="Tolak" onclick="rejectAsset({{ $asset->id }}, 'asset-barang.reject')">
                                                <i class="ri-close-line"></i>
                                            </button> --}}
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="ri-inbox-line" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Tidak ada permohonan asset baru yang menunggu
                                                    verifikasi</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pending Decommission (Penonaktifan) -->
                    <div class="tab-pane" id="pending-decommission" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 12%;">Kode BMD</th>
                                        <th style="width: 20%;">Nama Asset</th>
                                        <th style="width: 10%;">Kategori</th>
                                        <th style="width: 15%;">Unit Kerja</th>
                                        <th style="width: 10%;">Tanggal Pengajuan</th>
                                        <th style="width: 8%;">Status</th>
                                        <th style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendingDecommissions as $index => $asset)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $asset->kode_bmd ?? '-' }}</td>
                                            <td>
                                                <strong>{{ $asset->nama_asset }}</strong>
                                                <br><small class="text-muted">{{ $asset->nomor_seri ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ strtoupper($asset->kategori) }}</span>
                                            </td>
                                            <td>{{ $asset->unitKerja->nama ?? '-' }}</td>
                                            <td>{{ $asset->updated_at->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge badge-decommission">Pending Decommission</span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('asset-barang.show', $asset->id) }}"
                                                        class="btn btn-info" title="Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <form
                                                        action="{{ route('asset-barang.decommission.approve', $asset->id) }}"
                                                        method="POST" style="display: inline;" class="approve-form">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success"
                                                            title="Setujui Penonaktifan">
                                                            <i class="ri-check-line"></i>
                                                        </button>
                                                    </form>
                                                    <button type="button" class="btn btn-danger"
                                                        title="Tolak Penonaktifan"
                                                        onclick="rejectAsset({{ $asset->id }}, 'asset-barang.decommission.reject')">
                                                        <i class="ri-close-line"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="ri-inbox-line" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Tidak ada pengajuan penonaktifan asset yang
                                                    menunggu verifikasi</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pending Disposal (Penghapusan) -->
                    <div class="tab-pane" id="pending-disposal" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 12%;">Kode BMD</th>
                                        <th style="width: 20%;">Nama Asset</th>
                                        <th style="width: 10%;">Kategori</th>
                                        <th style="width: 15%;">Unit Kerja</th>
                                        <th style="width: 10%;">Tanggal Pengajuan</th>
                                        <th style="width: 8%;">Status</th>
                                        <th style="width: 20%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendingDisposals as $index => $asset)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $asset->kode_bmd ?? '-' }}</td>
                                            <td>
                                                <strong>{{ $asset->nama_asset }}</strong>
                                                <br><small class="text-muted">{{ $asset->nomor_seri ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ strtoupper($asset->kategori) }}</span>
                                            </td>
                                            <td>{{ $asset->unitKerja->nama ?? '-' }}</td>
                                            <td>{{ $asset->updated_at->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge badge-disposal">Pending Disposal</span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('asset-barang.show', $asset->id) }}"
                                                        class="btn btn-info" title="Detail">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <form
                                                        action="{{ route('asset-barang.disposal.approve', $asset->id) }}"
                                                        method="POST" style="display: inline;" class="approve-form">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success"
                                                            title="Setujui Penghapusan">
                                                            <i class="ri-check-line"></i>
                                                        </button>
                                                    </form>
                                                    <button type="button" class="btn btn-danger"
                                                        title="Tolak Penghapusan"
                                                        onclick="rejectAsset({{ $asset->id }}, 'asset-barang.disposal.reject')">
                                                        <i class="ri-close-line"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="ri-inbox-line" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Tidak ada pengajuan penghapusan asset yang
                                                    menunggu verifikasi</p>
                                            </td>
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
                            <label for="rejection_reason" class="form-label">Alasan Penolakan <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required
                                placeholder="Masukkan alasan penolakan..."></textarea>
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
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check for flash messages
            const flashData = document.getElementById('flash-data');
            if (flashData) {
                const successMsg = flashData.dataset.success;
                const errorMsg = flashData.dataset.error;

                if (successMsg) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: successMsg,
                        timer: 3000,
                        showConfirmButton: false
                    });
                }

                if (errorMsg) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: errorMsg,
                        confirmButtonText: 'OK'
                    });
                }
            }

            // Handle approve form submission
            document.querySelectorAll('.approve-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Konfirmasi',
                        text: 'Apakah Anda yakin ingin menyetujui permohonan ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Setujui',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });

        // Reject function
        function rejectAsset(assetId, routeName) {
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            const form = document.getElementById('rejectForm');

            // Set form action dynamically
            form.action = '/' + routeName.replace('.', '/').replace('asset-barang', 'asset-barang') + '/' + assetId;

            modal.show();
        }
    </script>
@endpush
