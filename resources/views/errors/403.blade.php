<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Access Denied — Fateh Jang Honda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            background-color: #F3F5F8;
            background-image:
                radial-gradient(at 20% 20%, rgba(204, 0, 0, 0.07) 0px, transparent 45%),
                radial-gradient(at 80% 80%, rgba(17, 19, 23, 0.06) 0px, transparent 45%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            color: #0F172A;
        }
        .err-card {
            width: 100%;
            max-width: 440px;
            background: #FFFFFF;
            border: 1px solid #E6E9EF;
            border-radius: 1.15rem;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            text-align: center;
        }
        .err-top-bar {
            height: 4px;
            background: linear-gradient(90deg, #111317 0%, #CC0000 50%, #111317 100%);
        }
        .err-icon-wrap {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: rgba(204, 0, 0, 0.10);
            color: #CC0000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
        }
        .err-code {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1;
            color: #111317;
        }
        .btn-honda {
            background: linear-gradient(135deg, #D90000 0%, #AD0000 100%);
            border: none;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(204, 0, 0, 0.25);
        }
        .btn-honda:hover, .btn-honda:focus {
            background: linear-gradient(135deg, #B80000 0%, #8E0000 100%);
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $homeUrl = route('login');
        if ($user) {
            $homeRoute = match (true) {
                $user->hasPermission('dashboard.view') => 'dashboard',
                $user->hasPermission('pos.view') => 'pos.index',
                $user->hasPermission('spare-parts.view') => 'spare-parts.index',
                $user->hasPermission('customers.view') => 'customers.index',
                $user->hasPermission('bike-models.view') => 'bike-models.index',
                $user->hasPermission('users.view') => 'users.index',
                $user->hasPermission('roles.view') => 'roles.index',
                default => null,
            };
            $homeUrl = $homeRoute ? route($homeRoute) : route('login');
        }
    @endphp

    <div class="err-card">
        <div class="err-top-bar"></div>
        <div class="p-4 p-sm-5">
            <img src="{{ asset('images/honda-logo.png') }}" alt="Fateh Jang Honda" class="mb-3" style="height: 36px; object-fit: contain;">

            <div class="my-2">
                <div class="err-icon-wrap mb-3">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="err-code mb-1">403</div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-semibold mb-3" style="font-size: 0.74rem;">
                    ACCESS RESTRICTED
                </span>
            </div>

            <h1 class="h6 fw-bold text-dark mb-2">Permission Denied</h1>
            <p class="text-muted small mb-4">
                Sorry, your current role does not have permission to view or perform this action. Please contact the Showroom Administrator if you need access.
            </p>

            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                <button type="button" onclick="history.back()" class="btn btn-light btn-sm border rounded-3 px-3 py-2 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Go Back
                </button>
                <a href="{{ $homeUrl }}" class="btn btn-honda btn-sm rounded-3 px-4 py-2 fw-semibold">
                    <i class="bi bi-house-door me-1"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>
