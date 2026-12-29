<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — Fateh Jang Honda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/honda-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/honda-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --honda-red: #CC0000;
            --honda-red-dark: #A30000;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            background-color: #F3F5F8;
            background-image:
                radial-gradient(at 15% 15%, rgba(204, 0, 0, 0.07) 0px, transparent 45%),
                radial-gradient(at 85% 85%, rgba(17, 19, 23, 0.06) 0px, transparent 45%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            color: #0F172A;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            background: #FFFFFF;
            border: 1px solid #E6E9EF;
            border-radius: 1.15rem;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            animation: cardFadeIn 0.28s ease-out;
        }

        @keyframes cardFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-top-accent {
            height: 4px;
            background: linear-gradient(90deg, #111317 0%, #CC0000 50%, #111317 100%);
        }

        .login-body {
            padding: 2rem 1.75rem 1.75rem;
        }

        @media (max-width: 420px) {
            body {
                padding: 0.85rem;
            }
            .login-body {
                padding: 1.5rem 1.25rem 1.35rem;
            }
        }

        .input-modern {
            background-color: #F8FAFC;
            border: 1px solid #DCE1E8;
            border-radius: 0.6rem;
            padding: 0.6rem 0.85rem;
            font-size: 0.88rem;
            transition: all 0.16s ease;
        }

        .input-modern:focus {
            background-color: #FFFFFF;
            border-color: var(--honda-red);
            box-shadow: 0 0 0 3px rgba(204, 0, 0, 0.12);
        }

        .pw-wrapper {
            position: relative;
        }

        .pw-toggle-btn {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748B;
            padding: 0.25rem 0.45rem;
            border-radius: 0.4rem;
            transition: color 0.15s ease;
        }

        .pw-toggle-btn:hover {
            color: #0F172A;
        }

        .btn-honda-login {
            background: linear-gradient(135deg, #D90000 0%, #AD0000 100%);
            border: none;
            color: #FFFFFF;
            border-radius: 0.65rem;
            padding: 0.68rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(204, 0, 0, 0.24);
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }

        .btn-honda-login:hover, .btn-honda-login:focus {
            background: linear-gradient(135deg, #C00000 0%, #8E0000 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(204, 0, 0, 0.30);
        }

        .form-check-input:checked {
            background-color: var(--honda-red);
            border-color: var(--honda-red);
        }

        /* Toast Styles */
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
        .honda-toast-body { flex: 1; min-width: 0; }
        .honda-toast-title { font-weight: 700; font-size: 0.84rem; line-height: 1.2; }
        .honda-toast-msg { font-size: 0.76rem; color: #64748B; margin-top: 0.15rem; }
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
    </style>
</head>
<body>
    <x-flash-toasts />

    <div class="login-card">
        <div class="login-top-accent"></div>

        <div class="login-body">
            <!-- Brand Header -->
            <div class="text-center mb-4">
                <img src="{{ asset('images/honda-logo.png') }}" alt="Honda Logo" class="mb-2" style="height: 44px; object-fit: contain;">
                <h1 class="h5 fw-bold mb-0 text-dark">Fateh Jang <span style="color: #CC0000;">Honda</span></h1>
                <p class="text-muted mb-0" style="font-size: 0.76rem;">Authorized 3S Showroom Portal</p>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login.attempt') }}" method="POST" id="loginForm">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.78rem;">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control input-modern @error('email') is-invalid @enderror"
                        placeholder="admin@fatehjanghonda.pk"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-secondary mb-1" style="font-size: 0.78rem;">Password</label>
                    <div class="pw-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control input-modern pe-5 @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            required
                        >
                        <button class="pw-toggle-btn" type="button" id="toggleLoginPw" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                        <label class="form-check-label text-muted" for="remember" style="font-size: 0.78rem;">
                            Keep me signed in
                        </label>
                    </div>
                    <span class="text-muted" style="font-size: 0.74rem;"><i class="bi bi-shield-check text-success me-1"></i>Secure</span>
                </div>

                <button type="submit" class="btn btn-honda-login w-100" id="loginSubmitBtn">
                    <span class="btn-label"><i class="bi bi-box-arrow-in-right me-1"></i> Sign In</span>
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <small class="text-muted" style="font-size: 0.72rem;">&copy; {{ date('Y') }} Fateh Jang Honda &bull; Kohat Road, Fateh Jang, Attock</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.getElementById('toggleLoginPw')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });

        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('loginSubmitBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in...';
            }
        });
    </script>
</body>
</html>
