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
</head>

<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-logo">
            <i data-lucide="home" style="color: var(--primary);"></i>
            <span>{{ substr($site_settings['site_name'] ?? 'Rent Pro', 0, 4) }}<span
                    style="color: var(--primary);">{{ substr($site_settings['site_name'] ?? 'Rent Pro', 4) }}</span></span>
        </a>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}"
                class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i data-lucide="users"></i>
                <span>Users</span>
            </a>
            <a href="{{ route('admin.properties.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                <i data-lucide="building-2"></i>
                <span>Properties</span>
            </a>
            <a href="{{ route('admin.units.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.units.*') ? 'active' : '' }}">
                <i data-lucide="home"></i>
                <span>Units</span>
            </a>
            <a href="{{ route('admin.tenants.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.tenants.*') ? 'active' : '' }}">
                <i data-lucide="users"></i>
                <span>Tenants</span>
            </a>
            <a href="{{ route('admin.leases.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.leases.*') ? 'active' : '' }}">
                <i data-lucide="file-text"></i>
                <span>Leases</span>
            </a>
            <a href="{{ route('admin.payments.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i data-lucide="credit-card"></i>
                <span>Payments</span>
            </a>
            <a href="{{ route('admin.maintenance.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}">
                <i data-lucide="wrench"></i>
                <span>Maintenance</span>
            </a>
            <a href="{{ route('admin.inquiries.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <i data-lucide="message-square"></i>
                <span>Inquiries</span>
            </a>
            <a href="{{ route('admin.messages.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i data-lucide="mail"></i>
                <span>Messages</span>
            </a>
            <a href="{{ route('admin.newsletter.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.newsletter.*') ? 'active' : '' }}">
                <i data-lucide="bell"></i>
                <span>Newsletter</span>
            </a>
            <div style="margin: 20px 0; border-bottom: 1px solid #333;"></div>
            <a href="{{ route('admin.cms.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.cms.*') ? 'active' : '' }}">
                <i data-lucide="monitor"></i>
                <span>CMS Manager</span>
            </a>
            <a href="{{ route('admin.settings.index') }}"
                class="admin-nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i data-lucide="settings"></i>
                <span>Site Settings</span>
            </a>
        </nav>

        <div class="admin-user-nav">
            <form action="{{ route('admin.logout') }}" method="POST" id="sidebar-logout" style="display: none;">
                @csrf
            </form>
            <a href="#" class="admin-nav-item" style="margin-top: auto;"
                onclick="event.preventDefault(); document.getElementById('sidebar-logout').submit();">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <header class="admin-topbar">
            <div class="topbar-left" style="display: flex; align-items: center; gap: 12px;">
                <!-- Hamburger Menu -->
                <button id="hamburger" class="btn btn-primary"
                    style="background: none; border: none; cursor: pointer; padding: 8px;">
                    <i data-lucide="menu" style="width: 24px; height: 24px; color: var(--primary);"></i>
                </button>
                <h2 style="font-size: 20px; font-weight: 700; margin: 0;">@yield('header', 'Dashboard')</h2>
            </div>
            <div class="topbar-right" style="display: flex; align-items: center;">
                <div class="admin-user">
                    <div style="text-align: right; margin-right: 15px;">
                        <div style="font-weight: 700; font-size: 14px;">{{ Auth::guard('admin')->user()->name }}</div>
                        <div style="font-size: 12px; color: var(--gray);">
                            Administrator
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit"
                            style="background: none; border: none; cursor: pointer; padding: 8px 16px; border-radius: 8px; transition: var(--transition);"
                            onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='none'">
                            <i data-lucide="log-out" style="width: 20px; height: 20px; color: var(--primary);"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="admin-content">
            @if(session('success'))
                <div
                    style="background: #E8F5E9; color: #2E7D32; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; border: 1px solid #C8E6C9; animation: slideIn 0.3s ease;">
                    <i data-lucide="check-circle" style="width: 20px;"></i>
                    <span style="font-weight: 600;">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div
                    style="background: #FFEBEE; color: #C62828; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; border: 1px solid #FFCDD2; animation: slideIn 0.3s ease;">
                    <i data-lucide="alert-circle" style="width: 20px;"></i>
                    <span style="font-weight: 600;">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div
                    style="background: #FFF3E0; color: #E65100; padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #FFE0B2; animation: slideIn 0.3s ease;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                        <i data-lucide="alert-triangle" style="width: 20px;"></i>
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

        // Hamburger Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.getElementById('adminSidebar');
        const mainContent = document.getElementById('adminMain');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            // Check if we're on mobile or desktop
            if (window.innerWidth <= 768) {
                // Mobile: Toggle sidebar with overlay
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            } else {
                // Desktop: Just collapse/expand sidebar, no overlay
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            }
        }

        hamburger.addEventListener('click', function (e) {
            e.stopPropagation();
            toggleSidebar();
        });

        // Close sidebar when clicking overlay (mobile only)
        overlay.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnHamburger = hamburger.contains(event.target);

            if (!isClickInsideSidebar && !isClickOnHamburger && sidebar.classList.contains('active') && window.innerWidth <= 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                overlay.classList.remove('active');
                sidebar.classList.remove('active');
            } else {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }
        });
    </script>
</body>

</html>
