@extends('partials.layouts.master')

@section('title', 'FAQs | Arise Digital App')
@section('title-sub', 'Pages')
@section('pagetitle', 'FAQs')
@section('content')


    <!-- begin::App -->
    <div id="layout-wrapper">

        <div class="card">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-12 col-md-4 col-xl-3">
                        <div class="sticky-widgets">
                            <div class="form-icon">
                                <input type="email" class="form-control form-control-icon" id="inputExample26"
                                    placeholder="Search for ...">
                                <i class="bi bi-search"></i>
                            </div>
                            <ul class="mt-4 faqs-menu-list list-unstyled" id="faqsMenu">
                                @forelse($data as $index => $faq)
                                <li>
                                    <a href="#faqSection{{ $faq->id }}" class="{{ $index == 0 ? 'active' : '' }}">{{ Str::limit($faq->judul, 30) }}</a>
                                </li>
                                @empty
                                <li>
                                    <span class="text-muted">Tidak ada FAQ tersedia</span>
                                </li>
                                @endforelse
                            </ul>
                            <div class="card bg-primary-subtle border-0">
                                <div class="card-body p-3 p-xl-5">
                                    <div class="avatar-lg fs-18 avatar-item text-primary bg-primary border-0 bg-opacity-20">
                                        <i class="bi bi-headset"></i>
                                    </div>
                                    <h5 class="mt-3 mb-1">Still need a support?</h5>
                                    <p class="text-muted">Reach out to us anytime for assistance, we're here to help!</p>
                                    <div class="support-widgets-link">
                                        <a href="javascript:void(0)"><i class="bi bi-envelope me-1"></i>
                                            support@Arise.com</a>
                                        <a href="javascript:void(0)"><i class="bi bi-telephone me-1"></i> +(415) 9874
                                            5621</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!--End col-->
                    <div class="col-12 col-md-8 col-xl-9">
                        <div data-bs-spy="scroll" data-bs-target="#faqsMenu" data-bs-root-margin="0px 0px -10%"
                            data-bs-smooth-scroll="true">
                            @forelse($data as $index => $faq)
                                <div id="faqSection{{ $faq->id }}" class="mb-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="mb-0">{{ $faq->judul }}</h5>
                                        @if($faq->role)
                                            <span class="badge bg-primary">{{ $faq->role->nama }}</span>
                                        @endif
                                    </div>
                                    <div class="accordion accordion-primary accordion-border-box" id="accordion{{ $faq->id }}">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }}" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}"
                                                    aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="faq{{ $faq->id }}">
                                                    {{ $faq->judul }}
                                                </button>
                                            </h2>
                                            <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                                data-bs-parent="#accordion{{ $faq->id }}">
                                                <div class="accordion-body">
                                                    {!! $faq->jawaban !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div class="avatar-lg fs-18 avatar-item text-muted bg-light border-0 mx-auto mb-3">
                                        <i class="bi bi-question-circle"></i>
                                    </div>
                                    <h5>Tidak ada FAQ yang tersedia</h5>
                                    <p class="text-muted">Belum ada FAQ yang tersedia untuk role Anda saat ini.<br>Silakan hubungi administrator untuk informasi lebih lanjut.</p>
                                </div>
                            @endforelse

                            <!-- Pagination -->
                            @if($data->hasPages())
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $data->links() }}
                                </div>
                            @endif
                        </div>
                    </div><!--End col-->
                </div><!--End row-->
            </div>
        </div>

    </div><!--End container-fluid-->
    </main><!--End app-wrapper-->

@endsection

@section('js')
    <!-- App js -->
    <script type="module" src="assets/js/app.js"></script>
    
    <script>
        // Search functionality
        document.getElementById('inputExample26').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const faqSections = document.querySelectorAll('[id^="faqSection"]');
            const menuItems = document.querySelectorAll('#faqsMenu li a');
            
            faqSections.forEach((section, index) => {
                const title = section.querySelector('h5').textContent.toLowerCase();
                const content = section.querySelector('.accordion-body').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || content.includes(searchTerm)) {
                    section.style.display = 'block';
                    menuItems[index].parentElement.style.display = 'block';
                } else {
                    section.style.display = 'none';
                    menuItems[index].parentElement.style.display = 'none';
                }
            });
        });
    </script>
@endsection