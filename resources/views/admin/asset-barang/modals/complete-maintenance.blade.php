{{-- Modal: Complete Maintenance --}}
<div class="modal fade" id="modalCompleteMaintenance" tabindex="-1" aria-labelledby="modalCompleteMaintenanceLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('asset-barang.maintenance.complete', $asset->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalCompleteMaintenanceLabel">
                        <i class="ri-check-line me-2"></i>Selesaikan Pemeliharaan
                    </h5>
                    <button type="button" class="btn-close icon-btn-sm" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ri-close-large-line fw-semibold"></i>
                    </button>
                </div>
                
                <div class="modal-body">
                    <div class="alert alert-info border-0 mb-4">
                        <div class="d-flex align-items-start">
                            <i class="ri-information-line fs-4 me-2"></i>
                            <div>
                                <strong>Informasi:</strong><br>
                                Lengkapi form pemeliharaan untuk menyelesaikan status pemeliharaan asset. Anda juga dapat mengupdate data asset sekaligus.
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 1: Data Asset (Bisa Diupdate) --}}
                    <div class="card border mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 text-primary"><i class="ri-database-2-line me-2"></i>Data Asset</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama_asset" class="form-label">Nama Asset <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('nama_asset') is-invalid @enderror" 
                                               id="nama_asset" 
                                               name="nama_asset" 
                                               value="{{ old('nama_asset', $asset->nama_asset) }}"
                                               required
                                               placeholder="Nama asset">
                                        @error('nama_asset')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode_bmd" class="form-label">Kode BMD</label>
                                        <input type="text" 
                                               class="form-control @error('kode_bmd') is-invalid @enderror" 
                                               id="kode_bmd" 
                                               name="kode_bmd" 
                                               value="{{ old('kode_bmd', $asset->kode_bmd) }}"
                                               placeholder="Kode BMD">
                                        @error('kode_bmd')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nomor_seri" class="form-label">Nomor Seri</label>
                                        <input type="text" 
                                               class="form-control @error('nomor_seri') is-invalid @enderror" 
                                               id="nomor_seri" 
                                               name="nomor_seri" 
                                               value="{{ old('nomor_seri', $asset->nomor_seri) }}"
                                               placeholder="Nomor seri">
                                        @error('nomor_seri')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-select @error('kategori') is-invalid @enderror" 
                                                id="kategori" 
                                                name="kategori" 
                                                required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <option value="ti" {{ old('kategori', $asset->kategori) == 'ti' ? 'selected' : '' }}>TI</option>
                                            <option value="non-ti" {{ old('kategori', $asset->kategori) == 'non-ti' ? 'selected' : '' }}>Non-TI</option>
                                        </select>
                                        @error('kategori')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lokasi_id" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                        <select class="form-select @error('lokasi_id') is-invalid @enderror" 
                                                id="lokasi_id" 
                                                name="lokasi_id" 
                                                required>
                                            <option value="">-- Pilih Lokasi --</option>
                                            @foreach(\App\Models\Lokasi::all() as $lokasi)
                                                <option value="{{ $lokasi->id }}" {{ old('lokasi_id', $asset->lokasi_id) == $lokasi->id ? 'selected' : '' }}>
                                                    {{ $lokasi->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('lokasi_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="periode_pemeliharaan" class="form-label">Periode Pemeliharaan (Bulan)</label>
                                        <input type="number" 
                                               class="form-control @error('periode_pemeliharaan') is-invalid @enderror" 
                                               id="periode_pemeliharaan" 
                                               name="periode_pemeliharaan" 
                                               value="{{ old('periode_pemeliharaan', $asset->periode_pemeliharaan) }}"
                                               min="1"
                                               max="120"
                                               placeholder="Contoh: 6">
                                        @error('periode_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Kosongkan jika tidak ada jadwal pemeliharaan rutin</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 2: Riwayat Pemeliharaan (F2.2) --}}
                    <div class="card border mb-3">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 text-primary"><i class="ri-tools-line me-2"></i>Riwayat Pemeliharaan</h6>
                        </div>
                        <div class="card-body">
                            {{-- Jadwal Pemeliharaan --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_jadwal_pemeliharaan" class="form-label">
                                            Tanggal Jadwal <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" 
                                               class="form-control @error('tanggal_jadwal_pemeliharaan') is-invalid @enderror" 
                                               id="tanggal_jadwal_pemeliharaan" 
                                               name="tanggal_jadwal_pemeliharaan" 
                                               value="{{ old('tanggal_jadwal_pemeliharaan') }}"
                                               required>
                                        @error('tanggal_jadwal_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Tanggal kapan pemeliharaan ini dijadwalkan</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_realisasi_pemeliharaan" class="form-label">
                                            Tanggal Realisasi <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" 
                                               class="form-control @error('tanggal_realisasi_pemeliharaan') is-invalid @enderror" 
                                               id="tanggal_realisasi_pemeliharaan" 
                                               name="tanggal_realisasi_pemeliharaan" 
                                               value="{{ old('tanggal_realisasi_pemeliharaan', date('Y-m-d')) }}"
                                               required>
                                        @error('tanggal_realisasi_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Tanggal kapan pemeliharaan ini selesai dilakukan</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Jenis Pemeliharaan & Vendor --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jenis_pemeliharaan" class="form-label">
                                            Jenis Pemeliharaan <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('jenis_pemeliharaan') is-invalid @enderror" 
                                                id="jenis_pemeliharaan" 
                                                name="jenis_pemeliharaan" 
                                                required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="terjadwal" {{ old('jenis_pemeliharaan') == 'terjadwal' ? 'selected' : '' }}>Terjadwal (Rutin/Preventif)</option>
                                            <option value="insidental" {{ old('jenis_pemeliharaan') == 'insidental' ? 'selected' : '' }}>Insidental (Mendadak/Darurat)</option>
                                        </select>
                                        @error('jenis_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="vendor_id" class="form-label">Vendor Pemeliharaan</label>
                                        <select class="form-select @error('vendor_id') is-invalid @enderror" 
                                                id="vendor_id" 
                                                name="vendor_id">
                                            <option value="">-- Pilih Vendor (Opsional) --</option>
                                            @foreach(\App\Models\Vendor::all() as $vendor)
                                                <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                                    {{ $vendor->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('vendor_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Kosongkan jika dikerjakan internal</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Biaya --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="biaya_pemeliharaan" class="form-label">Biaya Pemeliharaan (Rp)</label>
                                        <input type="number" 
                                               class="form-control @error('biaya_pemeliharaan') is-invalid @enderror" 
                                               id="biaya_pemeliharaan" 
                                               name="biaya_pemeliharaan" 
                                               value="{{ old('biaya_pemeliharaan', 0) }}"
                                               min="0" 
                                               step="1000"
                                               placeholder="0">
                                        @error('biaya_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Kosongkan jika tidak ada biaya</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="bukti_pemeliharaan" class="form-label">Bukti Pemeliharaan (File)</label>
                                        <input type="file" 
                                               class="form-control @error('bukti_pemeliharaan') is-invalid @enderror" 
                                               id="bukti_pemeliharaan" 
                                               name="bukti_pemeliharaan" 
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        @error('bukti_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Format: PDF, JPG, PNG. Max: 5MB</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Catatan Teknis --}}
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="catatan_teknis_pemeliharaan" class="form-label">
                                            Catatan Teknis Pemeliharaan <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control @error('catatan_teknis_pemeliharaan') is-invalid @enderror" 
                                                  id="catatan_teknis_pemeliharaan" 
                                                  name="catatan_teknis_pemeliharaan" 
                                                  rows="5" 
                                                  required 
                                                  placeholder="Jelaskan detail pemeliharaan yang dilakukan:&#10;- Komponen yang diperiksa/diganti&#10;- Kondisi asset sebelum dan sesudah pemeliharaan&#10;- Temuan masalah (jika ada)&#10;- Rekomendasi tindak lanjut&#10;- Teknisi yang mengerjakan">{{ old('catatan_teknis_pemeliharaan') }}</textarea>
                                        @error('catatan_teknis_pemeliharaan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            @if($asset->bukti_pemeliharaan)
                                <div class="alert alert-info border-0">
                                    <i class="ri-file-line me-2"></i>
                                    Bukti sebelumnya: 
                                    <a href="{{ Storage::url($asset->bukti_pemeliharaan) }}" target="_blank" class="alert-link">
                                        Lihat File
                                    </a>
                                    <br><small>Upload file baru akan mengganti file sebelumnya.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="ri-check-line me-1"></i>Selesaikan Pemeliharaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
