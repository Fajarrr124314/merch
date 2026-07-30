<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - MerchControl</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        /* Force mobile layout to be perfectly fit with zero horizontal scroll or shift */
        @media (max-width: 768px) {
            html, body {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .dashboard-container {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
                display: flex !important;
                flex-direction: column !important;
            }
            .sidebar {
                display: none !important;
            }
            .sidebar.open {
                display: flex !important;
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 280px !important;
                height: 100vh !important;
                z-index: 2000 !important;
            }
            .main-content {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow-x: hidden !important;
            }
            .top-navbar {
                padding: 0.75rem 1rem !important;
                flex-wrap: wrap !important;
                gap: 0.5rem !important;
                height: auto !important;
            }
            .navbar-title h1 {
                font-size: 1.1rem !important;
            }
            .chart-container, [class*="chart-container"] {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: auto !important;
            }
            img, .uploaded-preview-img, .guideline-showcase img {
                max-width: 100% !important;
            }
            .content-body {
                padding: 1rem !important;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.75rem !important;
            }
        }
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr !important;
            }
            .navbar-title h1 {
                font-size: 1rem !important;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-top">
                <div class="sidebar-brand">
                    <div class="brand-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <h2>MerchControl</h2>
                </div>

                <nav>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('dashboard') }}" class="sidebar-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('schedules.index') }}" class="sidebar-link {{ Request::routeIs('schedules.*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20">
                                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v2h-5zm0 3h5v2h-5z"/>
                                </svg>
                                Jadwal Display
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('checklists.index') }}" class="sidebar-link {{ Request::routeIs('checklists.*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20">
                                    <path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/>
                                </svg>
                                Checklist VM
                            </a>
                        </li>
                        
                        @if(Auth::user()->isAdmin())
                        <li>
                            <a href="{{ route('themes.index') }}" class="sidebar-link {{ Request::routeIs('themes.*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20">
                                    <path d="M12 3c-4.97 0-9 4.03-9 9 0 2.12.74 4.07 1.97 5.61L4.35 19.4c-.39.39-.39 1.02 0 1.41.39.39 1.02.39 1.41 0l1.9-1.9C9.22 19.58 10.57 20 12 20c4.97 0 9-4.03 9-9s-4.03-9-9-9zm0 15c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm-2.5-7c.83 0 1.5-.67 1.5-1.5S10.33 8 9.5 8 8 8.67 8 9.5 8.67 11 9.5 11zm5 0c.83 0 1.5-.67 1.5-1.5S15.33 8 14.5 8s-1.5.67-1.5 1.5.67 1.5 1.5 1.5zm-5 4h5c.55 0 1-.45 1-1s-.45-1-1-1h-5c-.55 0-1 .45-1 1s.45 1 1 1z"/>
                                </svg>
                                Kelola Tema Toko
                            </a>
                        </li>
                        @endif
                    </ul>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="user-profile-summary">
                    <div class="avatar-initial">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="profile-info">
                        <div class="profile-name" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</div>
                        <div class="profile-role">
                            {{ Auth::user()->isAdmin() ? 'Admin Pusat' : Auth::user()->store_name }}
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout" style="width: 100%; border: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" style="margin-right: 8px;">
                            <path d="M10.09 15.59L11.5 17l5-5-5-5-1.41 1.41L12.67 11H3v2h9.67l-2.58 2.59zM19 3H5c-1.11 0-2 .9-2 2v4h2V5h14v14H5v-4H3v4c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
                        </svg>
                        Keluar Akun
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="main-content">
            <div class="top-navbar">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <!-- Minimalist 2-line Hamburger (unequal length) -->
                    <button class="mobile-menu-toggle" onclick="toggleMobileSidebar()" aria-label="Toggle Menu">
                        <span></span>
                        <span></span>
                    </button>
                    <div class="navbar-title">
                        <h1>@yield('header_title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="navbar-actions">
                    <span class="badge-store">
                        {{ Auth::user()->isAdmin() ? 'Pusat VM' : Auth::user()->store_name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline-flex;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" style="font-size: 0.75rem; padding: 0.35rem 0.75rem; border-radius: var(--radius-sm); display: inline-flex; align-items: center; gap: 4px; border: none; cursor: pointer; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" fill="currentColor">
                                <path d="M10.09 15.59L11.5 17l5-5-5-5-1.41 1.41L12.67 11H3v2h9.67l-2.58 2.59zM19 3H5c-1.11 0-2 .9-2 2v4h2V5h14v14H5v-4H3v4c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <div class="content-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Sidebar Backdrop for Mobile Overlay -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleMobileSidebar()"></div>
    
    <script>
        function toggleMobileSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('active');
        }
    </script>
    
    @yield('scripts')
</body>
</html>
