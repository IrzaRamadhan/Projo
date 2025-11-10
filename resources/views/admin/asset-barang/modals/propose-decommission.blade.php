{{-- Modal: Propose Decommission --}}
<div class="modal fade" id="modalProposeDecommission" tabindex="-1" aria-labelledby="modalProposeDecommissionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('asset-barang.decommission.propose', $asset->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalProposeDecommissionLabel">
                        <i class="ri-shut-down-line me-2"></i>Ajukan Decommission
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-warning border-0">
                        <div class="d-flex align-items-start">
                            <i class="ri-alert-line fs-4 me-2"></i>
                            <div>
                                <strong>Perhatian!</strong><br>
                                Pengajuan decommission akan menghentikan operasional asset setelah disetujui verifikator.
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alasan_penghentian" class="form-label">
                            Alasan Decommission <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" 
                                  id="alasan_penghentian" 
                                  name="reason" 
                                  rows="4" 
                                  required 
                                  placeholder="Jelaskan alasan mengapa asset ini perlu di-decommission (contoh: sudah rusak berat, masa pakai habis, tidak efisien, dll.)"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ri-send-plane-line me-1"></i>Ajukan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
