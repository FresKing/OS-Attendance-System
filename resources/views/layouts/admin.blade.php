<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1526">
    <title>@yield('title', 'Administrator') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="sidebar" id="sidebar" aria-label="Navigasi administrator">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <span class="brand-mark" aria-hidden="true">OS</span>
                <span>
                    <span class="brand-name d-block">OS Attendance</span>
                    <span class="brand-sub">Outsourcing Workforce</span>
                </span>
            </a>

            <div class="sidebar-label">Menu utama</div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i> Dashboard
                </a>
                <a href="{{ route('admin.sites.index') }}" class="sidebar-link {{ request()->routeIs('admin.sites.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i> Data Site
                </a>
                <a href="{{ route('admin.employees.index') }}" class="sidebar-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                    <i class="bi bi-people" aria-hidden="true"></i> Data Karyawan
                </a>
                <a href="{{ route('admin.attendances.index') }}" class="sidebar-link {{ request()->routeIs('admin.attendances.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-data" aria-hidden="true"></i> Riwayat Absensi
                </a>
            </nav>

            <div class="sidebar-label">Akses cepat</div>
            <nav class="sidebar-nav">
                <a href="{{ route('attendance.index') }}" target="_blank" rel="noopener" class="sidebar-link">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Halaman Absensi
                </a>
            </nav>

            <div class="sidebar-foot">
                <div class="sidebar-user">
                    <span class="avatar avatar-navy" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                    <span class="min-w-0">
                        <span class="sidebar-user-name d-block text-truncate">{{ auth()->user()->name ?? 'Administrator' }}</span>
                        <span class="sidebar-user-role">Administrator</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-foot-link">
                        <i class="bi bi-box-arrow-left" aria-hidden="true"></i> Keluar dari sistem
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebar-backdrop" data-sidebar-close></div>

        <div class="admin-main">
            <header class="topbar">
                <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Buka menu navigasi" aria-controls="sidebar" aria-expanded="false">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>

                <div class="topbar-titles">
                    <div class="topbar-eyebrow">@yield('page-eyebrow', 'Administrator')</div>
                    <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    <span class="topbar-date">
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        {{ today()->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="topbar-divider" aria-hidden="true"></span>
                    <div class="topbar-user">
                        <span class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <div class="topbar-user-text">
                            <div class="topbar-user-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                            <div class="topbar-user-role">Administrator</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
