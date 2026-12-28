<aside class="offcanvas-lg offcanvas-start honda-sidebar d-flex flex-column" tabindex="-1" id="hondaSidebar" aria-labelledby="hondaSidebarLabel">
    <!-- Brand Header -->
    <div class="sidebar-brand d-flex align-items-center justify-content-between px-3 py-2 border-bottom border-secondary border-opacity-25">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none py-1">
            <div class="honda-logo-badge d-flex align-items-center justify-content-center">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M4 5L6.5 18C6.8 19.2 7.8 20 9 20H15C16.2 20 17.2 19.2 17.5 18L20 5H16.8L15.2 12.2C14.8 13.8 13.5 14.5 12 14.5C10.5 14.5 9.2 13.8 8.8 12.2L7.2 5H4Z" fill="#FFFFFF"/>
                    <path d="M7.8 5L9.2 10.5H14.8L16.2 5H13.5L12.8 8.2H11.2L10.5 5H7.8Z" fill="#CC0000"/>
                </svg>
            </div>
            <div>
                <div class="fw-bold text-white lh-sm" style="font-size: 0.88rem;">FATEH JANG <span class="text-honda">HONDA</span></div>
                <small class="text-white-50 d-block" style="font-size: 0.65rem; letter-spacing: 0.05em;">3S AUTHORIZED DEALER</small>
            </div>
        </a>
        <button type="button" class="btn-close btn-close-white btn-sm d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#hondaSidebar" aria-label="Close"></button>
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
                <a class="nav-link" href="{{ route('dashboard') }}#inventory">
                    <i class="bi bi-bicycle"></i>
                    <span>Bike Inventory</span>
                    <span class="badge bg-honda ms-auto rounded-pill" style="font-size: 0.66rem;">64</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#sales">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Sales &amp; Bookings</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#customers">
                    <i class="bi bi-people"></i>
                    <span>Customers</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-label">3S WORKSHOP &amp; PARTS</div>
        <ul class="nav flex-column gap-1 mb-3">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#service">
                    <i class="bi bi-wrench-adjustable-circle"></i>
                    <span>Service Bay</span>
                    <span class="badge bg-warning text-dark ms-auto rounded-pill" style="font-size: 0.66rem;">14</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#parts">
                    <i class="bi bi-box-seam"></i>
                    <span>Genuine Parts</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#warranty">
                    <i class="bi bi-shield-check"></i>
                    <span>Warranty Claims</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-label">ACCESS &amp; ADMIN</div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Roles</span>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 ms-auto rounded-pill" style="font-size: 0.64rem;">CRUD</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}#installments">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Installment Plans</span>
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
                <span class="text-white fw-semibold" style="font-size: 0.76rem;">Showroom Online</span>
            </div>
            <div class="text-white-50" style="font-size: 0.68rem;">Main GT Road, Fateh Jang</div>
        </div>
    </div>
</aside>
