/**
 * Global Search Functionality
 * Handles search across multiple modules with tabbed interface
 * 
 * Scope Options:
 * 1. 'all' - Search across all modules (global search)
 * 2. 'users' - Search only in Account Management
 * 3. 'faq' - Search only in FAQ Bantuan
 * 4. 'vendor' - Search only in Vendor
 * 5. 'lokasi' - Search only in Lokasi
 * 6. 'asset' - Search only in Asset (if implemented)
 */

class GlobalSearch {
    constructor() {
        this.searchInput = document.getElementById('globalSearchInput');
        this.modal = document.getElementById('globalSearchModal');
        this.activeScope = 'all';
        this.debounceTimer = null;
        this.debounceDelay = 500; // milliseconds
        
        this.init();
    }

    init() {
        if (!this.searchInput || !this.modal) return;

        // Event: Input search dengan debounce
        this.searchInput.addEventListener('input', (e) => {
            clearTimeout(this.debounceTimer);
            const query = e.target.value.trim();
            
            if (query.length >= 2) {
                this.debounceTimer = setTimeout(() => {
                    this.performSearch(query);
                }, this.debounceDelay);
            } else {
                this.clearResults();
            }
        });

        // Event: Tab switching
        document.querySelectorAll('#searchScopeTabs button[data-scope]').forEach(tab => {
            tab.addEventListener('click', (e) => {
                this.activeScope = e.target.dataset.scope;
                const query = this.searchInput.value.trim();
                
                if (query.length >= 2) {
                    this.performSearch(query);
                }
            });
        });

        // Event: Keyboard shortcut (Ctrl+K)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const modalInstance = new bootstrap.Modal(this.modal);
                modalInstance.show();
                setTimeout(() => this.searchInput.focus(), 300);
            }

