@extends('partials.layouts.master')

@section('title', 'Detail FAQ Bantuan | Arise Digital App')
@section('title-sub', 'Detail FAQ Bantuan')
@section('pagetitle', 'FAQ Bantuan')

@section('css')
    <!-- Custom CSS for FAQ Display -->
    <style>
        .faq-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            border-left: 4px solid #0d6efd;
        }
        .faq-content h1, .faq-content h2, .faq-content h3, 
        .faq-content h4, .faq-content h5, .faq-content h6 {
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }
        .faq-content p {
            margin-bottom: 1rem;
        }
        .faq-content ul, .faq-content ol {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }
        .faq-content blockquote {
            margin: 1rem 0;
            padding: 0.5rem 1rem;
            border-left: 4px solid #dee2e6;
            background: #ffffff;
        }
        .faq-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
        }
        .faq-content table th,
        .faq-content table td {
            border: 1px solid #dee2e6;
            padding: 0.5rem;
            text-align: left;
        }
        .faq-content table th {
            background-color: #e9ecef;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    <!-- begin::App -->
    <div id="layout-wrapper">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="card-title mb-0 font-semibold">Detail FAQ Bantuan</p>
                            <div class="text-end">
                                <a href="{{ route('admin.faq-bantuan.index') }}" class="btn btn-light-secondary me-2">
                                    <i class="ri-arrow-left-line"></i> Kembali
                                </a>
                                <a href="{{ route('admin.faq-bantuan.edit', $data->id) }}" class="btn btn-primary">
                                    <i class="ri-edit-line"></i> Edit FAQ
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            
                            <!-- FAQ Information -->
                            <div class="col-12">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">ID FAQ:</label>
                                        <p class="text-muted">#{{ $data->id }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Role Target:</label>
                                        <p class="text-muted">
                                            <span class="badge bg-primary-subtle text-primary px-2 py-1">
                                                {{ $data->role->nama }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Dibuat:</label>
                                        <p class="text-muted">{{ $data->created_at->format('d F Y, H:i') }} WIB</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Terakhir Diperbarui:</label>
                                        <p class="text-muted">{{ $data->updated_at->format('d F Y, H:i') }} WIB</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Question -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Pertanyaan:</label>
                                <div class="bg-light p-3 rounded">
                                    <h5 class="mb-0 font-bold">{{ $data->judul }}</h5>
                                </div>
                            </div>

                            <!-- Answer -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Jawaban:</label>
                                <div class="faq-content">
                                    {!! $data->jawaban !!}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div><!--End col-->
        </div><!--End row-->
    </div><!--End container-fluid-->
    </main>
@endsection

@section('js')
    <!-- App js -->
    <script type="module" src="{{  asset('assets/js/app.js')  }}"></script>
@endsection