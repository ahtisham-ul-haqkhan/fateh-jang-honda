<aside class="offcanvas-lg offcanvas-start honda-sidebar d-flex flex-column" tabindex="-1" id="hondaSidebar" aria-labelledby="hondaSidebarLabel">
    <!-- Brand Header with Honda Wing Logo + Close Buttons -->
    <div class="sidebar-brand d-flex align-items-center justify-content-between px-3 py-2 border-bottom border-secondary border-opacity-25">
        <a href="{{ auth()->user()?->can('dashboard.view') ? route('dashboard') : '#' }}" class="d-flex align-items-center gap-2 text-decoration-none py-1">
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

        <button type="button" class="btn-close btn-close-white btn-sm d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#hondaSidebar" aria-label="Close"></button>

        <button type="button" id="desktopSidebarCloseBtn" class="btn btn-sm text-white-50 d-none d-lg-inline-flex align-items-center justify-content-center p-1 border-0" title="Close Sidebar" aria-label="Close Sidebar">
            <i class="bi bi-x-lg" style="font-size: 0.85rem;"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="sidebar-nav flex-grow-1 overflow-y-auto px-2 py-3">
        @if (auth()->user()?->can('dashboard.view') || auth()->user()?->can('bike-models.view') || auth()->user()?->can('bike-stock.view') || auth()->user()?->can('bike-sales.view') || auth()->user()?->can('customers.view') || auth()->user()?->can('customer-ledger.view'))
            <div class="nav-section-label">MAIN MENU</div>
            <ul class="nav flex-column gap-1 mb-3">
                @can('dashboard.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                @endcan

                @can('bike-models.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bike-models.*') ? 'active' : '' }}" href="{{ route('bike-models.index') }}">
                            <i class="bi bi-bicycle"></i>
                            <span>Bike Models</span>
                        </a>
                    </li>
                @endcan

                @can('bike-stock.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bike-stock.*') ? 'active' : '' }}" href="{{ route('bike-stock.index') }}">
                            <i class="bi bi-box2-heart"></i>
                            <span>Bike Stock</span>
                        </a>
                    </li>
                @endcan

                @can('bike-sales.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bike-sales.*') ? 'active' : '' }}" href="{{ route('bike-sales.index') }}">
                            <i class="bi bi-receipt-cutoff"></i>
                            <span>Bike Sales</span>
                        </a>
                    </li>
                @endcan

                @can('customers.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Customers</span>
                        </a>
                    </li>
                @endcan

                @can('customer-ledger.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('customer-ledger.*') ? 'active' : '' }}" href="{{ route('customer-ledger.index') }}">
                            <i class="bi bi-journal-text"></i>
                            <span class="flex-grow-1">Customer Khata</span>
                            @if (($khataUdharCount ?? 0) > 0)
                                <span class="badge bg-honda rounded-pill px-2 py-0" style="font-size: 0.66rem;">{{ $khataUdharCount }}</span>
                            @endif
                        </a>
                    </li>
                @endcan
            </ul>
        @endif

        @if (auth()->user()?->can('pos.view') || auth()->user()?->can('pos.sales') || auth()->user()?->can('pos.udhar') || auth()->user()?->can('spare-parts.view') || auth()->user()?->can('inventory.view'))
            <div class="nav-section-label">3S WORKSHOP &amp; PARTS</div>
            <ul class="nav flex-column gap-1 mb-3">
                @can('pos.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pos.index') ? 'active' : '' }}" href="{{ route('pos.index') }}">
                            <i class="bi bi-upc-scan"></i>
                            <span>POS Terminal</span>
                        </a>
                    </li>
                @endcan

                @can('pos.sales')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pos.sales', 'pos.receipt') ? 'active' : '' }}" href="{{ route('pos.sales') }}">
                            <i class="bi bi-receipt"></i>
                            <span>POS Sales</span>
                        </a>
                    </li>
                @endcan

                @can('pos.udhar')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pos.udhar.*') ? 'active' : '' }}" href="{{ route('pos.udhar.index') }}">
                            <i class="bi bi-wallet2"></i>
                            <span class="flex-grow-1">POS Udhar</span>
                            @if (($posUdharCount ?? 0) > 0)
                                <span class="badge bg-honda rounded-pill px-2 py-0" style="font-size: 0.66rem;">{{ $posUdharCount }}</span>
                            @endif
                        </a>
                    </li>
                @endcan

                @can('inventory.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
                            <i class="bi bi-boxes"></i>
                            <span>Parts Inventory</span>
                        </a>
                    </li>
                @endcan

                @can('spare-parts.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('spare-parts.*') ? 'active' : '' }}" href="{{ route('spare-parts.index') }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Parts Catalog</span>
                        </a>
                    </li>
                @endcan
            </ul>
        @endif

        @if (auth()->user()?->can('reports.daily'))
            <div class="nav-section-label">REPORTS</div>
            <ul class="nav flex-column gap-1 mb-3">
                @can('reports.daily')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Daily Sales Report</span>
                        </a>
                    </li>
                @endcan
            </ul>
        @endif

        @if (auth()->user()?->can('users.view') || auth()->user()?->can('roles.view') || auth()->user()?->isSuperAdmin())
            <div class="nav-section-label">ACCESS &amp; ADMIN</div>
            <ul class="nav flex-column gap-1">
                @can('users.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="bi bi-people"></i>
                            <span>Users</span>
                        </a>
                    </li>
                @endcan

                @can('roles.view')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                            <i class="bi bi-person-badge"></i>
                            <span>Roles</span>
                        </a>
                    </li>
                @endcan

                @if (auth()->user()?->isSuperAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" href="{{ route('activity-logs.index') }}">
                            <i class="bi bi-activity"></i>
                            <span>Activity Logs</span>
                        </a>
                    </li>
                @endif
            </ul>
        @endif
    </div>

    <!-- Bottom Branch Card -->
    <div class="p-2 border-top border-secondary border-opacity-25">
        <div class="branch-status-card px-3 py-2 rounded-3">
            <div class="d-flex align-items-center gap-2">
                <span class="status-dot bg-success"></span>
                <span class="text-white fw-semibold" style="font-size: 0.75rem;">Showroom Online</span>
            </div>
            <div class="text-white-50" style="font-size: 0.67rem;">Kohat Road, Fateh Jang, Attock</div>
        </div>
    </div>
</aside>
