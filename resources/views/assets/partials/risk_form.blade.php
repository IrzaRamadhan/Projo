{{-- Risk Assessment Form Partial --}}
<div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-lg shadow-md p-6 mb-6" x-data="riskAssessmentForm()">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-gray-800 flex items-center">
            <svg class="w-6 h-6 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            Identifikasi Risiko
        </h3>
        <button type="button" @click="addRisk" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition">
            + Tambah Risiko
        </button>
    </div>

    <p class="text-sm text-gray-600 mb-4">
        Identifikasi risiko yang mungkin terjadi pada asset ini, baik risiko positif (peluang) maupun risiko negatif (ancaman).
    </p>

    <div id="risks-container" class="space-y-6">
        <template x-for="(risk, index) in risks" :key="index">
            <div class="bg-white rounded-lg border-2 border-gray-200 p-5 relative">
                <!-- Remove Button -->
                <button type="button" @click="removeRisk(index)" 
                        class="absolute top-3 right-3 text-red-600 hover:text-red-800 font-bold text-xl"
                        :class="{ 'hidden': risks.length === 1 }">
                    ×
                </button>

                <div class="mb-3 pb-3 border-b border-gray-200">
                    <h4 class="font-bold text-gray-700" x-text="'Risiko #' + (index + 1)"></h4>
                </div>

                <!-- Hidden ID for existing risks -->
                <input type="hidden" :name="'risk_assessments[' + index + '][id]'" x-model="risk.id">

                <!-- Jenis -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis <span class="text-red-600">*</span>
                        </label>
                        <select :name="'risk_assessments[' + index + '][jenis]'" 
                                x-model="risk.jenis"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="negatif">Negatif (Ancaman)</option>
                            <option value="positif">Positif (Peluang)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Risiko <span class="text-red-600">*</span>
                        </label>
                        <select :name="'risk_assessments[' + index + '][kategori_risiko_id]'" 
                                x-model="risk.kategori_risiko_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoriRisiko as $kategori)
                                <option value="{{ $kategori->id }}">
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Kejadian -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kejadian <span class="text-red-600">*</span>
                    </label>
                    <textarea :name="'risk_assessments[' + index + '][kejadian]'" 
                              x-model="risk.kejadian"
                              rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                              placeholder="Jelaskan potensi risiko yang mungkin terjadi..."
                              required></textarea>
                </div>

                <!-- Penyebab -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Penyebab <span class="text-red-600">*</span>
                    </label>
                    <textarea :name="'risk_assessments[' + index + '][penyebab]'" 
                              x-model="risk.penyebab"
                              rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                              placeholder="Jelaskan penyebab atau faktor pemicu risiko..."
                              required></textarea>
                </div>

                <!-- Area Dampak -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Area Dampak <span class="text-red-600">*</span>
                    </label>
                    <select :name="'risk_assessments[' + index + '][area_dampak_id]'" 
                            x-model="risk.area_dampak_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                            required>
                        <option value="">-- Pilih Area Dampak --</option>
                        @foreach($areaDampak as $area)
                            <option value="{{ $area->id }}">{{ $area->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </template>
    </div>
</div>

@push('scripts')
<script>
function riskAssessmentForm() {
    return {
        risks: @json($existingRisks ?? [[]]),
        
        init() {
            // Initialize with empty risk if no existing risks
            if (this.risks.length === 0) {
                this.addRisk();
            } else {
                // Transform existing risks for Alpine
                this.risks = this.risks.map(risk => ({
                    id: risk.id || '',
                    jenis: risk.jenis || '',
                    kategori_risiko_id: risk.kategori_risiko_id || '',
                    kejadian: risk.kejadian || '',
                    penyebab: risk.penyebab || '',
                    area_dampak_id: risk.area_dampak_id || ''
                }));
            }
        },
        
        addRisk() {
            this.risks.push({
                id: '',
                jenis: '',
                kategori_risiko_id: '',
                kejadian: '',
                penyebab: '',
                area_dampak_id: ''
            });
        },
        
        removeRisk(index) {
            if (this.risks.length > 1) {
                this.risks.splice(index, 1);
            }
        }
    }
}
</script>
@endpush
