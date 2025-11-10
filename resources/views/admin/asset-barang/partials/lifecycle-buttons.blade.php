{{-- Lifecycle Action Buttons for Asset Detail Page --}}
@php
    // Gunakan $assetBarang jika ada, fallback ke $asset
    $asset = $assetBarang ?? $asset ?? null;
    if (!$asset) {
        return; // Exit jika tidak ada asset
    }
@endphp

<div class="card mt-3">
    <div class="card-header bg-primary text-white">
        <h6 class="mb-0"><i class="ri-refresh-line me-2"></i>Manajemen Siklus Hidup Asset</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @php
                $user = auth()->user();
                $userRole = strtolower($user->role->name ?? '');
                $isOPD = $userRole === 'opd';
                $isAdminDinas = $userRole === 'admin dinas';
                $isDiskominfo = $userRole === 'diskominfo';
                $isVerifikator = $userRole === 'verifikator';
                
                $canManage = $isOPD || $isAdminDinas || $isDiskominfo;
                $canVerify = $isVerifikator || $isAdminDinas || $isDiskominfo;

            @endphp

            {{-- AKTIF Status --}}
            @if($asset->status === 'aktif')
                @if($canManage)
                    <div class="col-md-6 col-lg-4">
                        <form action="{{ route('asset-barang.maintenance.start', $asset->id) }}" method="POST" onsubmit="return confirm('Asset akan dipindahkan ke status pemeliharaan. Lanjutkan?')">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-warning w-100" 
                                    title="Pindahkan ke status pemeliharaan">
                                <i class="ri-tools-line me-1"></i>Mulai Pemeliharaan
                            </button>
                        </form>
                    </div>
                    
                    <div class="col-md-6 col-lg-4">
                        <button type="button" 
                                class="btn btn-danger w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalProposeDecommission"
                                title="Ajukan penghentian asset">
                            <i class="ri-shut-down-line me-1"></i>Usulkan Penghentian
                        </button>
                    </div>
                @endif
            @endif

            {{-- PEMELIHARAAN Status --}}
            @if($asset->status === 'pemeliharaan')
                @if($canManage)
                    <div class="col-12">
                        <div class="alert alert-warning mb-0">
                            <i class="ri-tools-fill me-2"></i>
                            <strong>Asset sedang dalam pemeliharaan.</strong> 
                            Silakan lengkapi form pemeliharaan untuk menyelesaikan.
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-4">
                        <button type="button" 
                                class="btn btn-success w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalCompleteMaintenance"
                                title="Selesaikan pemeliharaan dengan mengisi form lengkap">
                            <i class="ri-check-line me-1"></i>Selesaikan Pemeliharaan
                        </button>
                    </div>
                @endif
            @endif

            {{-- NON-AKTIF Status (Decommissioned) --}}
            @if($asset->status === 'non-aktif' && $asset->status_penghentian === 'disetujui')
                @if($canManage)
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">
                            <i class="ri-shut-down-line me-2"></i>
                            <strong>Asset tidak aktif.</strong> 
                            Asset ini telah di-decommission.
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-4">
                        <button type="button" 
                                class="btn btn-dark w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalProposeDisposal"
                                title="Ajukan pembuangan asset">
                            <i class="ri-delete-bin-line me-1"></i>Usulkan Pembuangan
                        </button>
                    </div>
                @else
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">
                            <i class="ri-shut-down-line me-2"></i>
                            Asset tidak aktif (decommissioned).
                        </div>
                    </div>
                @endif
            @endif

            {{-- DIHAPUS Status --}}
            @if($asset->status === 'dihapus')
                <div class="col-12">
                    <div class="alert alert-dark mb-0">
                        <i class="ri-delete-bin-fill me-2"></i>
                        <strong>Asset telah dihapus.</strong> 
                        Dihapus pada: {{ $asset->tanggal_pembuangan ? $asset->tanggal_pembuangan->format('d M Y H:i') : '-' }}
                        @if($asset->metode_pembuangan)
                            <br>Metode: <span class="badge bg-dark">{{ ucfirst($asset->metode_pembuangan) }}</span>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Pending Decommission --}}
            @if($asset->status_penghentian === 'diusulkan')
                <div class="col-12">
                    <div class="alert alert-warning mb-0">
                        <i class="ri-alert-line me-2"></i>
                        <strong>Pengajuan Decommission Menunggu Verifikasi</strong>
                        <br>Diajukan oleh: {{ $asset->pengusulPenghentian->name ?? '-' }} 
                        pada {{ $asset->tanggal_usulan_penghentian ? $asset->tanggal_usulan_penghentian->format('d M Y H:i') : '-' }}
                        <br>Alasan: {{ $asset->alasan_penghentian }}
                    </div>
                </div>
                
                @if($canVerify)
                    <div class="col-md-6 col-lg-4">
                        <form action="{{ route('asset-barang.decommission.verify', $asset->id) }}" method="POST" onsubmit="return confirm('Setujui decommission? Asset akan menjadi NON-AKTIF.')">
                            @csrf
                            <input type="hidden" name="approved" value="1">
                            <button type="submit" 
                                    class="btn btn-success w-100" 
                                    title="Setujui decommission">
                                <i class="ri-check-line me-1"></i>Setujui Penghentian
                            </button>
                        </form>
                    </div>
                    
                    <div class="col-md-6 col-lg-4">
                        <button type="button" 
                                class="btn btn-danger w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalRejectDecommission"
                                title="Tolak decommission">
                            <i class="ri-close-line me-1"></i>Tolak Penghentian
                        </button>
                    </div>
                @endif
            @endif

            {{-- DIHAPUS Status --}}
            @if($asset->status === 'dihapus')
                <div class="alert alert-dark mb-0 w-100">
                    <i class="ri-delete-bin-fill me-2"></i>
                    <strong>Asset telah dihapus.</strong> 
                    Dihapus pada: {{ $asset->tanggal_pembuangan ? $asset->tanggal_pembuangan->format('d M Y H:i') : '-' }}
                    @if($asset->metode_pembuangan)
                        <br>Metode: <span class="badge bg-dark">{{ ucfirst($asset->metode_pembuangan) }}</span>
                    @endif
                </div>
            @endif

            {{-- Pending Decommission --}}
            @if($asset->status_penghentian === 'diusulkan')
                <div class="alert alert-warning mb-0 w-100">
                    <i class="ri-alert-line me-2"></i>
                    <strong>Pengajuan Decommission Menunggu Verifikasi</strong>
                    <br>Diajukan oleh: {{ $asset->pengusulPenghentian->name ?? '-' }} 
                    pada {{ $asset->tanggal_usulan_penghentian ? $asset->tanggal_usulan_penghentian->format('d M Y H:i') : '-' }}
                    <br>Alasan: {{ $asset->alasan_penghentian }}
                </div>
                
                @if($canVerify)
                    <form action="{{ route('asset-barang.decommission.verify', $asset->id) }}" method="POST" onsubmit="return confirm('Setujui decommission? Asset akan menjadi NON-AKTIF.')">
                        @csrf
                        <input type="hidden" name="approved" value="1">
                        <button type="submit" 
                                class="btn btn-success" 
                                title="Setujui decommission">
                            <i class="ri-check-line me-1"></i>Setujui Decommission
                        </button>
                    </form>
                    
                    <button type="button" 
                            class="btn btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalRejectDecommission"
                            title="Tolak decommission">
                        <i class="ri-close-line me-1"></i>Tolak Decommission
                    </button>
                @endif
            @endif

            {{-- Pending Disposal --}}
            @if($asset->status_pembuangan === 'diusulkan')
                <div class="col-12">
                    <div class="alert alert-dark mb-0">
                        <i class="ri-alert-line me-2"></i>
                        <strong>Pengajuan Disposal Menunggu Verifikasi</strong>
                        <br>Diajukan oleh: {{ $asset->pengusulPembuangan->name ?? '-' }} 
                        pada {{ $asset->tanggal_usulan_pembuangan ? $asset->tanggal_usulan_pembuangan->format('d M Y H:i') : '-' }}
                        <br>Alasan: {{ $asset->alasan_pembuangan }}
                        <br>Metode: <span class="badge bg-dark">{{ ucfirst($asset->metode_pembuangan ?? '-') }}</span>
                    </div>
                </div>
                
                @if($canVerify)
                    <div class="col-md-6 col-lg-4">
                        <form action="{{ route('asset-barang.disposal.verify', $asset->id) }}" method="POST" onsubmit="return confirm('Setujui disposal? Asset akan DIHAPUS dari sistem!')">
                            @csrf
                            <input type="hidden" name="approved" value="1">
                            <button type="submit" 
                                    class="btn btn-success w-100" 
                                    title="Setujui disposal">
                                <i class="ri-check-line me-1"></i>Setujui Pembuangan
                            </button>
                        </form>
                    </div>
                    
                    <div class="col-md-6 col-lg-4">
                        <button type="button" 
                                class="btn btn-danger w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalRejectDisposal"
                                title="Tolak disposal">
                            <i class="ri-close-line me-1"></i>Tolak Pembuangan
                        </button>
                    </div>
                @endif
            @endif

            {{-- Ditolak Status --}}
            @if($asset->status_penghentian === 'ditolak')
                <div class="col-12">
                    <div class="alert alert-danger mb-0">
                        <i class="ri-close-circle-line me-2"></i>
                        <strong>Pengajuan Decommission Ditolak</strong>
                        <br>Diverifikasi oleh: {{ $asset->verifikatorPenghentian->name ?? '-' }}
                        <br>Catatan: {{ $asset->catatan_verifikasi_penghentian ?? '-' }}
                    </div>
                </div>
            @endif

            @if($asset->status_pembuangan === 'ditolak')
                <div class="col-12">
                    <div class="alert alert-danger mb-0">
                        <i class="ri-close-circle-line me-2"></i>
                        <strong>Pengajuan Disposal Ditolak</strong>
                        <br>Diverifikasi oleh: {{ $asset->verifikatorPembuangan->name ?? '-' }}
                        <br>Catatan: {{ $asset->catatan_verifikasi_pembuangan ?? '-' }}
                    </div>
                </div>
            @endif

            {{-- Lifecycle History Link --}}
            <div class="col-12 mt-3">
                <div class="border-top pt-3">
                    <a href="#lifecycle-history" 
                       class="btn btn-outline-primary btn-sm"
                       title="Lihat riwayat siklus hidup asset">
                        <i class="ri-history-line me-1"></i>Riwayat Siklus Hidup
                    </a>
                    <small class="text-muted ms-2">(Coming soon)</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Include Modals --}}
@include('admin.asset-barang.modals.complete-maintenance')
@include('admin.asset-barang.modals.propose-decommission')
@include('admin.asset-barang.modals.reject-decommission')
@include('admin.asset-barang.modals.propose-disposal')
@include('admin.asset-barang.modals.reject-disposal')

