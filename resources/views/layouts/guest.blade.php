<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#010f1f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Login - IDReady')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    @stack('styles')
</head>
<body class="admin-login-page">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        <div class="brand-mark justify-content-center">
                            <div class="brand-mark-icon">
                                <svg viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:48px;height:48px;">
                                    <rect x="64" y="112" width="384" height="288" rx="32" fill="none" stroke="url(#guestBrandGrad)" stroke-width="10"/>
                                    <rect x="96" y="160" width="56" height="40" rx="6" fill="none" stroke="url(#guestBrandGrad)" stroke-width="3" opacity="0.4"/>
                                    <rect x="172" y="164" width="200" height="10" rx="5" fill="url(#guestBrandGrad)" opacity="0.4"/>
                                    <rect x="172" y="184" width="140" height="10" rx="5" fill="url(#guestBrandGrad)" opacity="0.2"/>
                                    <circle cx="136" cy="288" r="40" fill="none" stroke="url(#guestBrandGrad)" stroke-width="4" opacity="0.3"/>
                                    <rect x="196" y="264" width="180" height="8" rx="4" fill="url(#guestBrandGrad)" opacity="0.3"/>
                                    <rect x="196" y="284" width="120" height="8" rx="4" fill="url(#guestBrandGrad)" opacity="0.2"/>
                                    <rect x="196" y="304" width="160" height="8" rx="4" fill="url(#guestBrandGrad)" opacity="0.15"/>
                                    <path d="M232 280 L264 316 L336 240" fill="none" stroke="url(#guestBrandGrad)" stroke-width="24" stroke-linecap="round" stroke-linejoin="round"/>
                                    <defs>
                                        <linearGradient id="guestBrandGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" style="stop-color:#0ea5e9"/>
                                            <stop offset="100%" style="stop-color:#14b8a6"/>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                            <div>
                                <span class="brand-mark-text" style="font-size:1.4rem;">IDReady</span>
                                <small class="brand-mark-sub d-block">Admin Login</small>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="status-card">
                    <div class="status-card-body">
                        {{ $slot }}
                    </div>
                </div>

                <p class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-muted small text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Back to Home
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
