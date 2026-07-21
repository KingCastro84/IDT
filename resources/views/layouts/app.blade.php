<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="IDReady - Check your Kenyan National ID card status online. Find out if your ID is ready for collection without visiting a registration center.">
    <meta name="theme-color" content="#010f1f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/assets/images/icons/icon-192.png">
    <title>@yield('title', 'IDReady - Kenya National ID Status Checker')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

    <!-- Header & Navigation -->
    <header class="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <div class="brand-mark">
                        <div class="brand-mark-icon">
                            <svg viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="64" y="112" width="384" height="288" rx="32" fill="none" stroke="url(#brandGradLayout)" stroke-width="10"/>
                                <rect x="96" y="160" width="56" height="40" rx="6" fill="none" stroke="url(#brandGradLayout)" stroke-width="3" opacity="0.4"/>
                                <rect x="172" y="164" width="200" height="10" rx="5" fill="url(#brandGradLayout)" opacity="0.4"/>
                                <rect x="172" y="184" width="140" height="10" rx="5" fill="url(#brandGradLayout)" opacity="0.2"/>
                                <circle cx="136" cy="288" r="40" fill="none" stroke="url(#brandGradLayout)" stroke-width="4" opacity="0.3"/>
                                <rect x="196" y="264" width="180" height="8" rx="4" fill="url(#brandGradLayout)" opacity="0.3"/>
                                <rect x="196" y="284" width="120" height="8" rx="4" fill="url(#brandGradLayout)" opacity="0.2"/>
                                <rect x="196" y="304" width="160" height="8" rx="4" fill="url(#brandGradLayout)" opacity="0.15"/>
                                <path d="M232 280 L264 316 L336 240" fill="none" stroke="url(#brandGradLayout)" stroke-width="24" stroke-linecap="round" stroke-linejoin="round" filter="url(#brandGlowLayout)"/>
                                <defs>
                                    <linearGradient id="brandGradLayout" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#0ea5e9"/>
                                        <stop offset="100%" style="stop-color:#14b8a6"/>
                                    </linearGradient>
                                    <filter id="brandGlowLayout">
                                        <feGaussianBlur stdDeviation="4" result="blur"/>
                                        <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                                    </filter>
                                </defs>
                            </svg>
                        </div>
                        <div>
                            <span class="brand-mark-text">IDReady</span>
                            <small class="brand-mark-sub d-block">National ID Status</small>
                        </div>
                    </div>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <!-- Navigation Slideshow -->
                    <div class="nav-slideshow ms-auto" id="navSlideshow">
                        <div class="nav-slide-track" id="navSlideTrack">
                            <a class="nav-slide @if(Route::currentRouteNamed('home')) active @endif" href="{{ route('home') }}" data-index="0" data-route="home">
                                <span class="nav-slide-num">01</span>
                                <span class="nav-slide-label">Home</span>
                                <span class="nav-slide-arrow"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                            <a class="nav-slide @if(Route::currentRouteNamed('status')) active @endif" href="{{ route('status') }}" data-index="1" data-route="status">
                                <span class="nav-slide-num">02</span>
                                <span class="nav-slide-label">Check Status</span>
                                <span class="nav-slide-arrow"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                            <a class="nav-slide @if(Route::currentRouteNamed('about')) active @endif" href="{{ route('about') }}" data-index="2" data-route="about">
                                <span class="nav-slide-num">03</span>
                                <span class="nav-slide-label">About</span>
                                <span class="nav-slide-arrow"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                            <a class="nav-slide @if(Route::currentRouteNamed('contact')) active @endif" href="{{ route('contact') }}" data-index="3" data-route="contact">
                                <span class="nav-slide-num">04</span>
                                <span class="nav-slide-label">Contact</span>
                                <span class="nav-slide-arrow"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                            <a class="nav-slide @if(Route::currentRouteNamed('privacy')) active @endif" href="{{ route('privacy') }}" data-index="4" data-route="privacy">
                                <span class="nav-slide-num">05</span>
                                <span class="nav-slide-label">Privacy</span>
                                <span class="nav-slide-arrow"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                        </div>
                        <div class="nav-slide-indicators" id="navSlideIndicators">
                            <span class="nav-slide-dot active" data-index="0"></span>
                            <span class="nav-slide-dot" data-index="1"></span>
                            <span class="nav-slide-dot" data-index="2"></span>
                            <span class="nav-slide-dot" data-index="3"></span>
                            <span class="nav-slide-dot" data-index="4"></span>
                        </div>
                        <div class="nav-slide-id">
                            <span class="mono" id="navSlideSector">SEC-NAV</span>
                            <span class="status-dot live" style="width:4px;height:4px;"></span>
                        </div>
                    </div>

                    <!-- Fallback standard nav for mobile -->
                    <ul class="navbar-nav ms-auto d-lg-none">
                        <li class="nav-item"><a class="nav-link @if(Route::currentRouteNamed('home')) active @endif" href="{{ route('home') }}"><span class="nav-indicator"></span>Home</a></li>
                        <li class="nav-item"><a class="nav-link @if(Route::currentRouteNamed('status')) active @endif" href="{{ route('status') }}"><span class="nav-indicator"></span>Check Status</a></li>
                        <li class="nav-item"><a class="nav-link @if(Route::currentRouteNamed('about')) active @endif" href="{{ route('about') }}"><span class="nav-indicator"></span>About</a></li>
                        <li class="nav-item"><a class="nav-link @if(Route::currentRouteNamed('contact')) active @endif" href="{{ route('contact') }}"><span class="nav-indicator"></span>Contact</a></li>
                        <li class="nav-item"><a class="nav-link @if(Route::currentRouteNamed('privacy')) active @endif" href="{{ route('privacy') }}"><span class="nav-indicator"></span>Privacy</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    @yield('content')

    <!-- Scroll to Top -->
    <button class="scroll-top" title="Back to top">
        <i class="bi bi-chevron-up"></i>
    </button>

    <!-- ============================================================
         COMMAND SECTOR DIRECTORY — Node-Based Navigation Hub
         ============================================================ -->
    <section class="sector-directory">

        <div class="container">

            <!-- Directory Header -->
            <div class="sector-masthead">
                <div class="sector-masthead-left">
                    <span class="sector-masthead-icon"><i class="bi bi-diagram-3"></i></span>
                    <div>
                        <h3 class="sector-masthead-title">Command Sector Directory</h3>
                        <p class="sector-masthead-sub">System navigation · node-based interface</p>
                    </div>
                </div>
                <div class="sector-masthead-right">
                    <span class="sector-masthead-tag">SEC-DIR-0.1</span>
                    <span class="status-dot live"></span>
                </div>
            </div>

            <!-- Sector Grid -->
            <div class="sector-grid">

                <!-- Citizen Services Sector -->
                <div class="sector-group">
                    <div class="sector-group-header">
                        <i class="bi bi-people"></i>
                        <span>Citizen Services Sector</span>
                        <span class="sector-group-tag">SVC-CORE</span>
                    </div>
                    <div class="row g-3">

                        <div class="col-md-4">
                            <a href="{{ route('home') }}" class="sector-card">
                                <span class="sector-glow-bar" style="background:var(--cyan);box-shadow:0 0 12px var(--cyan-glow);"></span>
                                <div class="sector-card-top">
                                    <span class="sector-icon"><i class="bi bi-house-fill"></i></span>
                                    <span class="sector-live"><span class="status-dot live"></span> Live</span>
                                </div>
                                <h4 class="sector-title">Home</h4>
                                <p class="sector-desc">Primary system gateway · real-time status overview and mission-critical alerts</p>
                                <span class="sector-action">Enter Sector <i class="bi bi-chevron-right"></i></span>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('status') }}" class="sector-card">
                                <span class="sector-glow-bar" style="background:var(--teal);box-shadow:0 0 12px var(--teal-glow);"></span>
                                <div class="sector-card-top">
                                    <span class="sector-icon"><i class="bi bi-identification-card"></i></span>
                                    <span class="sector-live"><span class="status-dot live"></span> Live</span>
                                </div>
                                <h4 class="sector-title">Status Verification</h4>
                                <p class="sector-desc">National ID lookup · real-time application status across distributed nodes</p>
                                <span class="sector-action">Query Database <i class="bi bi-chevron-right"></i></span>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('about') }}" class="sector-card">
                                <span class="sector-glow-bar" style="background:var(--purple);box-shadow:0 0 12px var(--purple-glow);"></span>
                                <div class="sector-card-top">
                                    <span class="sector-icon"><i class="bi bi-shield-check"></i></span>
                                    <span class="sector-live"><span class="status-dot live"></span> Live</span>
                                </div>
                                <h4 class="sector-title">Mission Overview</h4>
                                <p class="sector-desc">Archival governance data · system architecture, security protocols, and service mandate</p>
                                <span class="sector-action">View Briefing <i class="bi bi-chevron-right"></i></span>
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Administrative Terminal Sector -->
                <div class="sector-group">
                    <div class="sector-group-header">
                        <i class="bi bi-terminal"></i>
                        <span>Administrative Terminal Sector</span>
                        <span class="sector-group-tag">SEC-OMNI-09</span>
                    </div>
                    <div class="row g-3">

                        <div class="col-md-4">
                            <a href="{{ route('contact') }}" class="sector-card sector-card-admin">
                                <span class="sector-glow-bar" style="background:var(--amber);box-shadow:0 0 12px rgba(245,158,11,0.2);"></span>
                                <div class="sector-card-top">
                                    <span class="sector-icon"><i class="bi bi-envelope-paper"></i></span>
                                    <span class="sector-live"><span class="status-dot live"></span> Live</span>
                                </div>
                                <h4 class="sector-title">
                                    Signal Relay
                                    <span class="sector-chevron"><i class="bi bi-chevron-right"></i></span>
                                </h4>
                                <p class="sector-desc">Encrypted comms channel · submit service inquiries to command</p>
                                <span class="sector-tag">SEC-OMNI-09<span class="sector-tag-divider">|</span>CT-01</span>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('privacy') }}" class="sector-card sector-card-admin">
                                <span class="sector-glow-bar" style="background:var(--teal);box-shadow:0 0 12px var(--teal-glow);"></span>
                                <div class="sector-card-top">
                                    <span class="sector-icon"><i class="bi bi-lock-fill"></i></span>
                                    <span class="sector-live"><span class="status-dot live"></span> Live</span>
                                </div>
                                <h4 class="sector-title">
                                    Data Governance
                                    <span class="sector-chevron"><i class="bi bi-chevron-right"></i></span>
                                </h4>
                                <p class="sector-desc">Classification protocols · data handling and encryption standards</p>
                                <span class="sector-tag">SEC-OMNI-09<span class="sector-tag-divider">|</span>DG-02</span>
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('login') }}" class="sector-card sector-card-admin">
                                <span class="sector-glow-bar" style="background:var(--rose);box-shadow:0 0 12px rgba(239,68,68,0.2);"></span>
                                <div class="sector-card-top">
                                    <span class="sector-icon"><i class="bi bi-key-fill"></i></span>
                                    <span class="sector-live"><span class="status-dot warn"></span> Restricted</span>
                                </div>
                                <h4 class="sector-title">
                                    Command Terminal
                                    <span class="sector-chevron"><i class="bi bi-chevron-right"></i></span>
                                </h4>
                                <p class="sector-desc">Authenticated admin interface · operator and supervisor access only</p>
                                <span class="sector-tag">SEC-OMNI-09<span class="sector-tag-divider">|</span>AD-00</span>
                            </a>
                        </div>

                    </div>
                </div>

            </div>

            <!-- System Health Telemetry Footer -->
            <div class="system-health">
                <div class="system-health-header">
                    <div class="system-health-header-left">
                        <i class="bi bi-activity"></i>
                        <span>System Health &amp; Network Telemetry</span>
                    </div>
                    <span class="system-health-stamp">
                        <span class="status-dot live"></span>
                        <span class="mono">LIVE · AES-256</span>
                    </span>
                </div>
                <div class="system-health-metrics">
                    <div class="system-health-metric">
                        <span class="system-health-metric-icon"><i class="bi bi-cpu"></i></span>
                        <div class="system-health-metric-info">
                            <span class="system-health-metric-value mono" id="healthNodes">6</span>
                            <span class="system-health-metric-label">Active Nodes</span>
                        </div>
                    </div>
                    <div class="system-health-metric">
                        <span class="system-health-metric-icon"><i class="bi bi-speedometer2"></i></span>
                        <div class="system-health-metric-info">
                            <span class="system-health-metric-value mono" id="healthLatency">12<span style="font-size:0.5rem;">ms</span></span>
                            <span class="system-health-metric-label">Avg Latency</span>
                        </div>
                        <div class="waveform">
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                        </div>
                    </div>
                    <div class="system-health-metric">
                        <span class="system-health-metric-icon"><i class="bi bi-shield-shaded"></i></span>
                        <div class="system-health-metric-info">
                            <span class="system-health-metric-value mono" id="healthSync">99.997<span style="font-size:0.5rem;">%</span></span>
                            <span class="system-health-metric-label">Sync Stability</span>
                        </div>
                    </div>
                </div>
                <div class="system-health-footer">
                    <span class="mono" id="healthTimestamp">{{ now()->format('Y-m-d H:i:s') }} UTC</span>
                    <span class="system-health-footer-status">
                        <span class="status-dot live"></span>
                        All systems operational
                    </span>
                </div>
            </div>

            <!-- Copyright -->
            <div class="sector-copyright">
                <p>&copy; 2026 IDReady. All rights reserved. An official e-Government service.</p>
                <p class="mono">ENC: AES-256 · Node: @php echo gethostname(); @endphp · Proto: 1.0.0</p>
            </div>

        </div>
    </section>

    <!-- Install Prompt (PWA) -->
    <div id="installPrompt" class="install-prompt" style="display:none;">
        <div class="install-prompt-content">
            <i class="bi bi-download fs-2 text-primary"></i>
            <p class="mb-2">Install <strong>IDReady</strong> for quick access</p>
            <div class="d-flex gap-2">
                <button id="installBtn" class="btn btn-primary btn-sm">Install</button>
                <button id="dismissBtn" class="btn btn-outline-secondary btn-sm">Not now</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/main.js"></script>
    @stack('scripts')
</body>
</html>
