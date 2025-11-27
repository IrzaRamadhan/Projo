<!-- Begin Header -->
<header class="app-header" id="appHeader">
    <div class="container-fluid w-100">
        <div class="d-flex align-items-center">
            <div class="me-auto">
                <div class="d-inline-flex align-items-center gap-5">
                    <a href="index" class="fs-18 fw-semibold">
                        <img height="30" class="header-sidebar-logo-default d-none" alt="Logo" src="{{  asset('assets/images/logo.png')  }}">
                        <img height="30" class="header-sidebar-logo-light d-none" alt="Logo" src="{{  asset('assets/images/logo-light.png')  }}">
                        <img height="30" class="header-sidebar-logo-small d-none" alt="Logo" src="{{  asset('assets/images/logo-md.png')  }}">
                        <img height="30" class="header-sidebar-logo-small-light d-none" alt="Logo" src="{{  asset('assets/images/logo-md-light.png')  }}">
                    </a>
                    <button type="button" class="vertical-toggle btn btn-light-light text-muted icon-btn fs-5 rounded-pill" id="toggleSidebar">
                        <i class="bi bi-arrow-bar-left header-icon"></i>
                    </button>
                    <button type="button" class="horizontal-toggle btn btn-light-light text-muted icon-btn fs-5 rounded-pill d-none" id="toggleHorizontal">
                        <i class="ri-menu-2-line header-icon"></i>
                    </button>
                    <!-- <div class="header-dropdown d-flex align-items-center">
                        <div class="dropdown pe-dropdown-mega pe-dropdown-hover">
                            <button class="btn pe-dropdown-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                About
                            </button>
                            <div class="dropdown-menu dropdown-mega-xl p-0">
                                <div class="p-4 border-bottom d-flex align-items-center gap-4">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fs-15">Ready to Begin Your Journey?</h6>
                                        <p class="mb-0 text-muted">Explore our resources to kickstart your experience!
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="javascript:void(0)" class="btn btn-sm btn-primary">Documentation</a>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <p class="mb-1 text-uppercase text-muted fs-12">Apps</p>
                                            <ul class="list-unstyled mb-0">
                                                <li><a class="dropdown-item" href="apps-chat">Chat</a></li>
                                                <li><a class="dropdown-item" href="apps-calendar">Calendar</a></li>
                                                <li><a class="dropdown-item" href="apps-email">Mailbox</a></li>
                                                <li><a class="dropdown-item" href="dashboard-ecommerce">Ecommerce</a></li>
                                                <li><a class="dropdown-item" href="index">Academy</a></li>
                                                <li><a class="dropdown-item" href="dashboard-logistic">Logistics</a></li>
                                                <li><a class="dropdown-item" href="dashboard-crm">CRM</a></li>
                                                <li><a class="dropdown-item" href="dashboard-project">Projects</a></li>
                                                <li><a class="dropdown-item" href="apps-invoice-detail">Invoices</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4">
                                            <p class="mb-1 text-uppercase text-muted fs-12">Pages</p>
                                            <ul class="list-unstyled mb-0">
                                                <li><a class="dropdown-item" href="pages-profile">Profile</a></li>
                                                <li><a class="dropdown-item" href="../pages-timeline">Timeline</a></li>
                                                <li><a class="dropdown-item" href="../pages-blog-list">Blogs</a></li>
                                                <li><a class="dropdown-item" href="../pages-pricing">Pricing</a></li>
                                                <li><a class="dropdown-item" href="../pages-gallery">Gallery</a></li>
                                                <li><a class="dropdown-item" href="../pages-faqs">FAQ's</a></li>
                                                <li><a class="dropdown-item" href="../pages-sitemap">Sitemap</a></li>
                                                <li><a class="dropdown-item" href="../pages-search-result">Search Results</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4">
                                            <p class="mb-1 text-uppercase text-muted fs-12">Authentication & Error</p>
                                            <ul class="list-unstyled mb-0">
                                                <li><a class="dropdown-item" href="../auth-signup">Sign Up</a></li>
                                                <li><a class="dropdown-item" href="../auth-signin">Sign In</a></li>
                                                <li><a class="dropdown-item" href="../auth-two-step-verify">Two Step Verification</a></li>
                                                <li><a class="dropdown-item" href="../auth-reset-password">Reset Password</a></li>
                                                <li><a class="dropdown-item" href="../auth-create-password">Create Password</a></li>
                                                <li><a class="dropdown-item" href="../auth-404">404</a></li>
                                                <li><a class="dropdown-item" href="../under-maintenance">Maintenance</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown pe-dropdown-mega pe-dropdown-hover">
                            <button class="btn pe-dropdown-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Authentication & Pages
                            </button>
                            <div class="dropdown-menu dropdown-mega-lg p-0">
                                <div class="p-4 d-flex align-items-center gap-4 bg-primary">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fs-15 text-bg-primary">Ready to Begin Your Journey?</h6>
                                        <p class="mb-0 text-white text-opacity-75">Explore our resources to kickstart
                                            your
                                            experience!</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="javascript:void(0)" class="btn btn-sm btn-primary">Documentation</a>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <p class="mb-1 text-uppercase text-muted fs-12">Apps</p>
                                            <ul class="list-unstyled mb-0">
                                                <li><a class="dropdown-item" href="apps-chat">Chat</a></li>
                                                <li><a class="dropdown-item" href="apps-calendar">Calendar</a></li>
                                                <li><a class="dropdown-item" href="apps-email">Mailbox</a></li>
                                                <li><a class="dropdown-item" href="dashboard-ecommerce">Ecommerce</a></li>
                                                <li><a class="dropdown-item" href="index">Academy</a></li>
                                                <li><a class="dropdown-item" href="dashboard-logistic">Logistics</a></li>
                                                <li><a class="dropdown-item" href="dashboard-crm">CRM</a></li>
                                                <li><a class="dropdown-item" href="dashboard-project">Projects</a></li>
                                                <li><a class="dropdown-item" href="apps-invoice-detail">Invoices</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4">
                                            <p class="mb-1 text-uppercase text-muted fs-12">Pages</p>
                                            <ul class="list-unstyled mb-0">
                                                <li><a class="dropdown-item" href="pages-profile">Profile</a></li>
                                                <li><a class="dropdown-item" href="../pages-timeline">Timeline</a></li>
                                                <li><a class="dropdown-item" href="../pages-blog-list">Blogs</a></li>
                                                <li><a class="dropdown-item" href="../pages-pricing">Pricing</a></li>
                                                <li><a class="dropdown-item" href="../pages-gallery">Gallery</a></li>
                                                <li><a class="dropdown-item" href="../pages-faqs">FAQ's</a></li>
                                                <li><a class="dropdown-item" href="../pages-sitemap">Sitemap</a></li>
                                                <li><a class="dropdown-item" href="../pages-search-result">Search Results</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4">
                                            <p class="mb-1 text-uppercase text-muted fs-12">Authentication & Error</p>
                                            <ul class="list-unstyled mb-0">
                                                <li><a class="dropdown-item" href="../auth-signup">Sign Up</a></li>
                                                <li><a class="dropdown-item" href="../auth-signin">Sign In</a></li>
                                                <li><a class="dropdown-item" href="../auth-two-step-verify">Two Step Verification</a></li>
                                                <li><a class="dropdown-item" href="../auth-reset-password">Reset Password</a></li>
                                                <li><a class="dropdown-item" href="../auth-create-password">Create Password</a></li>
                                                <li><a class="dropdown-item" href="../auth-404">404</a></li>
                                                <li><a class="dropdown-item" href="../under-maintenance">Maintenance</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown pe-dropdown-mega pe-dropdown-hover">
                            <button class="btn pe-dropdown-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Help
                            </button>
                            <div class="dropdown-menu p-4">
                                <p class="mb-1 text-uppercase text-muted fs-12">Help & Support</p>
                                <ul class="list-unstyled mb-0">
                                    <li><a class="dropdown-item" href="javascript:void(0)">Documentation</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)">Quick Support</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)">Buy Now</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="flex-shrink-0 d-flex align-items-center gap-1">
                <button type="button" class="btn header-btn d-none d-md-block" data-bs-toggle="modal" data-bs-target="#globalSearchModal" data-bs-whatever="@mdo" title="Search (Ctrl+K)">
                    <i class="bi bi-search"></i>
                </button>
                <!-- <button class="btn header-btn d-none d-md-block" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                    <i class="bi bi-gear"></i>
                </button> -->
                <div class="dark-mode-btn" id="toggleMode">
                    <button class="btn header-btn active" id="lightModeBtn">
                        <i class="bi bi-brightness-high"></i>
                    </button>
                    <button class="btn header-btn" id="darkModeBtn">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                </div>
                @include('partials.notifications')
                <div class="dropdown pe-dropdown-mega d-none d-md-block" style="display: none !important;">
                    <button class="btn header-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                    </button>
                    <div class="dropdown-menu dropdown-mega-md header-dropdown-menu pe-noti-dropdown-menu p-0">
                        <div class="p-3 border-bottom">
                            <h6 class="d-flex align-items-center mb-0">Notification <span class="badge bg-success rounded-circle align-middle ms-1">4</span></h6>
                        </div>
                        <div class="p-3">
                            <div class="noti-item">
                                <img src="{{  asset('assets/images/avatar/avatar-1.jpg')}}" alt="Logo Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1">Item Back in Stock</h6>
                                    </a>
                                    <p class="text-muted mb-2">Today, 02:45 PM</p>
                                    <div class="p-2 bg-body-tertiary bg-opacity-50 rounded">
                                        <h6 class="mb-0 lh-base">Good news! The item you wanted is back in stock. Grab it before it’s gone again!</h6>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                            <div class="noti-item">
                                <img src="{{  asset('assets/images/avatar/avatar-2.jpg')}}" alt="Avatar Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1 text-muted"><strong class="fw-semibold text-body">Donald</strong> liked your post</h6>
                                    </a>
                                    <p class="text-muted mb-0">Friday, 11:29 PM</p>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                            <div class="noti-item">
                                <div class="avatar-md d-flex align-items-center justify-content-center bg-primary-subtle text-primary fs-16">
                                    <i class="bi bi-fire"></i>
                                </div>
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1">Birthday Reminder</h6>
                                    </a>
                                    <p class="text-muted mb-2">Tuesday, 02:45 PM</p>
                                    <div class="p-2 bg-body-tertiary bg-opacity-50 rounded">
                                        <h6 class="mb-0 lh-base">Don’t forget! It’s Emily birthday tomorrow. Send them a message!</h6>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                            <div class="noti-item">
                                <img src="{{  asset('assets/images/avatar/avatar-5.jpg')}}" alt="Avatar Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1 text-muted"><strong class="fw-semibold text-body">Richard</strong> followed you</h6>
                                    </a>
                                    <p class="text-muted mb-0">Monday, 07:14 AM</p>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                            <div class="noti-item">
                                <img src="{{  asset('assets/images/avatar/avatar-6.jpg')}}" alt="Avatar Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1 text-muted"><strong class="fw-semibold text-body">Daniel</strong> invited you to join <strong class="fw-semibold text-body">Website Redesign</strong></h6>
                                    </a>
                                    <p class="text-muted mb-2">Thursday, 5:10 PM</p>
                                    <div class="d-flex align-items-center gap-1 flex-wrap position-relative z-1">
                                        <button class="btn btn-danger btn-sm">Decline</button>
                                        <button class="btn btn-primary btn-sm">Accept</button>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                            <div class="noti-item">
                                <img src="{{  asset('assets/images/avatar/avatar-4.jpg')}}" alt="Avatar Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1 text-muted"><strong class="fw-semibold text-body">Olivia</strong> liked your recent post</h6>
                                    </a>
                                    <p class="text-muted mb-0">Thursday 3:20 PM</p>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                            <div class="noti-item">
                                <img src="{{  asset('assets/images/avatar/avatar-1.jpg')}}" alt="Avatar Image" class="avatar-md">
                                <div>
                                    <a href="javascript:void(0)" class="stretched-link">
                                        <h6 class="mb-1 text-muted"><strong class="fw-semibold text-body">Mia</strong> shared a file in Marketing Campaign</h6>
                                    </a>
                                    <p class="text-muted mb-2">Thursday 3:20 PM</p>
                                    <div class="d-flex align-items-center gap-2 p-1 position-relative z-1 border rounded">
                                        <div class="avatar-md d-flex align-items-center rounded justify-content-center flex-shrink-0 bg-danger-subtle text-danger">
                                            <i class="bi bi-file-pdf"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="javascript:void(0)">
                                                <h6 class="mb-1">Campaign_Strategy.mp4</h6>
                                            </a>
                                            <p class="mb-0 text-muted">MP4 | 14 MB</p>
                                        </div>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="position-absolute top-10 end-0 fs-18 z-1 link link-danger"><i class="bi bi-x"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="dropdown pe-dropdown-mega d-none d-md-block">
                    <button class="btn btn-icon header-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-cart"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-mega-md header-dropdown-menu p-0">
                        <div>
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">Cart Items</h5>
                                    <a href="javascript:void(0)" id="cart-data">5 Item</a>
                                </div>
                                <ul class="list-unstyled list-none mb-0 p-4" id="header-cart-items-scroll">
                                    <li class="dropdown-item d-block py-2">
                                        <div class="d-flex items-start cart-dropdown-item">
                                            <img src="assets/images/product/img-01.png" class="avatar-md me-3" alt="img">
                                            <div class="flex-grow-1">
                                                <div>
                                                    <h6><a href="apps-ecommerce-products-details" class="text-reset">Branded Crop Top</a></h6>
                                                    <p class="mb-0 fs-12 text-muted">Quantity: <span>1 x $499</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center px-2">
                                                <h6 class="m-0 fw-normal">$<span class="cart-item-price">499</span></h6>
                                            </div>
                                            <div class="ps-2 d-flex">
                                                <button type="button" class="btn btn-sm"><i class="ri-close-fill fs-16"></i></button>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown-item d-block py-2">
                                        <div class="d-flex items-start cart-dropdown-item">
                                            <img src="assets/images/product/img-02.png" class="avatar-md me-3" alt="img">
                                            <div class="flex-grow-1">
                                                <div>
                                                    <h6><a href="apps-ecommerce-products-details" class="text-reset">Stop Watch</a></h6>
                                                    <p class="mb-0 fs-12 text-muted">Quantity: <span>2 x $159</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center px-2">
                                                <h6 class="m-0 fw-normal">$<span class="cart-item-price">318</span></h6>
                                            </div>
                                            <div class="ps-2 d-flex">
                                                <button type="button" class="btn btn-sm"><i class="ri-close-fill fs-16"></i></button>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown-item d-block py-2">
                                        <div class="d-flex items-start cart-dropdown-item">
                                            <img src="assets/images/product/img-03.png" class="avatar-md me-3" alt="img">
                                            <div class="flex-grow-1">
                                                <div>
                                                    <h6><a href="apps-ecommerce-products-details" class="text-reset">Jeens Shoes</a></h6>
                                                    <p class="mb-0 fs-12 text-muted">Quantity: <span>6 x $399</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center px-2">
                                                <h6 class="m-0 fw-normal">$<span class="cart-item-price">2394</span></h6>
                                            </div>
                                            <div class="ps-2 d-flex">
                                                <button type="button" class="btn btn-sm"><i class="ri-close-fill fs-16"></i></button>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown-item d-block py-2">
                                        <div class="d-flex items-start cart-dropdown-item">
                                            <img src="assets/images/product/img-04.png" class="avatar-md me-3" alt="img">
                                            <div class="flex-grow-1">
                                                <div>
                                                    <h6><a href="apps-ecommerce-products-details" class="text-reset">Solder Less T-shirt</a></h6>
                                                    <p class="mb-0 fs-12 text-muted">Quantity: <span>3 x $259</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center px-2">
                                                <h6 class="m-0 fw-normal">$<span class="cart-item-price">777</span></h6>
                                            </div>
                                            <div class="ps-2 d-flex">
                                                <button type="button" class="btn btn-sm"><i class="ri-close-fill fs-16"></i></button>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown-item d-block py-2">
                                        <div class="d-flex items-start cart-dropdown-item">
                                            <img src="assets/images/product/img-05.png" class="avatar-md me-3" alt="img">
                                            <div class="flex-grow-1">
                                                <div>
                                                    <h6><a href="apps-ecommerce-products-details" class="text-reset">Mens T-shirt</a></h6>
                                                    <p class="mb-0 fs-12 text-muted">Quantity: <span>2 x $299</span></p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center px-2">
                                                <h6 class="m-0 fw-normal">$<span class="cart-item-price">598</span></h6>
                                            </div>
                                            <div class="ps-2 d-flex">
                                                <button type="button" class="btn btn-sm"><i class="ri-close-fill fs-16"></i></button>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                                <div class="px-4 text-end">
                                    <a href="apps-ecommerce-cart"><button class="btn btn-outline-primary" type="button">View Cart</button></a>
                                    <a class="btn btn-primary view-checkout" href="apps-ecommerce-checkout">Checkout </a>
                                </div>
                            </div>
                        </div>
                    </ul>
                </div> -->
                <!-- <div class="dropdown pe-dropdown-mega d-none d-md-block">
                    <button class="btn btn-icon header-btn p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="assets/images/flag/us.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                    </button>
                    <ul class="dropdown-menu header-dropdown-menu">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/us.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                English
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/es.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                Spanish
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/ru.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                French
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/us.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                Russian
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/de.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                German
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/cn.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                Chinese
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="javascript:void(0)">
                                <img src="assets/images/flag/sa.svg" alt="Flag Image" height="16" width="16" class="object-fit-cover rounded">
                                Arabic
                            </a>
                        </li>
                    </ul>
                </div> -->
                <div class="dropdown pe-dropdown-mega d-none d-md-block">
                    <button class="header-profile-btn btn gap-1 text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="header-btn btn position-relative">
                            @if(Auth::user()->profile)
                                <img src="{{ asset('storage/' . Auth::user()->profile) }}" alt="Avatar Image" class="img-fluid rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                            @else
                                <i class="bi bi-person-circle" style="font-size: 1.8rem;"></i>
                            @endif
                            <span class="position-absolute translate-middle badge border border-light rounded-circle bg-success"><span class="visually-hidden">unread messages</span></span>
                        </span>
                        <div class="d-none d-lg-block pe-2">
                            <span class="d-block mb-0 fs-13 fw-semibold" id="headerUserName">{{ Auth::user()->name }}</span>
                            <span class="d-block mb-0 fs-12 text-muted text-uppercase" id="headerUserRole">{{ Auth::user()->role->nama }}</span>
                        </div>
                    </button>
                    <div class="dropdown-menu dropdown-mega-sm header-dropdown-menu p-3">
                        <div class="border-bottom pb-2 mb-2 d-flex align-items-center gap-2">
                            @if(Auth::user()->profile)
                                <img src="{{ asset('storage/' . Auth::user()->profile) }}" alt="Avatar Image" class="avatar-md rounded-circle" style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                                <i class="bi bi-person-circle" style="font-size: 3rem;"></i>
                            @endif
                            <div>
                                <a href="javascript:void(0)">
                                    <h6 class="mb-0 lh-base" id="dropdownUserName">{{ Auth::user()->name }}</h6>
                                </a>
                                <p class="mb-0 fs-13 text-muted" id="dropdownUserEmail">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <ul class="list-unstyled mb-1 border-bottom pb-1">
                            <li><a class="dropdown-item" href="{{ route('profile.user') }}"><i class="bi bi-person me-1"></i> View Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('changelog.index') }}"><i class="bi bi-clock me-1"></i> Change Log</a></li>
                            <li><a class="dropdown-item" href="{{ route('change.password') }}"><i class="bi bi-key me-1"></i> Change Password</a></li>
                        </ul>
                        <ul class="list-unstyled mb-0">
                            <!-- Form logout menggunakan POST -->
                            <li>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- END Header -->