            // ESC to close
            if (e.key === 'Escape' && this.modal.classList.contains('show')) {
                const modalInstance = bootstrap.Modal.getInstance(this.modal);
                if (modalInstance) modalInstance.hide();
            }
        });

        // Event: Clear input when modal is closed
        this.modal.addEventListener('hidden.bs.modal', () => {
            this.searchInput.value = '';
            this.clearResults();
        });

        // Event: Auto-focus input when modal opens
        this.modal.addEventListener('shown.bs.modal', () => {
            this.searchInput.focus();
        });
    }

    async performSearch(query) {
        this.showLoading(true);

        try {
            if (this.activeScope === 'all') {
                await this.searchAllModules(query);
            } else {
                await this.searchSingleModule(this.activeScope, query);
            }
        } catch (error) {
            console.error('Search error:', error);
            this.showError('Terjadi kesalahan saat mencari data.');
        } finally {
            this.showLoading(false);
        }
    }

    async searchAllModules(query) {
        // Untuk scope 'all', cukup panggil sekali dengan scope=all
        try {
            const response = await fetch(`/search?query=${encodeURIComponent(query)}&scope=all`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            this.renderAllResults(result.data, query);
        } catch (error) {
            console.error('Error searching all modules:', error);
            this.showError('Terjadi kesalahan saat mencari data.');
        }
    }

    async searchSingleModule(module, query) {
        try {
            const data = await this.fetchModuleData(module, query);
            this.renderModuleResults(module, data, query);
        } catch (error) {
            console.error(`Error searching ${module}:`, error);
            this.showError(`Gagal mencari data ${module}.`);
        }
    }

    async fetchModuleData(module, query) {
        // Gunakan endpoint /search dengan scope parameter
        const response = await fetch(`/search?query=${encodeURIComponent(query)}&scope=${module}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin' // Penting untuk session Laravel
        });

        if (!response.ok) {
            if (response.status === 401) {
                throw new Error('Session expired. Please login again.');
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        return await response.json();
    }

    combineResults(results, modules) {
        const combined = {};
        
        results.forEach((result, index) => {
            const moduleName = modules[index];
            if (result.status === 'fulfilled' && result.value?.data) {
                combined[moduleName] = result.value.data;
            } else {
                combined[moduleName] = { data: [], total: 0 };
            }
        });

        return combined;
    }

    renderAllResults(results, query) {
        const container = document.getElementById('allResultsContainer');
        
        // Calculate total - results is already { users: [...], faq: [...], etc }
        const totalResults = Object.values(results).reduce((sum, moduleData) => {
            const items = Array.isArray(moduleData) ? moduleData : [];
            return sum + items.length;
        }, 0);

        if (totalResults === 0) {
            container.innerHTML = this.getNoResultsHTML(query);
            return;
        }

        let html = `<div class="mb-3 px-3 pt-3"><h6 class="text-muted">Ditemukan ${totalResults} hasil untuk "${query}"</h6></div>`;

        // Render Users
        if (results.users?.length > 0) {
            html += this.renderUsersSection(results.users);
        }

        // Render FAQ
        if (results.faq?.length > 0) {
            html += this.renderFaqSection(results.faq);
        }

        // Render Vendor
        if (results.vendor?.length > 0) {
            html += this.renderVendorSection(results.vendor);
        }

        // Render Lokasi
        if (results.lokasi?.length > 0) {
            html += this.renderLokasiSection(results.lokasi);
        }

        container.innerHTML = html;
    }

    renderModuleResults(module, data, query) {
        const containerMap = {
            users: 'usersResultsContainer',
            faq: 'faqResultsContainer',
            vendor: 'vendorResultsContainer',
            lokasi: 'lokasiResultsContainer',
            asset: 'assetResultsContainer'
        };

        const container = document.getElementById(containerMap[module]);
        if (!container) return;

        // Extract data from response format: { status, data: { module: [...] }, query, scope }
        // Controller returns: { status: 'success', data: { users: [...] }, query, scope }
        const moduleData = data.data?.[module] || [];
        const items = Array.isArray(moduleData) ? moduleData : [];

        if (items.length === 0) {
            container.innerHTML = this.getNoResultsHTML(query);
            return;
        }

        const renderFunctions = {
            users: this.renderUsersSection,
            faq: this.renderFaqSection,
            vendor: this.renderVendorSection,
            lokasi: this.renderLokasiSection,
            asset: this.renderAssetSection
        };

        container.innerHTML = renderFunctions[module].call(this, items);
    }

    renderUsersSection(users) {
        return `
            <div class="mb-4 px-3">
                <h6 class="text-muted mb-3"><i class="bi bi-people me-2"></i>Users</h6>
                <div class="list-group list-group-flush">
                    ${users.map(user => `
                        <a href="/account-management" class="list-group-item list-group-item-action border rounded mb-2">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-semibold">${this.escapeHtml(user.name)}</h6>
                                    <p class="mb-0 text-muted small">${this.escapeHtml(user.email)}</p>
                                </div>
                                <span class="badge bg-primary rounded-pill">${this.escapeHtml(user.role?.name || 'N/A')}</span>
                            </div>
                        </a>
                    `).join('')}
                </div>
            </div>
        `;
    }

    renderFaqSection(faqs) {
        return `
            <div class="mb-4 px-3">
                <h6 class="text-muted mb-3"><i class="bi bi-question-circle me-2"></i>FAQ</h6>
                <div class="list-group list-group-flush">
                    ${faqs.map(faq => `
                        <a href="/faq-bantuan" class="list-group-item list-group-item-action border rounded mb-2">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1 me-3">
                                    <h6 class="mb-1 fw-semibold">${this.escapeHtml(faq.judul)}</h6>
                                    <p class="mb-0 text-muted small">${this.truncate(this.escapeHtml(faq.jawaban), 100)}</p>
                                </div>
                                <span class="badge bg-info rounded-pill">${this.escapeHtml(faq.role?.name || 'N/A')}</span>
                            </div>
                        </a>
                    `).join('')}
                </div>
            </div>
        `;
    }

    renderVendorSection(vendors) {
        return `
            <div class="mb-4 px-3">
                <h6 class="text-muted mb-3"><i class="bi bi-building me-2"></i>Vendor</h6>
                <div class="list-group list-group-flush">
                    ${vendors.map(vendor => `
                        <a href="/vendor" class="list-group-item list-group-item-action border rounded mb-2">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <h6 class="mb-0 fw-semibold">${this.escapeHtml(vendor.nama)}</h6>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                        </a>
                    `).join('')}
                </div>
            </div>
        `;
    }

    renderLokasiSection(lokasi) {
        return `
            <div class="mb-4 px-3">
                <h6 class="text-muted mb-3"><i class="bi bi-geo-alt me-2"></i>Lokasi</h6>
                <div class="list-group list-group-flush">
                    ${lokasi.map(loc => `
                        <a href="/lokasi" class="list-group-item list-group-item-action border rounded mb-2">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold">${this.escapeHtml(loc.nama)}</h6>
                                    <p class="mb-0 text-muted small">${this.escapeHtml(loc.alamat || 'Tidak ada alamat')}</p>
                                </div>
                                <i class="bi bi-chevron-right text-muted ms-2"></i>
                            </div>
                        </a>
                    `).join('')}
                </div>
            </div>
        `;
    }

    renderAssetSection(assets) {
        return `
            <div class="mb-4 px-3">
                <h6 class="text-muted mb-3"><i class="bi bi-box-seam me-2"></i>Aset</h6>
                <div class="list-group list-group-flush">
                    ${assets.map(asset => `
                        <a href="/asset" class="list-group-item list-group-item-action border rounded mb-2">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold">${this.escapeHtml(asset.nama || asset.name)}</h6>
                                    <p class="mb-0 text-muted small">${this.escapeHtml(asset.kode || 'N/A')}</p>
                                </div>
                                <i class="bi bi-chevron-right text-muted ms-2"></i>
                            </div>
                        </a>
                    `).join('')}
                </div>
            </div>
        `;
    }

    getNoResultsHTML(query) {
        return `
            <div class="search-empty-state">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <h6 class="fw-semibold">Tidak ada hasil ditemukan</h6>
                <p class="mb-0 small">Coba gunakan kata kunci yang berbeda atau lebih spesifik</p>
                ${query ? `<p class="small text-muted mt-2">Pencarian: <strong>"${this.escapeHtml(query)}"</strong></p>` : ''}
            </div>
        `;
    }

    showLoading(show) {
        const loader = document.getElementById('searchLoadingState');
        const content = document.getElementById('searchResultsContent');
        
        if (show) {
            content.classList.add('d-none');
            loader.classList.remove('d-none');
        } else {
            content.classList.remove('d-none');
            loader.classList.add('d-none');
        }
    }

    showError(message) {
        const container = document.getElementById(`${this.activeScope}ResultsContainer`) || 
                         document.getElementById('allResultsContainer');
        
        if (container) {
            container.innerHTML = `
                <div class="px-3 py-4">
                    <div class="alert alert-danger d-flex align-items-center mb-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>${this.escapeHtml(message)}</div>
                    </div>
                </div>
            `;
        }
    }

    clearResults() {
        const containers = [
            'allResultsContainer',
            'usersResultsContainer',
            'faqResultsContainer',
            'vendorResultsContainer',
            'lokasiResultsContainer',
            'assetResultsContainer'
        ];

        containers.forEach(containerId => {
            const container = document.getElementById(containerId);
            if (container) {
                container.innerHTML = `
                    <div class="search-empty-state">
                        <i class="bi bi-search fs-1 d-block mb-3"></i>
                        <p class="mb-1">Mulai mengetik untuk mencari...</p>
                        <p class="small text-muted mb-0">Minimal 2 karakter • Tekan <kbd class="keyboard-shortcut">Ctrl+K</kbd> untuk membuka</p>
                    </div>
                `;
            }
        });
    }

    // Utility functions
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text ? String(text).replace(/[&<>"']/g, m => map[m]) : '';
    }

    truncate(text, length) {
        if (!text) return '';
        return text.length > length ? text.substring(0, length) + '...' : text;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new GlobalSearch();
});

// Export for module usage (optional)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = GlobalSearch;
}
