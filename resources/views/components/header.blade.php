<header class="honda-header sticky-top border-bottom">
    <div class="container-fluid px-3 py-2 d-flex align-items-center justify-content-between gap-2">
        <!-- Left: Mobile & Desktop Sidebar Toggle + Page Title -->
        <div class="d-flex align-items-center gap-2">
            <!-- Mobile Offcanvas Toggle -->
            <button
                class="btn btn-light btn-sm border d-lg-none d-inline-flex align-items-center justify-content-center p-1 px-2 rounded-2"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#hondaSidebar"
                aria-controls="hondaSidebar"
                aria-label="Open menu"
            >
                <i class="bi bi-list fs-5"></i>
            </button>

            <!-- Desktop Sidebar Toggle (Open/Close) -->
            <button
                id="desktopSidebarToggle"
                class="btn btn-light btn-sm border d-none d-lg-inline-flex align-items-center justify-content-center p-1 px-2 rounded-2"
                type="button"
                title="Toggle Sidebar"
                aria-label="Toggle Sidebar"
            >
                <i class="bi bi-layout-sidebar fs-6"></i>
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

        <!-- Right: Quick Actions & Profile -->
        <div class="d-flex align-items-center gap-2">
            @if (auth()->user()?->isSuperAdmin())
                <a href="{{ route('backup.database') }}" class="btn btn-outline-dark btn-sm d-inline-flex align-items-center gap-1 px-2 px-sm-3 py-1 rounded-2 fw-semibold" style="font-size: 0.78rem;" title="Download Full Database SQL Backup">
                    <i class="bi bi-database-down"></i>
                    <span class="d-none d-md-inline">DB Backup</span>
                </a>
            @endif

            @can('pos.view')
                <a href="{{ route('pos.index') }}" class="btn btn-dark btn-sm d-inline-flex align-items-center gap-1 px-2 px-sm-3 py-1 rounded-2 fw-semibold" style="font-size: 0.78rem;">
                    <i class="bi bi-upc-scan"></i>
                    <span class="d-none d-sm-inline">POS</span>
                </a>
            @endcan

            @can('users.create')
                <a href="{{ route('users.create') }}" class="btn btn-honda btn-sm d-inline-flex align-items-center gap-1 px-2 px-sm-3 py-1 rounded-2 fw-semibold" style="font-size: 0.78rem;">
                    <i class="bi bi-person-plus"></i>
                    <span class="d-none d-sm-inline">Add User</span>
                </a>
            @endcan

            <!-- Profile Dropdown -->
            @php
                $authUser = auth()->user();
                $initials = collect(explode(' ', trim($authUser?->name ?? 'FJ')))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                    ->implode('');
            @endphp
            <div class="dropdown">
                <button
                    class="btn btn-light btn-sm border d-flex align-items-center gap-2 rounded-2 py-1 px-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <span class="avatar-circle bg-dark text-white fw-bold d-inline-flex align-items-center justify-content-center">
                        {{ $initials ?: 'FJ' }}
                    </span>
                    <span class="d-none d-xl-block text-start lh-1">
                        <span class="d-block fw-semibold text-dark" style="font-size: 0.76rem;">{{ $authUser?->name ?? 'Manager' }}</span>
                        <span class="text-muted" style="font-size: 0.64rem;">{{ $authUser?->role?->name ?? 'Staff' }}</span>
                    </span>
                    <i class="bi bi-chevron-down text-muted d-none d-sm-inline" style="font-size: 0.7rem;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    @can('dashboard.view')
                        <li><a class="dropdown-item small py-1" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                    @endcan
                    @can('users.view')
                        <li><a class="dropdown-item small py-1" href="{{ route('users.index') }}"><i class="bi bi-people me-2"></i>Users</a></li>
                    @endcan
                    <li><a class="dropdown-item small py-1" href="{{ route('password.edit') }}"><i class="bi bi-key me-2"></i>Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item small py-1 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