<!-- Global Search Modal -->
<div class="modal fade" id="globalSearchModal" tabindex="-1" aria-labelledby="globalSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0">
            <!-- Search Input -->
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center w-100">
                    <i class="bi bi-search me-2 text-muted"></i>
                    <input 
                        id="globalSearchInput" 
                        class="form-control border-0 shadow-none" 
                        placeholder="Cari users, FAQ, vendor, lokasi, atau aset..." 
                        autocomplete="off" 
                        autocorrect="off" 
                        spellcheck="false"
                        type="text">
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Search Scope Tabs -->
            <div class="modal-header border-bottom pt-2">
                <ul class="nav nav-tabs border-0" id="searchScopeTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-results" 
                                type="button" role="tab" data-scope="all">
                            <i class="bi bi-grid-3x3-gap me-1"></i> Semua
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users-results" 
                                type="button" role="tab" data-scope="users">
                            <i class="bi bi-people me-1"></i> Users
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq-results" 
                                type="button" role="tab" data-scope="faq">
                            <i class="bi bi-question-circle me-1"></i> FAQ
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="vendor-tab" data-bs-toggle="tab" data-bs-target="#vendor-results" 
                                type="button" role="tab" data-scope="vendor">
                            <i class="bi bi-building me-1"></i> Vendor
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lokasi-tab" data-bs-toggle="tab" data-bs-target="#lokasi-results" 
                                type="button" role="tab" data-scope="lokasi">
                            <i class="bi bi-geo-alt me-1"></i> Lokasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="asset-tab" data-bs-toggle="tab" data-bs-target="#asset-results" 
                                type="button" role="tab" data-scope="asset">
                            <i class="bi bi-box-seam me-1"></i> Aset
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Search Results -->
            <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                <div class="tab-content" id="searchResultsContent">
                    <!-- All Results Tab -->
                    <div class="tab-pane fade show active" id="all-results" role="tabpanel">
                        <div id="allResultsContainer">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-search fs-1 d-block mb-2"></i>
                                <p class="mb-0">Mulai mengetik untuk mencari...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Users Results Tab -->
                    <div class="tab-pane fade" id="users-results" role="tabpanel">
                        <div id="usersResultsContainer">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-people fs-1 d-block mb-2"></i>
                                <p class="mb-0">Cari users berdasarkan nama, email, atau username</p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Results Tab -->
                    <div class="tab-pane fade" id="faq-results" role="tabpanel">
                        <div id="faqResultsContainer">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-question-circle fs-1 d-block mb-2"></i>
                                <p class="mb-0">Cari FAQ berdasarkan judul atau jawaban</p>
                            </div>
                        </div>
                    </div>

                    <!-- Vendor Results Tab -->
                    <div class="tab-pane fade" id="vendor-results" role="tabpanel">
                        <div id="vendorResultsContainer">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-building fs-1 d-block mb-2"></i>
                                <p class="mb-0">Cari vendor berdasarkan nama</p>
                            </div>
                        </div>
                    </div>

                    <!-- Lokasi Results Tab -->
                    <div class="tab-pane fade" id="lokasi-results" role="tabpanel">
                        <div id="lokasiResultsContainer">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-geo-alt fs-1 d-block mb-2"></i>
                                <p class="mb-0">Cari lokasi berdasarkan nama atau alamat</p>
                            </div>
                        </div>
                    </div>

                    <!-- Asset Results Tab -->
                    <div class="tab-pane fade" id="asset-results" role="tabpanel">
                        <div id="assetResultsContainer">
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                                <p class="mb-0">Cari aset berdasarkan nama atau kode</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="searchLoadingState" class="text-center py-4 d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Mencari...</p>
                </div>
            </div>

            <!-- Search Tips -->
            <div class="modal-footer border-top">
                <small class="text-muted">
                    <i class="bi bi-lightbulb me-1"></i> 
                    Tips: Gunakan <kbd>Ctrl+K</kbd> untuk membuka pencarian cepat
                </small>
            </div>
        </div>
    </div>
</div>