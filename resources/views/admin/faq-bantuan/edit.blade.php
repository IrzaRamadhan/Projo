@extends('partials.layouts.master')

@section('title', 'Edit FAQ Bantuan | Arise Digital App')
@section('title-sub', 'Edit FAQ Bantuan')
@section('pagetitle', 'FAQ Bantuan')
@section('css')
    <!-- CKEditor CSS -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    
    <!-- Select css -->
    <link rel="stylesheet" href="{{  asset('assets/libs/choices.js/public/assets/styles/choices.min.css')  }}">
    
    <!-- Custom CKEditor CSS -->
    <link rel="stylesheet" href="{{  asset('assets/css/custom-ckeditor.css')  }}">
    
@endsection

@section('content')
    <!-- begin::App -->
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="card-title mb-0 font-semibold">Edit FAQ Bantuan</p>
                            <div class="text-end">
                                <a href="{{ route('admin.faq-bantuan.index') }}" class="btn btn-light-secondary me-2">
                                    <i class="ri-arrow-left-line"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Alert Messages -->
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Oops!</strong> Terjadi kesalahan:
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.faq-bantuan.update', $data->id) }}" method="POST" id="faqEditForm">
                            @csrf
                            @method('PUT')
                            <div class="row g-4">
                                
                                <!-- Pertanyaan -->
                                <div class="col-12">
                                    <label for="pertanyaan" class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('pertanyaan') is-invalid @enderror" 
                                           id="pertanyaan" 
                                           name="pertanyaan" 
                                           value="{{ old('pertanyaan', $data->pertanyaan) }}" 
                                           placeholder="Masukkan pertanyaan FAQ..."
                                           required>
                                    @error('pertanyaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Kategori -->
                                <div class="col-xl-6">
                                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kategori') is-invalid @enderror" 
                                            id="kategori" 
                                            name="kategori" 
                                            required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Umum" {{ old('kategori', $data->kategori) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                        <option value="Akun" {{ old('kategori', $data->kategori) == 'Akun' ? 'selected' : '' }}>Akun</option>
                                        <option value="Asset" {{ old('kategori', $data->kategori) == 'Asset' ? 'selected' : '' }}>Asset</option>
                                        <option value="SDM" {{ old('kategori', $data->kategori) == 'SDM' ? 'selected' : '' }}>SDM</option>
                                        <option value="Risiko" {{ old('kategori', $data->kategori) == 'Risiko' ? 'selected' : '' }}>Risiko</option>
                                        <option value="Teknis" {{ old('kategori', $data->kategori) == 'Teknis' ? 'selected' : '' }}>Teknis</option>
                                    </select>
                                    @error('kategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Urutan -->
                                <div class="col-xl-6">
                                    <label for="urutan" class="form-label">Urutan Tampil</label>
                                    <input type="number" 
                                           class="form-control @error('urutan') is-invalid @enderror" 
                                           id="urutan" 
                                           name="urutan" 
                                           value="{{ old('urutan', $data->urutan ?? 0) }}" 
                                           min="0"
                                           placeholder="0">
                                    @error('urutan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Jawaban dengan CKEditor -->
                                <div class="col-12">
                                    <label for="jawaban" class="form-label">Jawaban <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('jawaban') is-invalid @enderror" 
                                              id="jawaban" 
                                              name="jawaban" 
                                              rows="10"
                                              required>{{ old('jawaban', $data->jawaban) }}</textarea>
                                    @error('jawaban')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Buttons -->
                                <div class="col-12">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-save-line"></i> Update FAQ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div><!--End col-->
        </div><!--End row-->
    </div><!--End container-fluid-->
    </main>
@endsection

@section('js')
    <!-- Select js -->
    <script src="{{  asset('assets/libs/choices.js/public/assets/scripts/choices.min.js')  }}"></script>

    <!-- CKEditor Integration -->
    <script>
        // Initialize CKEditor
        ClassicEditor
            .create(document.querySelector('#jawaban'), {
                toolbar: {
                    items: [
                        'heading',
                        'bold',
                        'italic',
                        'underline',
                        'strikethrough',
                        'fontSize',
                        'fontColor',
                        'fontBackgroundColor',
                        'alignment',
                        'numberedList',
                        'bulletedList',
                        'outdent',
                        'indent',
                        'todoList',
                        'link',
                        'blockQuote',
                        'insertTable',
                        'undo',
                        'redo',
                        'sourceEditing'
                    ]
                },
                language: 'id',
                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells'
                    ]
                },
                licenseKey: '',
                height: 400
            })
            .then(editor => {
                // Store editor instance for later use
                window.faqEditEditor = editor;
                
                // Set minimum height
                editor.editing.view.change(writer => {
                    writer.setStyle('min-height', '300px', editor.editing.view.document.getRoot());
                });
                
                // Sync CKEditor content with textarea on every change
                editor.model.document.on('change:data', () => {
                    document.getElementById('jawaban').value = editor.getData();
                });
                
                // Ensure sync before form submit
                document.getElementById('faqEditForm').addEventListener('submit', function() {
                    document.getElementById('jawaban').value = editor.getData();
                });
            })
            .catch(error => {
                console.error('Error initializing CKEditor:', error);
            });

        // Initialize Choices.js for select elements
        document.addEventListener('DOMContentLoaded', function() {
            // Kategori select
            const kategoriSelect = document.getElementById('kategori');
            if (kategoriSelect) {
                new Choices(kategoriSelect, {
                    searchEnabled: true,
                    placeholder: true,
                    placeholderValue: 'Pilih Kategori...',
                    noResultsText: 'Tidak ada hasil ditemukan',
                    noChoicesText: 'Tidak ada pilihan tersedia',
                    itemSelectText: 'Tekan untuk memilih',
                });
            }
        });

        // Form validation
        document.getElementById('faqEditForm').addEventListener('submit', function(e) {
            const pertanyaan = document.getElementById('pertanyaan').value.trim();
            const kategori = document.getElementById('kategori').value;
            
            // Get CKEditor content and update the hidden textarea
            let jawaban = '';
            if (window.faqEditEditor) {
                jawaban = window.faqEditEditor.getData().trim();
                // Remove empty paragraph tags
                jawaban = jawaban.replace(/<p[^>]*>(&nbsp;|\s)*<\/p>/g, '').trim();
                
                // Update the textarea value before submit
                document.getElementById('jawaban').value = jawaban;
            }

            let hasError = false;
            
            // Clear previous errors
            clearAllErrors();

            // Validate pertanyaan
            if (!pertanyaan) {
                showFieldError('pertanyaan', 'Pertanyaan harus diisi');
                hasError = true;
            } else if (pertanyaan.length < 10) {
                showFieldError('pertanyaan', 'Pertanyaan minimal 10 karakter');
                hasError = true;
            }

            // Validate kategori
            if (!kategori) {
                showFieldError('kategori', 'Kategori harus dipilih');
                hasError = true;
            }

            // Validate jawaban
            if (!jawaban || jawaban === '' || jawaban.length < 20) {
                showFieldError('jawaban', 'Jawaban harus diisi minimal 20 karakter');
                hasError = true;
            }

            if (hasError) {
                e.preventDefault();
                
                // Show toast notification
                showToast('error', 'Mohon lengkapi semua field yang diperlukan');
                
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                
                return false;
            }

            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="ri-loader-2-line spin me-2"></i>Updating...';
                submitBtn.disabled = true;
            }
        });

        function clearAllErrors() {
            document.querySelectorAll('.is-invalid').forEach(field => {
                field.classList.remove('is-invalid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(error => {
                error.remove();
            });
        }

        function showFieldError(fieldId, message) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.classList.add('is-invalid');
                
                // Remove existing error message
                const existingError = field.parentNode.querySelector('.invalid-feedback');
                if (existingError) {
                    existingError.remove();
                }

                // Add new error message
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = message;
                field.parentNode.appendChild(errorDiv);
            }
        }

        // Clear error states on input
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('is-invalid')) {
                e.target.classList.remove('is-invalid');
                const errorMsg = e.target.parentNode.querySelector('.invalid-feedback');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        });

        // Toast notification function
        function showToast(type, message) {
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                <strong>${type === 'error' ? 'Error!' : 'Success!'}</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            document.body.appendChild(toast);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 5000);
        }

        // Add spinning animation CSS
        const style = document.createElement('style');
        style.textContent = `
            .spin { animation: spin 1s linear infinite; }
            @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        `;
        document.head.appendChild(style);
    </script>

    <!-- App js -->
    <script type="module" src="{{  asset('assets/js/app.js')  }}"></script>
@endsection