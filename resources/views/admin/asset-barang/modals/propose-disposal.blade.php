{{-- Modal: Propose Disposal --}}
<div class="modal fade" id="modalProposeDisposal" tabindex="-1" aria-labelledby="modalProposeDisposalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('asset-barang.disposal.propose', $asset->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalProposeDisposalLabel">
                        <i class="ri-delete-bin-line me-2"></i>Ajukan Disposal
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-danger border-0">
                        <div class="d-flex align-items-start">
                            <i class="ri-error-warning-line fs-4 me-2"></i>
                            <div>
                                <strong>Perhatian!</strong><br>
                                Pengajuan disposal akan menghapus asset dari sistem setelah disetujui verifikator. Proses ini tidak dapat dibatalkan.
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alasan_pembuangan" class="form-label">
                            Alasan Disposal <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" 
                                  id="alasan_pembuangan" 
                                  name="reason" 
                                  rows="4" 
                                  required 
                                  placeholder="Jelaskan alasan mengapa asset ini perlu di-disposal (contoh: tidak dapat diperbaiki, nilai ekonomis habis, dll.)"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="metode_pembuangan" class="form-label">
                            Metode Disposal <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="metode_pembuangan" name="method" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="dijual">Dijual</option>
                            <option value="dihibahkan">Dihibahkan</option>
                            <option value="dimusnahkan">Dimusnahkan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-dark">
                        <i class="ri-send-plane-line me-1"></i>Ajukan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
