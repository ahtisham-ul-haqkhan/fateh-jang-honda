<header class="honda-header sticky-top bg-white border-bottom">
    <div class="container-fluid px-3 py-2 d-flex align-items-center justify-content-between gap-2">
        <!-- Left: Mobile Menu Toggle + Page Title -->
        <div class="d-flex align-items-center gap-2">
            <button
                class="btn btn-light btn-sm border d-lg-none d-inline-flex align-items-center justify-content-center p-1 px-2 rounded-2"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#hondaSidebar"
                aria-controls="hondaSidebar"
                aria-label="Toggle navigation"
            >
                <i class="bi bi-list fs-5"></i>
            </button>

            <div>
                <h1 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2" style="font-size: 0.96rem;">
                    <span class="d-inline-block rounded-1 bg-honda d-lg-none" style="width: 3px; height: 15px;"></span>
                    @yield('page-title', 'Showroom Dashboard')
                </h1>
                <small class="text-muted d-none d-sm-block" style="font-size: 0.72rem;">
                    @yield('page-subtitle', 'Fateh Jang Honda • Sales, Inventory & 3S Service Overview')
                </small>
            </div>
        </div>

        <!-- Center: Desktop Search -->
        <div class="d-none d-md-flex flex-grow-1 justify-content-center px-3" style="max-width: 360px;">
            <div class="input-group input-group-sm honda-search">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="search"
                    class="form-control bg-light border-start-0 ps-0"
                    placeholder="Search chassis #, customer, or model..."
                    aria-label="Search showroom"
                >
            </div>
        </div>

        <!-- Right: Actions & Profile -->
        <div class="d-flex align-items-center gap-2">
            <button
                class="btn btn-light btn-sm border d-md-none rounded-2 px-2 py-1"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mobileSearchBar"
                aria-expanded="false"
                aria-controls="mobileSearchBar"
                aria-label="Search"
            >
                <i class="bi bi-search"></i>
            </button>

            <a href="{{ route('roles.create') }}" class="btn btn-honda btn-sm d-inline-flex align-items-center gap-1 px-2 px-sm-3 py-1 rounded-2 fw-semibold" style="font-size: 0.78rem;">
                <i class="bi bi-plus-lg"></i>
                <span class="d-none d-sm-inline">New Role</span>
            </a>

            <!-- Notifications -->
            <div class="dropdown">
                <button
                    class="btn btn-light btn-sm border position-relative rounded-2 px-2 py-1"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Notifications"
                >
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-honda" style="font-size: 0.56rem;">
                        3
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 p-2" style="min-width: 250px;">
                    <li class="px-2 py-1 fw-bold small text-dark border-bottom mb-1">Showroom Alerts</li>
                    <li>
                        <a class="dropdown-item rounded-2 py-1 small" href="#">
                            <div class="fw-semibold">CG 125 Red Stock Low</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Only 4 units left in showroom</div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item rounded-2 py-1 small" href="#">
                            <div class="fw-semibold">Service Bay #2 Completed</div>
                            <div class="text-muted" style="font-size: 0.72rem;">CD 70 tuning ready for delivery</div>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button
                    class="btn btn-light btn-sm border d-flex align-items-center gap-2 rounded-2 py-1 px-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <span class="avatar-circle bg-dark text-white fw-bold d-inline-flex align-items-center justify-content-center">
                        FJ
                    </span>
                    <span class="d-none d-xl-block text-start lh-1">
                        <span class="d-block fw-semibold text-dark" style="font-size: 0.76rem;">Manager</span>
                        <span class="text-muted" style="font-size: 0.64rem;">Admin</span>
                    </span>
                    <i class="bi bi-chevron-down text-muted d-none d-sm-inline" style="font-size: 0.7rem;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li><a class="dropdown-item small py-1" href="{{ route('roles.index') }}"><i class="bi bi-person-badge me-2"></i>Manage Roles</a></li>
                    <li><a class="dropdown-item small py-1" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item small py-1 text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Collapsible Mobile Search Bar -->
    <div class="collapse border-top bg-light px-3 py-2 d-md-none" id="mobileSearchBar">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input type="search" class="form-control bg-white border-start-0" placeholder="Search chassis #, customer, or model...">
        </div>
    </div>
</header>
