{{-- Modal: Reject Decommission --}}
<div class="modal fade" id="modalRejectDecommission" tabindex="-1" aria-labelledby="modalRejectDecommissionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('asset-barang.decommission.verify', $asset->id) }}" method="POST">
                @csrf
                <input type="hidden" name="approved" value="0">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalRejectDecommissionLabel">
                        <i class="ri-close-line me-2"></i>Tolak Decommission
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="catatan_verifikasi" class="form-label">
                            Catatan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" 
                                  id="catatan_verifikasi" 
                                  name="notes" 
                                  rows="4" 
                                  required 
                                  placeholder="Jelaskan alasan penolakan decommission"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ri-close-circle-line me-1"></i>Tolak Decommission
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
