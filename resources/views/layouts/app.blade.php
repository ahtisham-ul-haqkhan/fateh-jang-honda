<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Fateh Jang Honda — Showroom Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/honda-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/honda-logo.png') }}">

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
            --honda-bg: #F3F5F8;
            --sidebar-width: 244px;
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
            background: linear-gradient(135deg, #D90000 0%, #B30000 100%);
            border-color: #B30000;
            color: #fff;
            box-shadow: 0 2px 6px rgba(204, 0, 0, 0.22);
        }
        .btn-honda:hover, .btn-honda:focus {
            background: linear-gradient(135deg, #B30000 0%, #8F0000 100%);
            border-color: #8F0000;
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
            background: linear-gradient(180deg, #0D0F13 0%, #161A22 100%);
            color: #E2E8F0;
            flex-shrink: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            transition: margin-left 0.24s ease;
        }

        @media (min-width: 992px) {
            .honda-sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
            }
            body.sidebar-collapsed .honda-sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
        }

        .honda-logo-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #E10600 0%, #990000 100%);
            box-shadow: 0 4px 12px rgba(204, 0, 0, 0.38);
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
            border-radius: 0.55rem;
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
            backdrop-filter: blur(8px);
            background-color: rgba(255, 255, 255, 0.96) !important;
        }

        .avatar-circle {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            font-size: 0.68rem;
        }

        /* VIP Cards */
        .vip-card {
            background: #FFFFFF;
            border: 1px solid #E6E9EF;
            border-radius: 0.9rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .vip-card:hover {
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
        }

        .kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Hero Showroom Banner */
        .showroom-banner {
            background: linear-gradient(120deg, #0F1117 0%, #1F2430 58%, #8F0000 100%);
            border-radius: 0.9rem;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.10);
        }

        .showroom-banner::after {
            content: '';
            position: absolute;
            right: -35px;
            top: -35px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(225, 6, 0, 0.35) 0%, transparent 70%);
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

        @media (max-width: 575.98px) {
            .showroom-banner {
                padding: 0.9rem !important;
            }
            .kpi-value {
                font-size: 1.18rem !important;
            }
            .table > :not(caption) > * > * {
                padding: 0.5rem 0.55rem;
                font-size: 0.78rem;
            }
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: left !important;
                margin-bottom: 0.45rem;
            }
            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                margin-left: 0 !important;
                margin-top: 0.25rem;
            }
            .dataTables_wrapper .dataTables_info {
                text-align: center !important;
                margin-bottom: 0.4rem;
            }
            .dataTables_wrapper .dataTables_paginate .pagination {
                justify-content: center !important;
                flex-wrap: wrap;
                gap: 0.15rem;
            }
            .dataTables_wrapper .dataTables_paginate .page-link {
                padding: 0.25rem 0.55rem;
                font-size: 0.75rem;
            }
        }

        /* Global Flash Toast Notifications */
        .honda-toast-stack {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1090;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            width: min(350px, calc(100vw - 2rem));
        }

        .honda-toast {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: #FFFFFF;
            border-radius: 0.55rem;
            padding: 0.75rem 0.85rem 0.9rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            border: 1px solid #EEF2F6;
            border-left-width: 4px;
            overflow: hidden;
            transition: opacity 0.25s ease, transform 0.25s ease;
            animation: hondaToastIn 0.22s ease-out;
        }

        @keyframes hondaToastIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .honda-toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .honda-toast-body {
            flex: 1;
            min-width: 0;
        }

        .honda-toast-title {
            font-weight: 700;
            font-size: 0.84rem;
            line-height: 1.2;
        }

        .honda-toast-msg {
            font-size: 0.76rem;
            color: #64748B;
            margin-top: 0.15rem;
            word-break: break-word;
        }

        .honda-toast-progress {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 3px;
            width: 100%;
            animation: hondaToastProgress 4.2s linear forwards;
        }

        @keyframes hondaToastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }

        .honda-toast-success { border-left-color: #10B981; }
        .honda-toast-success .honda-toast-icon,
        .honda-toast-success .honda-toast-progress { background-color: #10B981; }
        .honda-toast-success .honda-toast-title { color: #059669; }

        .honda-toast-error { border-left-color: #DC2626; }
        .honda-toast-error .honda-toast-icon,
        .honda-toast-error .honda-toast-progress { background-color: #DC2626; }
        .honda-toast-error .honda-toast-title { color: #DC2626; }

        .honda-toast-warning { border-left-color: #D97706; }
        .honda-toast-warning .honda-toast-icon,
        .honda-toast-warning .honda-toast-progress { background-color: #D97706; }
        .honda-toast-warning .honda-toast-title { color: #D97706; }

        .honda-toast-info { border-left-color: #2563EB; }
        .honda-toast-info .honda-toast-icon,
        .honda-toast-info .honda-toast-progress { background-color: #2563EB; }
        .honda-toast-info .honda-toast-title { color: #2563EB; }
                padding: 0.55rem 0.65rem;
                font-size: 0.78rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <x-flash-toasts />
    <div class="app-shell">
        <x-sidebar />

        <div class="app-main">
            <x-header />

            <main class="flex-grow-1 p-2 p-sm-3">
                <div class="container-fluid px-0">
                    @yield('content')
                </div>
            </main>

            <x-footer />
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function () {
            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                const confirmMessage = form.getAttribute('data-confirm');
                if (!confirmMessage || form.dataset.confirmed === '1') return;

                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: confirmMessage,
                    showCancelButton: true,
                    confirmButtonColor: '#CC0000',
                    cancelButtonColor: '#64748B',
                    confirmButtonText: 'Yes, proceed',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = '1';
                        form.submit();
                    }
                });
            });
            const storageKey = 'hondaSidebarCollapsed';
            if (window.innerWidth >= 992 && localStorage.getItem(storageKey) === '1') {
                document.body.classList.add('sidebar-collapsed');
            }

            function toggleDesktopSidebar() {
                document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(storageKey, document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
            }

            document.getElementById('desktopSidebarToggle')?.addEventListener('click', toggleDesktopSidebar);
            document.getElementById('desktopSidebarCloseBtn')?.addEventListener('click', toggleDesktopSidebar);

            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
