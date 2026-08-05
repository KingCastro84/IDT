<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#060a13">
    <title>@yield('title', 'Admin - IDReady')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    @stack('styles')
</head>
<body>
    <div class="page-progress"></div>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    <div class="brand-mark">
                        <div class="brand-mark-icon">
                            <svg viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:34px;height:34px;">
                                <rect x="64" y="112" width="384" height="288" rx="32" fill="none" stroke="url(#adminBrandGrad)" stroke-width="10"/>
                                <rect x="96" y="160" width="56" height="40" rx="6" fill="none" stroke="url(#adminBrandGrad)" stroke-width="3" opacity="0.4"/>
                                <rect x="172" y="164" width="200" height="10" rx="5" fill="url(#adminBrandGrad)" opacity="0.4"/>
                                <rect x="172" y="184" width="140" height="10" rx="5" fill="url(#adminBrandGrad)" opacity="0.2"/>
                                <circle cx="136" cy="288" r="40" fill="none" stroke="url(#adminBrandGrad)" stroke-width="4" opacity="0.3"/>
                                <rect x="196" y="264" width="180" height="8" rx="4" fill="url(#adminBrandGrad)" opacity="0.3"/>
                                <rect x="196" y="284" width="120" height="8" rx="4" fill="url(#adminBrandGrad)" opacity="0.2"/>
                                <rect x="196" y="304" width="160" height="8" rx="4" fill="url(#adminBrandGrad)" opacity="0.15"/>
                                <path d="M232 280 L264 316 L336 240" fill="none" stroke="url(#adminBrandGrad)" stroke-width="24" stroke-linecap="round" stroke-linejoin="round"/>
                                <defs>
                                    <linearGradient id="adminBrandGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#22d3ee"/>
                                        <stop offset="100%" style="stop-color:#818cf8"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        <div>
                            <span class="brand-mark-text">IDReady</span>
                            <small class="brand-mark-sub d-block">Admin Panel</small>
                        </div>
                    </div>
                </a>
            </div>
            <nav class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.records*') && !request()->routeIs('admin.records.create') ? 'active' : '' }}" href="{{ route('admin.records') }}">
                            <i class="bi bi-database"></i>Records
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.records.create') ? 'active' : '' }}" href="{{ route('admin.records.create') }}">
                            <i class="bi bi-plus-circle"></i>New Record
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.seed*') ? 'active' : '' }}" href="{{ route('admin.seed') }}">
                            <i class="bi bi-database-add"></i>Data Seeder
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-gear"></i>Profile
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="bi bi-box-arrow-up-right"></i>View Site
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-danger bg-transparent border-0 w-100 text-start">
                                <i class="bi bi-box-arrow-left"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-status">
                <div class="status-row">
                    <span><i class="bi bi-activity me-1"></i>SYSTEM</span>
                    <span class="status-value"><span class="status-dot live" style="width:6px;height:6px;"></span> ONLINE</span>
                </div>
                <div class="status-row mt-1">
                    <span><i class="bi bi-cpu me-1"></i>NODE</span>
                    <span class="status-value">IDR-01</span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="topbar-title">Command Center</div>
                        <div class="topbar-breadcrumb"><i class="bi bi-shield-lock-fill me-1"></i>IDREADY · {{ now()->format('d M Y') }}</div>
                    </div>
                </div>
                <div class="admin-user-chip">
                    <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="chip-name">{{ auth()->user()->name }}</span>
                    <span class="badge bg-{{ auth()->user()->isSuperAdmin() ? 'danger' : (auth()->user()->isAdmin() ? 'warning' : 'info') }}">{{ auth()->user()->role }}</span>
                </div>
            </header>
            <div class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/admin.js"></script>
    <script>
        (function () {
            'use strict';
            function ready(fn) {
                if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
            }
            ready(function () {
                var blocks = document.querySelectorAll('.admin-card, .seeder-module, .profile-module, .seeder-stat, .data-table-wrapper, .stat-card');
                blocks.forEach(function (el, i) {
                    el.classList.add('reveal');
                    el.style.transitionDelay = (Math.min(i, 8) * 55) + 'ms';
                });

                var revealEls = document.querySelectorAll('.reveal');
                if ('IntersectionObserver' in window && revealEls.length) {
                    var io = new IntersectionObserver(function (entries) {
                        entries.forEach(function (e) {
                            if (e.isIntersecting) {
                                e.target.classList.add('in');
                                io.unobserve(e.target);
                            }
                        });
                    }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });
                    revealEls.forEach(function (el) { io.observe(el); });
                } else {
                    revealEls.forEach(function (el) { el.classList.add('in'); });
                }

                function animateCount(el) {
                    var target = parseInt(el.getAttribute('data-count'), 10);
                    if (isNaN(target)) return;
                    var dur = 850, start = null;
                    function step(ts) {
                        if (!start) start = ts;
                        var p = Math.min((ts - start) / dur, 1);
                        var eased = 1 - Math.pow(1 - p, 3);
                        el.textContent = Math.round(target * eased);
                        if (p < 1) { requestAnimationFrame(step); } else { el.textContent = target; }
                    }
                    requestAnimationFrame(step);
                }

                var counters = document.querySelectorAll('[data-count]');
                if ('IntersectionObserver' in window && counters.length) {
                    var co = new IntersectionObserver(function (entries) {
                        entries.forEach(function (e) {
                            if (e.isIntersecting) {
                                animateCount(e.target);
                                co.unobserve(e.target);
                            }
                        });
                    }, { threshold: 0.4 });
                    counters.forEach(function (c) { co.observe(c); });
                } else {
                    counters.forEach(animateCount);
                }

                setTimeout(function () {
                    blocks.forEach(function (el) { el.style.transitionDelay = ''; });
                }, 1300);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
