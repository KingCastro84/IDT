<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#010f1f">
    <title>@yield('title', 'Admin - IDReady')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    <div class="brand-mark">
                        <div class="brand-mark-icon">
                            <svg viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:32px;height:32px;">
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
                                        <stop offset="0%" style="stop-color:#0ea5e9"/>
                                        <stop offset="100%" style="stop-color:#14b8a6"/>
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
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.records*') ? 'active' : '' }}" href="{{ route('admin.records') }}">
                            <i class="bi bi-database me-2"></i>Records
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.records.create') ? 'active' : '' }}" href="{{ route('admin.records.create') }}">
                            <i class="bi bi-plus-circle me-2"></i>New Record
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.seed*') ? 'active' : '' }}" href="{{ route('admin.seed') }}">
                            <i class="bi bi-database-add me-2"></i>Data Seeder
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="bi bi-box-arrow-up-right me-2"></i>View Site
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-danger bg-transparent border-0 w-100 text-start">
                                <i class="bi bi-box-arrow-left me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-topbar">
                <button class="btn btn-sm btn-outline-primary d-lg-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="text-muted small">
                        <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        <span class="badge bg-{{ auth()->user()->isSuperAdmin() ? 'danger' : (auth()->user()->isAdmin() ? 'warning' : 'info') }} ms-1">{{ auth()->user()->role }}</span>
                    </span>
                </div>
            </header>
            <div class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/admin.js"></script>
    @stack('scripts')
</body>
</html>
