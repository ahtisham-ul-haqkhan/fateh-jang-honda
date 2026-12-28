<aside class="offcanvas-lg offcanvas-start honda-sidebar d-flex flex-column" tabindex="-1" id="hondaSidebar" aria-labelledby="hondaSidebarLabel">
    <!-- Brand Header with Honda Wing Logo + Close Buttons -->
    <div class="sidebar-brand d-flex align-items-center justify-content-between px-3 py-2 border-bottom border-secondary border-opacity-25">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none py-1">
            <div class="bg-white rounded-2 p-1 d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 34px; flex-shrink: 0;">
                <img src="{{ asset('images/honda-logo.png') }}" alt="Honda Logo" class="img-fluid" style="max-height: 24px; object-fit: contain;">
            </div>
            <div>
                <div class="fw-bold text-white lh-sm" style="font-size: 0.86rem; letter-spacing: 0.01em;">
                    FATEH JANG <span class="text-honda">HONDA</span>
                </div>
                <small class="text-white-50 d-block" style="font-size: 0.63rem; letter-spacing: 0.06em;">3S AUTHORIZED DEALER</small>
            </div>
        </a>

        <!-- Mobile Offcanvas Close -->
        <button type="button" class="btn-close btn-close-white btn-sm d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#hondaSidebar" aria-label="Close"></button>

        <!-- Desktop Sidebar Close -->
        <button type="button" id="desktopSidebarCloseBtn" class="btn btn-sm text-white-50 d-none d-lg-inline-flex align-items-center justify-content-center p-1 border-0" title="Close Sidebar" aria-label="Close Sidebar">
            <i class="bi bi-x-lg" style="font-size: 0.85rem;"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="sidebar-nav flex-grow-1 overflow-y-auto px-2 py-3">
        <div class="nav-section-label">MAIN MENU</div>
        <ul class="nav flex-column gap-1 mb-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('bike-models.*') ? 'active' : '' }}" href="{{ route('bike-models.index') }}">
                    <i class="bi bi-bicycle"></i>
                    <span>Bike Models</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Customers</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#sales">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Sales &amp; Bookings</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-label">3S WORKSHOP &amp; PARTS</div>
        <ul class="nav flex-column gap-1 mb-3">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#service">
                    <i class="bi bi-wrench-adjustable-circle"></i>
                    <span>Service Bay</span>
                    <span class="badge bg-warning text-dark ms-auto rounded-pill" style="font-size: 0.64rem;">14</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" href="{{ route('pos.index') }}">
                    <i class="bi bi-upc-scan"></i>
                    <span>POS Terminal</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('spare-parts.*') ? 'active' : '' }}" href="{{ route('spare-parts.index') }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Parts Catalog</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-label">ACCESS &amp; ADMIN</div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Roles</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#reports">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Reports &amp; Accounts</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Bottom Branch Card -->
    <div class="p-2 border-top border-secondary border-opacity-25">
        <div class="branch-status-card px-3 py-2 rounded-3">
            <div class="d-flex align-items-center gap-2">
                <span class="status-dot bg-success"></span>
                <span class="text-white fw-semibold" style="font-size: 0.75rem;">Showroom Online</span>
            </div>
            <div class="text-white-50" style="font-size: 0.67rem;">Main GT Road, Fateh Jang</div>
        </div>
    </div>
</aside>
