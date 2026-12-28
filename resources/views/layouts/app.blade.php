<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fateh Jang Honda — Showroom Dashboard')</title>

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --honda-red: #CC0000;
            --honda-red-dark: #A30000;
            --honda-red-soft: rgba(204, 0, 0, 0.10);
            --honda-dark: #111317;
            --honda-bg: #F4F6F9;
            --sidebar-width: 242px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 0.875rem;
            background-color: var(--honda-bg);
            color: #1E293B;
            overflow-x: hidden;
        }

        /* Brand Utilities */
        .text-honda { color: var(--honda-red) !important; }
        .bg-honda { background-color: var(--honda-red) !important; color: #fff !important; }
        .bg-honda-soft { background-color: var(--honda-red-soft) !important; color: var(--honda-red) !important; }
        .hover-honda:hover { color: var(--honda-red) !important; }

        .btn-honda {
            background-color: var(--honda-red);
            border-color: var(--honda-red);
            color: #fff;
        }
        .btn-honda:hover, .btn-honda:focus {
            background-color: var(--honda-red-dark);
            border-color: var(--honda-red-dark);
            color: #fff;
        }

        .btn-outline-honda {
            border-color: var(--honda-red);
            color: var(--honda-red);
            background: transparent;
        }
        .btn-outline-honda:hover {
            background-color: var(--honda-red);
            color: #fff;
        }

        /* App Layout Shell */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Upgraded Compact Sidebar */
        .honda-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0F1115 0%, #171B22 100%);
            color: #E2E8F0;
            flex-shrink: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        @media (min-width: 992px) {
            .honda-sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
            }
        }

        .honda-logo-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--honda-red) 0%, #8E0000 100%);
            box-shadow: 0 3px 10px rgba(204, 0, 0, 0.35);
            flex-shrink: 0;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.14);
            border-radius: 4px;
        }

        .nav-section-label {
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            color: #64748B;
            padding: 0 0.65rem;
            margin-bottom: 0.35rem;
        }

        .honda-sidebar .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: #B8C4D4;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.5rem 0.72rem;
            border-radius: 0.5rem;
            transition: all 0.16s ease;
        }

        .honda-sidebar .nav-link i {
            font-size: 0.96rem;
            color: #7C8B9E;
            width: 18px;
            text-align: center;
            transition: color 0.16s ease;
        }

        .honda-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #FFFFFF;
            transform: translateX(2px);
        }

        .honda-sidebar .nav-link:hover i {
            color: #FFFFFF;
        }

        .honda-sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(204, 0, 0, 0.24) 0%, rgba(204, 0, 0, 0.08) 100%);
            color: #FFFFFF;
            font-weight: 600;
            border: 1px solid rgba(204, 0, 0, 0.35);
        }

        .honda-sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            bottom: 20%;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background-color: var(--honda-red);
        }

        .honda-sidebar .nav-link.active i {
            color: #FF4D4D;
        }

        .branch-status-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }

        /* Main Content Area */
        .app-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .honda-header {
            z-index: 1020;
        }

        .avatar-circle {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            font-size: 0.68rem;
        }

        .honda-search .form-control:focus {
            box-shadow: none;
            border-color: #CBD5E1;
        }

        /* Compact VIP Cards */
        .vip-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 0.85rem;
            box-shadow: 0 1px 6px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .vip-card:hover {
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }

        .kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        /* Compact Hero Showroom Banner */
        .showroom-banner {
            background: linear-gradient(120deg, #111317 0%, #232730 60%, #7F0000 100%);
            border-radius: 0.85rem;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
        }

        .showroom-banner::after {
            content: '';
            position: absolute;
            right: -35px;
            top: -35px;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(204, 0, 0, 0.35) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Compact Table Polish */
        .table > :not(caption) > * > * {
            padding: 0.62rem 0.85rem;
            vertical-align: middle;
            font-size: 0.82rem;
        }

        .table thead th {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
            background-color: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
            white-space: nowrap;
        }

        /* Mobile Focus Tweaks */
        @media (max-width: 575.98px) {
            .showroom-banner {
                padding: 0.95rem !important;
            }
            .kpi-value {
                font-size: 1.2rem !important;
            }
            .table > :not(caption) > * > * {
                padding: 0.55rem 0.65rem;
                font-size: 0.78rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <x-sidebar />

        <div class="app-main">
            <x-header />

            <main class="flex-grow-1 p-3 p-lg-3">
                <div class="container-fluid px-0">
                    @yield('content')
                </div>
            </main>

            <x-footer />
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
