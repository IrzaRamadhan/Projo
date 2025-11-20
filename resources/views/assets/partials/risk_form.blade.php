{{-- Risk Assessment Form Partial --}}
<div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-lg shadow-md p-6 mb-6" x-data="riskAssessmentForm()">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-gray-800 flex items-center">
            <svg class="w-6 h-6 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            Penilaian Risiko SPBE
        </h3>
        <button type="button" @click="addRisk" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition">
            + Tambah Risiko
        </button>
    </div>

    <p class="text-sm text-gray-600 mb-4">
        Lakukan penilaian risiko sesuai PermenPANRB No. 5/2020. Sistem akan otomatis menghitung besaran risiko dan keputusan penanganan.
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

                <!-- Jenis Risiko -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Risiko <span class="text-red-600">*</span>
                        </label>
                        <select :name="'risk_assessments[' + index + '][jenis_risiko]'" 
                                x-model="risk.jenis_risiko"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="negatif">Risiko Negatif (Ancaman)</option>
                            <option value="positif">Risiko Positif (Peluang)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Risiko <span class="text-red-600">*</span>
                        </label>
                        <select :name="'risk_assessments[' + index + '][risk_setting_kategori_id]'" 
                                x-model="risk.risk_setting_kategori_id"
                                @change="calculateRiskValue(index)"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoriRisiko as $kategori)
                                <option value="{{ $kategori->id }}" data-selera="{{ $kategori->selera_risiko_min }}">
                                    {{ $kategori->name }} (Min: {{ $kategori->selera_risiko_min ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Kejadian Risiko -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kejadian Risiko <span class="text-red-600">*</span>
                    </label>
                    <textarea :name="'risk_assessments[' + index + '][kejadian]'" 
                              x-model="risk.kejadian"
                              rows="2" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                              placeholder="Deskripsi kejadian risiko yang mungkin terjadi..."
                              required></textarea>
                </div>

                <!-- Penyebab & Dampak -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Penyebab</label>
                        <textarea :name="'risk_assessments[' + index + '][penyebab]'" 
                                  x-model="risk.penyebab"
                                  rows="2" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                  placeholder="Penyebab risiko..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dampak</label>
                        <textarea :name="'risk_assessments[' + index + '][dampak]'" 
                                  x-model="risk.dampak"
                                  rows="2" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                  placeholder="Dampak jika risiko terjadi..."></textarea>
                    </div>
                </div>

                <!-- Area Dampak -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Area Dampak</label>
                    <select :name="'risk_assessments[' + index + '][risk_setting_area_dampak_id]'" 
                            x-model="risk.risk_setting_area_dampak_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        <option value="">-- Pilih Area Dampak --</option>
                        @foreach($areaDampak as $area)
                            <option value="{{ $area->id }}">{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Level Assessment -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Level Kemungkinan <span class="text-red-600">*</span>
                        </label>
                        <select :name="'risk_assessments[' + index + '][level_kemungkinan]'" 
                                x-model="risk.level_kemungkinan"
                                @change="calculateRiskValue(index)"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                required>
                            <option value="">-- Pilih Level --</option>
                            @foreach($levelPossibility as $level)
                                <option value="{{ $level->value }}">{{ $level->value }} - {{ $level->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Level Dampak <span class="text-red-600">*</span>
                        </label>
                        <select :name="'risk_assessments[' + index + '][level_dampak]'" 
                                x-model="risk.level_dampak"
                                @change="calculateRiskValue(index)"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                required>
                            <option value="">-- Pilih Level --</option>
                            @foreach($levelImpact as $level)
                                <option value="{{ $level->value }}">{{ $level->value }} - {{ $level->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Risk Calculation Result -->
                <div x-show="risk.besaran_risiko > 0" class="mb-4 p-4 rounded-lg border-2" :class="getRiskColorClass(risk.besaran_risiko)">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Besaran Risiko</p>
                            <p class="text-3xl font-bold" x-text="risk.besaran_risiko"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Kategori</p>
                            <p class="text-lg font-bold" x-text="getRiskCategory(risk.besaran_risiko)"></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Keputusan Penanganan</p>
                            <p class="text-lg font-bold" x-text="risk.keputusan_penanganan === 'ya' ? '✓ Perlu Ditangani' : '✗ Tidak Perlu'"></p>
                        </div>
                    </div>
                </div>

                <!-- Rencana Penanganan -->
                <div x-show="risk.keputusan_penanganan === 'ya'" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rencana Penanganan</label>
                        <textarea :name="'risk_assessments[' + index + '][rencana_penanganan]'" 
                                  x-model="risk.rencana_penanganan"
                                  rows="2" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                                  placeholder="Rencana mitigasi risiko..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Target Penanganan</label>
                        <input type="date" 
                               :name="'risk_assessments[' + index + '][target_penanganan]'" 
                               x-model="risk.target_penanganan"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>

                <!-- Status Penanganan (only in edit mode) -->
                <div x-show="risk.id" class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Penanganan</label>
                    <select :name="'risk_assessments[' + index + '][status_penanganan]'" 
                            x-model="risk.status_penanganan"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        <option value="belum_ditangani">Belum Ditangani</option>
                        <option value="dalam_proses">Dalam Proses</option>
                        <option value="selesai">Selesai</option>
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
                    jenis_risiko: risk.jenis_risiko || '',
                    risk_setting_kategori_id: risk.risk_setting_kategori_id || '',
                    kejadian: risk.kejadian || '',
                    penyebab: risk.penyebab || '',
                    dampak: risk.dampak || '',
                    risk_setting_area_dampak_id: risk.risk_setting_area_dampak_id || '',
                    level_kemungkinan: risk.level_kemungkinan || '',
                    level_dampak: risk.level_dampak || '',
                    besaran_risiko: risk.besaran_risiko || 0,
                    keputusan_penanganan: risk.keputusan_penanganan || '',
                    rencana_penanganan: risk.rencana_penanganan || '',
                    target_penanganan: risk.target_penanganan || '',
                    status_penanganan: risk.status_penanganan || 'belum_ditangani'
                }));
            }
        },
        
        addRisk() {
            this.risks.push({
                id: '',
                jenis_risiko: '',
                risk_setting_kategori_id: '',
                kejadian: '',
                penyebab: '',
                dampak: '',
                risk_setting_area_dampak_id: '',
                level_kemungkinan: '',
                level_dampak: '',
                besaran_risiko: 0,
                keputusan_penanganan: '',
                rencana_penanganan: '',
                target_penanganan: '',
                status_penanganan: 'belum_ditangani'
            });
        },
        
        removeRisk(index) {
            if (this.risks.length > 1) {
                this.risks.splice(index, 1);
            }
        },
        
        async calculateRiskValue(index) {
            const risk = this.risks[index];
            
            if (risk.level_kemungkinan && risk.level_dampak && risk.risk_setting_kategori_id) {
                const possibility = parseInt(risk.level_kemungkinan);
                const impact = parseInt(risk.level_dampak);
                
                // Get besaran risiko from matrix config via API
                try {
                    const response = await fetch(`/api/risk-matrix/${possibility}/${impact}`);
                    const data = await response.json();
                    const besaran = data.besaran_risiko;
                    
                    // Get selera risiko from selected kategori
                    const kategoriSelect = document.querySelector(`select[name="risk_assessments[${index}][risk_setting_kategori_id]"]`);
                    const selectedOption = kategoriSelect.options[kategoriSelect.selectedIndex];
                    const seleraRisiko = parseInt(selectedOption.getAttribute('data-selera')) || 0;
                    
                    risk.besaran_risiko = besaran;
                    risk.keputusan_penanganan = besaran >= seleraRisiko ? 'ya' : 'tidak';
                } catch (error) {
                    console.error('Error fetching risk matrix:', error);
                    // Fallback to multiplication if API fails
                    risk.besaran_risiko = possibility * impact;
                }
            }
        },
        
        getRiskCategory(besaran) {
            if (besaran >= 1 && besaran <= 5) return 'Sangat Rendah';
            if (besaran >= 6 && besaran <= 10) return 'Rendah';
            if (besaran >= 11 && besaran <= 15) return 'Sedang';
            if (besaran >= 16 && besaran <= 20) return 'Tinggi';
            if (besaran >= 21 && besaran <= 25) return 'Sangat Tinggi';
            return 'N/A';
        },
        
        getRiskColorClass(besaran) {
            if (besaran >= 1 && besaran <= 5) return 'bg-blue-100 border-blue-400 text-blue-900';
            if (besaran >= 6 && besaran <= 10) return 'bg-green-100 border-green-400 text-green-900';
            if (besaran >= 11 && besaran <= 15) return 'bg-yellow-100 border-yellow-400 text-yellow-900';
            if (besaran >= 16 && besaran <= 20) return 'bg-orange-100 border-orange-400 text-orange-900';
            if (besaran >= 21 && besaran <= 25) return 'bg-red-100 border-red-400 text-red-900';
            return 'bg-gray-100 border-gray-400 text-gray-900';
        }
    }
}
</script>
@endpush
