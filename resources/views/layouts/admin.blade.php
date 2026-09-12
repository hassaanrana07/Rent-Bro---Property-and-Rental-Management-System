<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin Panel - {{ $site_settings['site_name'] ?? 'Rent Pro' }}</title>

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Theme Initialization -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('rentbro_admin_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>

<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <script>
            if (localStorage.getItem('rentbro_sidebar_collapsed') === 'true' && window.innerWidth > 768) {
                document.getElementById('adminSidebar').classList.add('collapsed');
            }
        </script>
        <div class="sidebar-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; padding: 0 4px;">
            <a href="{{ route('admin.dashboard') }}" class="admin-logo" style="margin-bottom: 0; padding: 0;" title="RentBro Dashboard">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width: 24px; height: 24px; color: var(--primary); flex-shrink: 0;">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="9 22 9 12 15 12 15 22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span style="letter-spacing: 0.04em;">RENT<span style="color: var(--primary);">-BRO</span></span>
            </a>
            <button id="sidebarToggle" type="button" title="Toggle Sidebar" class="sidebar-toggle-btn">
                <i data-lucide="panel-left-close" id="sidebarToggleIcon" style="width: 18px; height: 18px;"></i>
            </button>
        </div>

        <nav class="admin-nav">
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-item" title="View Storefront" style="background: rgba(244, 196, 48, 0.08); border: 1px dashed rgba(244, 196, 48, 0.35); color: var(--primary); margin-bottom: 16px;">
                <i data-lucide="external-link"></i>
                <span>View Storefront</span>
            </a>
            <a href="{{ route('admin.dashboard') }}"
                class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.team.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.team.*') || request()->routeIs('admin.users.*') ? 'active' : '' }}" title="Team">
                <i data-lucide="users"></i>
                <span>Team</span>
            </a>
            <a href="{{ route('admin.properties.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}" title="Properties">
                <i data-lucide="building-2"></i>
                <span>Properties</span>
            </a>
            <a href="{{ route('admin.sales.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}" title="Sales">
                <i data-lucide="badge-dollar-sign"></i>
                <span>Sales</span>
            </a>
            <a href="{{ route('admin.payments.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" title="Payments">
                <i data-lucide="credit-card"></i>
                <span>Payments</span>
            </a>
            <a href="{{ route('admin.reports.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" title="Reports & Revenue">
                <i data-lucide="bar-chart-3"></i>
                <span>Reports</span>
            </a>
            <a href="{{ route('admin.audit-logs.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}" title="Audit Logs">
                <i data-lucide="shield-check"></i>
                <span>Audit Logs</span>
            </a>
            <a href="{{ route('admin.inquiries.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}" title="Inquiries">
                <i data-lucide="message-square"></i>
                <span>Inquiries</span>
            </a>
            <a href="{{ route('admin.newsletter.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.newsletter.*') ? 'active' : '' }}" title="Newsletter">
                <i data-lucide="bell"></i>
                <span>Newsletter</span>
            </a>
            <div style="margin: 20px 0; border-bottom: 1px solid var(--border);"></div>
            <a href="{{ route('admin.cms.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.cms.*') ? 'active' : '' }}" title="CMS Manager">
                <i data-lucide="monitor"></i>
                <span>CMS Manager</span>
            </a>
            <a href="{{ route('admin.settings.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" title="Site Settings">
                <i data-lucide="settings"></i>
                <span>Site Settings</span>
            </a>
        </nav>

        <div class="admin-user-nav">
            <form action="{{ route('admin.logout') }}" method="POST" id="sidebar-logout" style="display: none;">
                @csrf
            </form>
            <a href="#" class="admin-nav-item" style="margin-top: auto;" title="Sign Out"
                onclick="event.preventDefault(); document.getElementById('sidebar-logout').submit();">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <script>
            if (localStorage.getItem('rentbro_sidebar_collapsed') === 'true' && window.innerWidth > 768) {
                document.getElementById('adminMain').classList.add('expanded');
            }
        </script>
        <header class="admin-topbar">
            <div class="topbar-left" style="display: flex; align-items: center; gap: 12px;">
                <!-- Hamburger Menu (Mobile drawer toggle) -->
                <button id="hamburger" class="btn btn-primary mobile-menu-btn"
                    style="background: none; border: none; cursor: pointer; padding: 8px;">
                    <i data-lucide="menu" style="width: 24px; height: 24px; color: var(--primary);"></i>
                </button>
                <h2 style="font-size: 20px; font-weight: 700; margin: 0; color: var(--text-primary);">@yield('header', 'Dashboard')</h2>
            </div>
            <div class="topbar-right" style="display: flex; align-items: center; gap: 16px;">
                <!-- Theme Toggle Button -->
                <button id="themeToggle" type="button" title="Toggle Light/Dark Theme" class="topbar-btn">
                    <i data-lucide="sun" id="themeSunIcon" style="width: 16px; height: 16px; color: var(--primary);"></i>
                    <i data-lucide="moon" id="themeMoonIcon" style="width: 16px; height: 16px; display: none; color: var(--primary);"></i>
                </button>

                <a href="{{ route('home') }}" target="_blank" style="display: inline-flex; align-items: center; gap: 7px; padding: 7px 15px; border-radius: 999px; background: rgba(244,196,48,0.1); border: 1px solid rgba(244,196,48,0.3); color: var(--primary); text-decoration: none; font-size: 13px; font-weight: 600; transition: var(--transition);">
                    <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                    <span>Public Site</span>
                </a>
                <div class="admin-user" style="display: flex; align-items: center;">
                    <div style="text-align: right; margin-right: 15px;">
                        <div style="font-weight: 700; font-size: 14px; color: var(--text-primary);">{{ Auth::guard('admin')->user()->name }}</div>
                        <div style="font-size: 12px; color: var(--primary); font-weight: 600;">
                            Master Executive
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit"
                            title="Sign Out"
                            class="topbar-btn"
                            style="color: #EF4444;"
                            onmouseover="this.style.background='rgba(239,68,68,0.15)'; this.style.borderColor='rgba(239,68,68,0.35)';" onmouseout="this.style.background='var(--topbar-btn-bg)'; this.style.borderColor='var(--topbar-btn-border)';">
                            <i data-lucide="log-out" style="width: 18px; height: 18px; color: #EF4444;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="admin-content">
            @if(session('success'))
                <div class="alert-flash alert-flash-success">
                    <i data-lucide="check-circle" style="width: 20px; flex-shrink: 0;"></i>
                    <span style="font-weight: 600;">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-flash alert-flash-error">
                    <i data-lucide="alert-circle" style="width: 20px; flex-shrink: 0;"></i>
                    <span style="font-weight: 600;">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-flash alert-flash-warning" style="display: block;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                        <i data-lucide="alert-triangle" style="width: 20px; flex-shrink: 0;"></i>
                        <span style="font-weight: 700;">Please fix the following:</span>
                    </div>
                    <ul style="margin: 0; padding-left: 32px; font-size: 14px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <style>
            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>
    </main>

    <script>
        lucide.createIcons();

        // Sidebar & Menu Elements
        const sidebarToggle = document.getElementById('sidebarToggle');
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.getElementById('adminSidebar');
        const mainContent = document.getElementById('adminMain');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleIcon = document.getElementById('sidebarToggleIcon');

        function syncSidebarToggleIcon() {
            if (!toggleIcon) return;
            const isCollapsed = sidebar.classList.contains('collapsed');
            toggleIcon.setAttribute('data-lucide', isCollapsed ? 'panel-left-open' : 'panel-left-close');
            sidebarToggle?.setAttribute('title', isCollapsed ? 'Expand Sidebar' : 'Collapse Sidebar');
            lucide.createIcons();
        }

        // Initialize icon state
        syncSidebarToggleIcon();

        // Desktop Sidebar Toggle (in sidebar header)
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                } else {
                    const isCollapsed = sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded', isCollapsed);
                    localStorage.setItem('rentbro_sidebar_collapsed', isCollapsed ? 'true' : 'false');
                    syncSidebarToggleIcon();
                }
            });
        }

        // Mobile Hamburger Menu Toggle (in topbar)
        if (hamburger) {
            hamburger.addEventListener('click', function (e) {
                e.stopPropagation();
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
        }

        // Close sidebar when clicking overlay (mobile only)
        if (overlay) {
            overlay.addEventListener('click', function () {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (event) {
            if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('active')) {
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickOnHamburger = hamburger && hamburger.contains(event.target);

                if (!isClickInsideSidebar && !isClickOnHamburger) {
                    sidebar.classList.remove('active');
                    overlay?.classList.remove('active');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                overlay?.classList.remove('active');
                sidebar.classList.remove('active');
                const savedState = localStorage.getItem('rentbro_sidebar_collapsed');
                if (savedState === 'true') {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                } else {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('expanded');
                }
            } else {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }
            syncSidebarToggleIcon();
        });

        // Theme Toggle Controller
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = document.getElementById('themeSunIcon');
        const moonIcon = document.getElementById('themeMoonIcon');

        function syncThemeIcons(theme) {
            if (theme === 'light') {
                if (sunIcon) sunIcon.style.display = 'none';
                if (moonIcon) moonIcon.style.display = 'inline-block';
            } else {
                if (sunIcon) sunIcon.style.display = 'inline-block';
                if (moonIcon) moonIcon.style.display = 'none';
            }
        }

        const initialTheme = localStorage.getItem('rentbro_admin_theme') || 'dark';
        syncThemeIcons(initialTheme);

        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('rentbro_admin_theme', newTheme);
                syncThemeIcons(newTheme);
                window.dispatchEvent(new CustomEvent('rentbro:theme-changed', { detail: { theme: newTheme } }));
            });
        }
    </script>
</body>

</html>
