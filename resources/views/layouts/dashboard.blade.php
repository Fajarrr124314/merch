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
                height: auto !important;
                min-height: 100vh !important;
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
                bottom: 0 !important;
                width: 280px !important;
                max-width: 82vw !important;
                height: 100vh !important;
                height: 100dvh !important;
                z-index: 2000 !important;
                box-shadow: 4px 0 25px rgba(0, 0, 0, 0.3) !important;
                overflow-y: auto !important;
            }
            .main-content {
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0 !important;
                height: auto !important;
                min-height: 100vh !important;
                margin: 0 !important;
                padding-top: 58px !important; /* Prevents content jump under fixed navbar */
                overflow: visible !important;
            }
            .top-navbar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                padding: 0.65rem 1rem !important;
                flex-wrap: wrap !important;
                gap: 0.5rem !important;
                height: auto !important;
                z-index: 1000 !important;
                background-color: var(--bg-card, #ffffff) !important;
                border-bottom: 1px solid var(--border-color) !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06) !important;
                backdrop-filter: blur(8px) !important;
                -webkit-backdrop-filter: blur(8px) !important;
            }
            body.dark-mode .top-navbar {
                background-color: rgba(19, 31, 55, 0.95) !important;
                border-bottom-color: #263859 !important;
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
                overflow: visible !important;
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

        /* Sidebar Submenu & Accordion Toggle Styling */
        .sidebar-chevron {
            margin-left: auto !important;
            flex-shrink: 0 !important;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
            opacity: 0.7;
        }
        .sidebar-item-has-submenu.open .sidebar-chevron {
            transform: rotate(90deg) !important;
            opacity: 1;
        }
        .sidebar-submenu {
            list-style: none !important;
            padding-left: 0.5rem !important;
            margin: 0 0 0 1.25rem !important;
            display: none !important;
            flex-direction: column !important;
            gap: 0.25rem !important;
            border-left: 2px solid rgba(255, 255, 255, 0.15) !important;
            transition: all 0.3s ease !important;
        }
        .sidebar-item-has-submenu.open .sidebar-submenu {
            display: flex !important;
            margin-top: 0.35rem !important;
            margin-bottom: 0.5rem !important;
        }
        .sidebar-sublink {
            display: flex !important;
            align-items: center !important;
            gap: 0.55rem !important;
            padding: 0.45rem 0.75rem !important;
            border-radius: 6px !important;
            color: rgba(255, 255, 255, 0.75) !important;
            font-size: 0.85rem !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .sidebar-sublink:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.1) !important;
            padding-left: 0.95rem !important;
        }
        .sidebar-sublink.active {
            color: #38bdf8 !important;
            background-color: rgba(56, 189, 248, 0.18) !important;
            font-weight: 700 !important;
            padding-left: 0.95rem !important;
        }
        .sidebar-sublink-icon {
            font-size: 0.9rem !important;
            line-height: 1 !important;
            flex-shrink: 0 !important;
        }

        /* Collapsed Sidebar Mini Mode Styling (Desktop Only) */
        @media (min-width: 769px) {
            .sidebar.collapsed .sidebar-chevron {
                display: none !important;
            }
            .sidebar.collapsed .sidebar-sublink-text {
                display: none !important;
            }
            .sidebar.collapsed .sidebar-submenu {
                margin-left: 0 !important;
                padding-left: 0 !important;
                border-left: none !important;
                gap: 0.35rem !important;
            }
            .sidebar.collapsed .sidebar-sublink {
                justify-content: center !important;
                padding: 0.6rem 0 !important;
                border-radius: 8px !important;
            }
            .sidebar.collapsed .sidebar-sublink:hover,
            .sidebar.collapsed .sidebar-sublink.active {
                padding-left: 0 !important;
            }
        }

        /* Modal Overlay Styling for Dashboard */
        .region-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(6px);
            z-index: 999999;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .region-modal-card {
            background: #ffffff;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            animation: modalFadeIn 0.25s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(15px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (min-width: 769px) {
            .sidebar.collapsed .sidebar-sublink-icon {
                margin: 0 !important;
                width: 18px !important;
                height: 18px !important;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-top">
                <div class="sidebar-brand" style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div class="brand-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <h2 class="sidebar-brand-text">MerchControl</h2>
                    </div>
                    <!-- Desktop Collapse Toggle Button -->
                    <button class="desktop-sidebar-toggle" onclick="toggleDesktopSidebar()" title="Sembunyikan / Tampilkan Sidebar" aria-label="Toggle Sidebar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-toggle-icon">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                </div>

                <nav>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('dashboard') }}" class="sidebar-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                <span class="sidebar-link-text">Dashboard</span>
                            </a>
                        </li>
                        
                        @if(Auth::user()->isAdmin())
                        <li>
                            <a href="{{ route('themes.index') }}" class="sidebar-link {{ Request::routeIs('themes.*') ? 'active' : '' }}" title="Kelola Tema Toko">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="13.5" cy="6.5" r=".5"></circle>
                                    <circle cx="17.5" cy="10.5" r=".5"></circle>
                                    <circle cx="8.5" cy="7.5" r=".5"></circle>
                                    <circle cx="6.5" cy="12.5" r=".5"></circle>
                                    <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.92 0 1.7-.74 1.7-1.67 0-.43-.17-.83-.44-1.13-.27-.3-.44-.7-.44-1.13 0-.93.75-1.67 1.68-1.67h1.83c3.04 0 5.5-2.46 5.5-5.5 0-5.5-4.5-10-10-10z"></path>
                                </svg>
                                <span class="sidebar-link-text">Kelola Tema Toko</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('regions.index') }}" class="sidebar-link {{ Request::routeIs('regions.*') ? 'active' : '' }}" title="Kelola Wilayah Region">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                    <polyline points="2 17 12 22 22 17"></polyline>
                                    <polyline points="2 12 12 17 22 12"></polyline>
                                </svg>
                                <span class="sidebar-link-text">Kelola Wilayah Region</span>
                            </a>
                        </li>
                        @endif

                        <li>
                            <a href="{{ route('schedules.index') }}" class="sidebar-link {{ Request::routeIs('schedules.*') ? 'active' : '' }}" title="Jadwal Display">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span class="sidebar-link-text">Jadwal Display</span>
                            </a>
                        </li>
                        
                        @if(Auth::user()->isRegional())
                        <li>
                            <a href="{{ route('regional-submissions.index') }}" class="sidebar-link {{ Request::routeIs('regional-submissions.*') ? 'active' : '' }}" title="Review Display Region">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span class="sidebar-link-text">Review Display Region</span>
                            </a>
                        </li>
                        @endif

                        @if(Auth::user()->isStaff() || Auth::user()->isManager())
                        <li>
                            <a href="{{ route('display-tema.index') }}" class="sidebar-link {{ Request::routeIs('display-tema.*') ? 'active' : '' }}" title="Display Tema Toko">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span class="sidebar-link-text">Display Tema Toko</span>
                            </a>
                        </li>
                        @endif
                        
                        <li>
                            <a href="{{ route('checklists.index') }}" class="sidebar-link {{ Request::routeIs('checklists.*') ? 'active' : '' }}" title="Checklist Tema VM">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                <span class="sidebar-link-text">Checklist Tema VM</span>
                            </a>
                        </li>

                        <li class="sidebar-item-has-submenu {{ Request::routeIs('standard-checklists.*') ? 'open' : '' }}" id="standardChecklistMenuItem">
                            <a href="javascript:void(0)" onclick="toggleStandardChecklistMenu(event)" class="sidebar-link {{ Request::routeIs('standard-checklists.*') ? 'active' : '' }}" title="Checklist Standart VM">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                                    <polyline points="9 14 11 16 15 11"></polyline>
                                </svg>
                                <span class="sidebar-link-text">Checklist Standart VM</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-chevron">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>
                            
                            <ul class="sidebar-submenu" id="standardChecklistSubmenu">
                                <li>
                                    <a href="{{ route('standard-checklists.index', ['category' => 'supermarket']) }}" class="sidebar-sublink {{ Request::routeIs('standard-checklists.*') && (request('category') == 'supermarket' || !request('category')) ? 'active' : '' }}" title="Supermarket">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-sublink-icon">
                                            <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                        </svg>
                                        <span class="sidebar-sublink-text">Supermarket</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('standard-checklists.index', ['category' => 'public-area']) }}" class="sidebar-sublink {{ Request::routeIs('standard-checklists.*') && request('category') == 'public-area' ? 'active' : '' }}" title="Public Area">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-sublink-icon">
                                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="9" y1="6" x2="9" y2="6.01"></line><line x1="15" y1="6" x2="15" y2="6.01"></line><line x1="9" y1="10" x2="9" y2="10.01"></line><line x1="15" y1="10" x2="15" y2="10.01"></line><line x1="9" y1="14" x2="9" y2="14.01"></line><line x1="15" y1="14" x2="15" y2="14.01"></line><line x1="9" y1="18" x2="9" y2="18.01"></line><line x1="15" y1="18" x2="15" y2="18.01"></line>
                                        </svg>
                                        <span class="sidebar-sublink-text">Public Area</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('standard-checklists.index', ['category' => 'fashion']) }}" class="sidebar-sublink {{ Request::routeIs('standard-checklists.*') && request('category') == 'fashion' ? 'active' : '' }}" title="Fashion">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-sublink-icon">
                                            <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path>
                                        </svg>
                                        <span class="sidebar-sublink-text">Fashion</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('standard-checklists.index', ['category' => 'food-court']) }}" class="sidebar-sublink {{ Request::routeIs('standard-checklists.*') && request('category') == 'food-court' ? 'active' : '' }}" title="Food Court">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-sublink-icon">
                                            <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path><line x1="6" y1="1" x2="6" y2="4"></line><line x1="10" y1="1" x2="10" y2="4"></line><line x1="14" y1="1" x2="14" y2="4"></line>
                                        </svg>
                                        <span class="sidebar-sublink-text">Food Court</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('standard-checklists.index', ['category' => 'identitas-tampak-toko']) }}" class="sidebar-sublink {{ Request::routeIs('standard-checklists.*') && request('category') == 'identitas-tampak-toko' ? 'active' : '' }}" title="Identitas Tampak Toko">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sidebar-sublink-icon">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline>
                                        </svg>
                                        <span class="sidebar-sublink-text">Identitas Tampak Toko</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <li>
                            <a href="{{ route('archives.index') }}" class="sidebar-link {{ Request::routeIs('archives.*') ? 'active' : '' }}" title="Arsip Tema">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="21 8 21 21 3 21 3 8"/>
                                    <rect x="1" y="3" width="22" height="5"/>
                                    <line x1="10" y1="12" x2="14" y2="12"/>
                                </svg>
                                <span class="sidebar-link-text">Arsip Tema</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('props.index') }}" class="sidebar-link {{ Request::routeIs('props.*') ? 'active' : '' }}" title="{{ Auth::user()->isAdmin() ? 'Kelola Props & Fixture' : 'Inventaris Props Toko' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                </svg>
                                <span class="sidebar-link-text">{{ Auth::user()->isAdmin() ? 'Kelola Props Display' : 'Inventaris Props Toko' }}</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('help.index') }}" class="sidebar-link {{ Request::routeIs('help.*') ? 'active' : '' }}" title="Pusat Bantuan & Support">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                                <span class="sidebar-link-text">Pusat Bantuan & Support</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="user-profile-summary" title="{{ Auth::user()->name }}">
                    <div class="avatar-initial">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="profile-info">
                        <div class="profile-name" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</div>
                        <div class="profile-role">
                            @if(Auth::user()->isAdmin())
                                Admin Pusat
                            @elseif(Auth::user()->isRegional())
                                VM Regional ({{ Auth::user()->region->name ?? 'Regional' }})
                            @elseif(Auth::user()->isManager())
                                Manager {{ Auth::user()->store_name }}
                            @else
                                {{ Auth::user()->store_name ?? 'Staf Toko' }}
                            @endif
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout" style="width: 100%; border: none;" title="Keluar Akun">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span class="btn-logout-text">Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="main-content">
            <div class="top-navbar">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <!-- Minimalist 2-line Hamburger (unequal length) -->
                    <button class="mobile-menu-toggle" onclick="toggleMobileSidebar()" aria-label="Toggle Menu">
                        <span></span>
                        <span></span>
                    </button>
                    <!-- Desktop Navbar Expand/Collapse Toggle Button -->
                    <button class="desktop-navbar-toggle" onclick="toggleDesktopSidebar()" title="Sembunyikan / Tampilkan Sidebar" aria-label="Toggle Sidebar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="9" y1="3" x2="9" y2="21"></line>
                        </svg>
                    </button>
                    <div class="navbar-title">
                        <h1>@yield('header_title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="navbar-actions">
                    <!-- Dark Mode Toggle Button -->
                    <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Ganti Mode Terang / Gelap" aria-label="Toggle Dark Mode" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; width: 36px; height: 36px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.25s ease;">
                        <!-- Moon Icon (Visible in Light Mode) -->
                        <svg id="themeIconMoon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                        <!-- Sun Icon (Visible in Dark Mode) -->
                        <svg id="themeIconSun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none; color: #f59e0b;">
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        </svg>
                    </button>
                    <span class="badge-store">
                        @if(Auth::user()->isAdmin())
                            Pusat VM
                        @elseif(Auth::user()->isRegional())
                            {{ Auth::user()->region->name ?? 'Regional VM' }}
                        @elseif(Auth::user()->isManager())
                            Manager {{ Auth::user()->store_name }}
                        @else
                            {{ Auth::user()->store_name }}
                        @endif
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

                <!-- APP MAIN FOOTER -->
                <footer style="margin-top: 3rem; padding: 1.5rem 0 1rem 0; border-top: 1px solid var(--border-color); text-align: center; font-size: 0.85rem; color: var(--text-muted); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.35rem;">
                    <div>
                        &copy; 2026 <strong style="color: var(--primary-dark); font-weight: 700;">Visual Merchandising YKR</strong> &bull; All Rights Reserved
                    </div>
                    <div style="font-size: 0.78rem; opacity: 0.85;">
                        MerchControl &bull; Sistem Monitoring &amp; Evaluasi Visual Merchandising Toko Cabang
                    </div>
                </footer>
            </div>
        </main>
    </div>

    <!-- GLOBAL CUSTOM CONFIRMATION MODAL -->
    <div id="customConfirmModal" style="display: none; position: fixed; inset: 0; background-color: rgba(11, 19, 41, 0.7); backdrop-filter: blur(6px); z-index: 999999; justify-content: center; align-items: center; padding: 1.5rem;">
        <div class="card confirm-modal-card" style="width: 100%; max-width: 420px; text-align: center; padding: 2rem; border-radius: var(--radius-lg); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3); animation: confirmModalPop 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);">
            <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #fee2e2; color: #ef4444; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem auto;" id="confirmIconContainer">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </div>
            <h3 id="confirmTitle" style="font-size: 1.25rem; font-family: 'Outfit', sans-serif; margin-bottom: 0.5rem; color: var(--primary-dark);">Konfirmasi Hapus</h3>
            <p id="confirmMessage" style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.75rem; line-height: 1.5;">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div style="display: flex; gap: 0.75rem; justify-content: center;">
                <button type="button" class="btn btn-secondary" onclick="closeConfirmModal()" style="flex: 1; font-weight: 600;">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmSubmitBtn" style="flex: 1; font-weight: 600;">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Sidebar Backdrop for Mobile Overlay -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleMobileSidebar()"></div>
    
    <script>
        let pendingFormToSubmit = null;

        function showConfirmModal(formElement, title, message, confirmBtnText = 'Ya, Hapus') {
            pendingFormToSubmit = formElement;
            document.getElementById('confirmTitle').textContent = title || 'Konfirmasi Hapus';
            document.getElementById('confirmMessage').textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            document.getElementById('confirmSubmitBtn').textContent = confirmBtnText;
            document.getElementById('customConfirmModal').style.display = 'flex';
            return false; // Prevents default form submit until user confirms
        }

        function closeConfirmModal() {
            pendingFormToSubmit = null;
            document.getElementById('customConfirmModal').style.display = 'none';
        }

        document.getElementById('confirmSubmitBtn')?.addEventListener('click', function() {
            if (pendingFormToSubmit) {
                const form = pendingFormToSubmit;
                pendingFormToSubmit = null;
                closeConfirmModal();
                form.submit();
            }
        });

        // Close confirm modal when clicking backdrop
        window.addEventListener('click', function(event) {
            const confirmModal = document.getElementById('customConfirmModal');
            if (event.target === confirmModal) {
                closeConfirmModal();
            }
        });

        function toggleMobileSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.toggle('open');
            }
            if (backdrop) sidebar.classList.toggle('active');
        }

        function closeMobileSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) sidebar.classList.remove('open');
            if (backdrop) backdrop.classList.remove('active');
        }

        // Close sidebar when clicking anywhere outside the sidebar
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.querySelector('.mobile-menu-toggle');

            if (sidebar && sidebar.classList.contains('open')) {
                if (!sidebar.contains(event.target) && (!toggleBtn || !toggleBtn.contains(event.target))) {
                    closeMobileSidebar();
                }
            }
        });

        function toggleStandardChecklistMenu(event) {
            if (event) event.preventDefault();
            const menuItem = document.getElementById('standardChecklistMenuItem');
            const sidebar = document.querySelector('.sidebar');

            // If desktop sidebar is collapsed, expand it when user clicks standard checklist menu
            if (sidebar && sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
                localStorage.setItem('sidebar_collapsed', 'false');
            }

            if (menuItem) {
                menuItem.classList.toggle('open');
                const isOpen = menuItem.classList.contains('open');
                localStorage.setItem('standard_menu_open', isOpen ? 'true' : 'false');
            }
        }

        function toggleDesktopSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
            }
        }

        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('theme_mode', isDark ? 'dark' : 'light');
            updateThemeToggleIcons(isDark);
        }

        function updateThemeToggleIcons(isDark) {
            const sunIcon = document.getElementById('themeIconSun');
            const moonIcon = document.getElementById('themeIconMoon');
            if (sunIcon && moonIcon) {
                sunIcon.style.display = isDark ? 'inline-block' : 'none';
                moonIcon.style.display = isDark ? 'none' : 'inline-block';
            }
        }

        // Auto-restore collapsed sidebar & dark mode preference on load
        document.addEventListener('DOMContentLoaded', function() {
            if (localStorage.getItem('sidebar_collapsed') === 'true') {
                const sidebar = document.querySelector('.sidebar');
                if (sidebar) {
                    sidebar.classList.add('collapsed');
                }
            }

            const menuItem = document.getElementById('standardChecklistMenuItem');
            if (menuItem) {
                const savedState = localStorage.getItem('standard_menu_open');
                if (savedState === 'false') {
                    menuItem.classList.remove('open');
                } else if (savedState === 'true') {
                    menuItem.classList.add('open');
                }
            }

            const isDark = localStorage.getItem('theme_mode') === 'dark';
            if (isDark) {
                document.body.classList.add('dark-mode');
            }
            updateThemeToggleIcons(isDark);
        });

        // 30-Minute Inactivity Auto-Logout Monitor
        let inactivityTimeout;
        const INACTIVITY_LIMIT_MS = 30 * 60 * 1000; // 30 Minutes

        function resetInactivityTimer() {
            clearTimeout(inactivityTimeout);
            inactivityTimeout = setTimeout(function() {
                alert('⚠️ Sesi Login Berakhir:\n\nAnda tidak aktif selama 30 menit. Demi keamanan, sistem secara otomatis mengakhiri sesi Anda. Silakan masuk kembali.');
                const logoutForm = document.getElementById('logout-form');
                if (logoutForm) {
                    logoutForm.submit();
                } else {
                    window.location.href = '{{ route("login") }}';
                }
            }, INACTIVITY_LIMIT_MS);
        }

        ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(evt => {
            window.addEventListener(evt, resetInactivityTimer, { passive: true });
        });

        resetInactivityTimer();

        // Global Safe Upload Helper: Prevents ERR_UPLOAD_FILE_CHANGED file lock race condition in Chrome
        function safeSubmitUpload(input) {
            if (input && input.files && input.files[0]) {
                const form = input.form;
                const parentLabel = input.closest('label') || input.parentElement;
                if (parentLabel) {
                    parentLabel.style.opacity = '0.5';
                    parentLabel.style.pointerEvents = 'none';
                }
                // Small 150ms delay allows OS file picker handle to release before form submit stream starts
                setTimeout(function() {
                    form.submit();
                }, 150);
            }
        }
    </script>
    
    <!-- GLOBAL FLOATING IMAGE LIGHTBOX MODAL -->
    <div id="globalImageLightbox" style="display: none; position: fixed; inset: 0; background-color: rgba(10, 25, 45, 0.88); backdrop-filter: blur(8px); z-index: 999999; justify-content: center; align-items: center; padding: 1.5rem;" onclick="if(event.target===this) closeImageLightbox();">
        <div style="position: relative; max-width: 90vw; max-height: 90vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div style="width: 100%; display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; color: white;">
                <span id="lightboxTitle" style="font-weight: 700; font-size: 1.1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); font-family: 'Outfit', sans-serif;">Pratinjau Foto Display</span>
                <button type="button" onclick="closeImageLightbox()" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 36px; height: 36px; border-radius: 50%; font-size: 1.25rem; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s;">&times;</button>
            </div>
            <div style="background: #000; border-radius: 12px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.7); border: 1px solid rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; max-height: 80vh;">
                <img id="lightboxImage" src="#" alt="Pratinjau Foto" style="max-width: 100%; max-height: 80vh; object-fit: contain; display: block;">
            </div>
        </div>
    </div>

    <script>
        function openImageLightbox(src, title) {
            if (!src) return;
            document.getElementById('lightboxImage').src = src;
            document.getElementById('lightboxTitle').textContent = title || 'Pratinjau Foto Display Toko';
            const modal = document.getElementById('globalImageLightbox');
            modal.style.display = 'flex';
        }

        function closeImageLightbox() {
            const modal = document.getElementById('globalImageLightbox');
            if (modal) modal.style.display = 'none';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageLightbox();
            }
        });

        // Technical Action Recommendation Selector Helper
        const recomTextMap = {
            '1. Repair': 'Perlu dilakukan perbaikan (repair) pada area/display ini.',
            '2. Replace': 'Perlu dilakukan penggantian unit/komponen (replace) dengan yang baru.',
            '3. Repaint': 'Perlu dilakukan pengecatan ulang (repaint) agar tampilan kembali segar dan rapi.',
            '4. Relokasi': 'Perlu dilakukan pemindahan lokasi (relokasi) display ke posisi yang lebih strategis.',
            '5. Order Baru': 'Perlu dilakukan pemesanan unit/perlengkapan baru (order baru) untuk area ini.',
            '6. Remove': 'Perlu dilakukan pelepasan/pembersihan (remove) pada display/item ini.'
        };

        function selectActionRecommendation(recomKey, btn, targetInputId) {
            targetInputId = targetInputId || 'finding_notes';
            const textarea = document.getElementById(targetInputId) || document.querySelector('textarea[name="' + targetInputId + '"]');
            if (!textarea) return;

            const container = btn.closest('.tech-recom-grid') || btn.parentElement;
            if (container) {
                container.querySelectorAll('.tech-recom-btn').forEach(b => {
                    b.style.background = '#ffffff';
                    b.style.borderColor = '#e2e8f0';
                    b.style.color = '#334155';
                    b.style.boxShadow = '0 2px 4px rgba(0,0,0,0.03)';
                });
            }

            btn.style.background = '#eff6ff';
            btn.style.borderColor = '#3b82f6';
            btn.style.color = '#1d4ed8';
            btn.style.boxShadow = '0 4px 6px -1px rgba(59, 130, 246, 0.2)';

            let newInstructionText = recomTextMap[recomKey] || ('Perlu dilakukan ' + recomKey.toLowerCase() + ' pada area ini.');
            let currentVal = textarea.value.trim();

            let replaced = false;
            for (let k in recomTextMap) {
                let sentence = recomTextMap[k];
                if (currentVal.startsWith(sentence)) {
                    textarea.value = currentVal.replace(sentence, newInstructionText);
                    replaced = true;
                    break;
                }
            }

            if (!replaced) {
                if (currentVal.match(/^\[Rekomendasi Tindakan: [^\]]+\]/)) {
                    textarea.value = currentVal.replace(/^\[Rekomendasi Tindakan: [^\]]+\]\s*/, newInstructionText + ' ');
                } else if (currentVal === '') {
                    textarea.value = newInstructionText;
                } else {
                    textarea.value = newInstructionText + ' ' + currentVal;
                }
            }
        }
    </script>

    <style>
        .tech-recom-btn {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 0.85rem;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
            text-align: left;
        }
        .tech-recom-btn:hover {
            background: #eff6ff !important;
            border-color: #3b82f6 !important;
            color: #1d4ed8 !important;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.15) !important;
        }
    </style>

    @yield('scripts')
</body>
</html>
