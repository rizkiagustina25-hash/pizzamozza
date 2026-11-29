<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') - PizzaMozza</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    >

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('styles')

    <style>
        :root {
            --primary: #941919;
            --primary-dark: #781313;
            --primary-light: #fff0f0;

            --text: #252a34;
            --muted: #858d9b;
            --border: #e9ebef;
            --background: #f5f6f8;
            --white: #ffffff;

            --blue: #4778c7;
            --orange: #bd7935;
            --green: #24945a;

            --sidebar-width: 265px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scrollbar-gutter: stable;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 13px;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        /* SIDEBAR - DIKUNCI JARAK, UKURAN, DAN IKONNYA */

        aside.sidebar,
        aside.sidebar *,
        aside.sidebar *::before,
        aside.sidebar *::after {
            box-sizing: border-box;
            transition: none !important;
            animation: none !important;
        }

        aside.sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width) !important;
            min-width: var(--sidebar-width) !important;
            max-width: var(--sidebar-width) !important;
            background: #941919 !important;
            color: #ffffff !important;
            z-index: 200;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            font-family: 'Inter', sans-serif !important;
        }

        aside.sidebar .brand {
            height: 76px !important;
            min-height: 76px !important;
            max-height: 76px !important;
            padding: 15px 22px !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            flex-shrink: 0;
        }

        aside.sidebar .brand-icon {
            width: 42px !important;
            height: 42px !important;
            min-width: 42px !important;
            max-width: 42px !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            color: #ffffff !important;
            flex-shrink: 0;
        }

        aside.sidebar .brand-icon i {
            width: 20px !important;
            height: 20px !important;
            font-size: 19px !important;
            line-height: 20px !important;
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
            text-align: center;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        aside.sidebar .brand h2 {
            font-size: 19px !important;
            font-weight: 800 !important;
            line-height: 22px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        aside.sidebar .brand p {
            margin: 4px 0 0 !important;
            padding: 0 !important;
            font-size: 10px !important;
            line-height: 12px !important;
            opacity: .8;
        }

        aside.sidebar .sidebar-menu {
            flex: 1;
            padding: 24px 12px !important;
            margin: 0 !important;
            overflow-y: hidden;
        }

        aside.sidebar .menu-title {
            height: 14px !important;
            line-height: 14px !important;
            margin: 0 13px 14px !important;
            padding: 0 !important;
            font-size: 10px !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            text-transform: uppercase;
            opacity: .7;
        }

        aside.sidebar ul.menu-list {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
        }

        aside.sidebar li.menu-item {
            height: 44px !important;
            min-height: 44px !important;
            max-height: 44px !important;
            margin: 0 !important;
            padding: 0 !important;
            flex-shrink: 0;
        }

        aside.sidebar a.menu-link,
        aside.sidebar a.menu-link:hover,
        aside.sidebar a.menu-link:active,
        aside.sidebar a.menu-link:focus,
        aside.sidebar a.menu-link:focus-visible,
        aside.sidebar a.menu-link.active,
        aside.sidebar a.menu-link.active:hover,
        aside.sidebar a.menu-link.active:active,
        aside.sidebar a.menu-link.active:focus,
        aside.sidebar a.menu-link.active:focus-visible {
            width: 100% !important;
            height: 44px !important;
            min-height: 44px !important;
            max-height: 44px !important;
            padding: 0 14px !important;
            margin: 0 !important;
            border: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 12px !important;
            border-radius: 9px !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            line-height: 44px !important;
            white-space: nowrap !important;
            transform: none !important;
            scale: 1 !important;
            translate: 0 0 !important;
            rotate: 0deg !important;
            transition: none !important;
            animation: none !important;
        }

        aside.sidebar a.menu-link:hover,
        aside.sidebar a.menu-link:active,
        aside.sidebar a.menu-link:focus,
        aside.sidebar a.menu-link:focus-visible,
        aside.sidebar a.menu-link.active,
        aside.sidebar a.menu-link.active:hover,
        aside.sidebar a.menu-link.active:active,
        aside.sidebar a.menu-link.active:focus,
        aside.sidebar a.menu-link.active:focus-visible {
            background: rgba(255, 255, 255, .18) !important;
            border: 0 !important;
            box-shadow: none !important;
            color: #ffffff !important;
            transform: none !important;
            scale: 1 !important;
            translate: 0 0 !important;
            rotate: 0deg !important;
        }

        aside.sidebar a.menu-link i,
        aside.sidebar a.menu-link:hover i,
        aside.sidebar a.menu-link.active i {
            width: 20px !important;
            min-width: 20px !important;
            max-width: 20px !important;
            height: 20px !important;
            min-height: 20px !important;
            max-height: 20px !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 16px !important;
            line-height: 20px !important;
            text-align: center;
            color: #ffffff !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0;
        }

        aside.sidebar a.menu-link span {
            line-height: 16px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        aside.sidebar .sidebar-bottom {
            padding: 18px 14px !important;
            margin: 0 !important;
            border-top: 1px solid rgba(255, 255, 255, .15);
            flex-shrink: 0;
        }

        aside.sidebar .admin-profile {
            height: 38px !important;
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 0 7px !important;
            margin: 0 0 14px !important;
        }

        aside.sidebar .admin-avatar {
            width: 38px !important;
            height: 38px !important;
            min-width: 38px !important;
            max-width: 38px !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            color: #ffffff !important;
            flex-shrink: 0;
        }

        aside.sidebar .admin-avatar i {
            width: 18px !important;
            height: 18px !important;
            font-size: 16px !important;
            line-height: 18px !important;
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        aside.sidebar .admin-info {
            min-width: 0;
        }

        aside.sidebar .admin-info strong {
            display: block !important;
            font-size: 11px !important;
            line-height: 14px !important;
            margin: 0 !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        aside.sidebar .admin-info span {
            display: block !important;
            margin: 4px 0 0 !important;
            font-size: 10px !important;
            line-height: 12px !important;
            opacity: .75;
        }

        aside.sidebar button.logout-button,
        aside.sidebar button.logout-button:hover {
            width: 100% !important;
            height: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            padding: 0 12px !important;
            margin: 0 !important;
            border: 0 !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            color: #941919 !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            line-height: 40px !important;
            cursor: pointer;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
        }

        aside.sidebar button.logout-button:hover {
            background: #ffe8e8 !important;
        }

        aside.sidebar button.logout-button i {
            width: 16px !important;
            height: 16px !important;
            font-size: 15px !important;
            line-height: 16px !important;
            color: #941919 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0;
        }

        /* MAIN WRAPPER & TOPBAR */

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 68px;
            min-height: 68px;
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 0 30px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 180px;
        }

        .sidebar-toggle {
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: #626a77;
            border-radius: 7px;
            cursor: pointer;
            font-size: 19px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle:hover {
            background: #f2f3f5;
            color: var(--primary);
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 750;
            color: #272c35;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-left: auto;
        }

        .topbar-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: right;
        }

        .topbar-admin strong {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #303540;
        }

        .topbar-admin span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .topbar-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        /* CONTENT AREA */

        .content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 32px 45px;
            flex: 1;
        }

        /* LOGOUT MODAL */

        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0, 0, 0, .45);
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-dialog {
            width: 100%;
            max-width: 370px;
            padding: 27px;
            border-radius: 14px;
            background: var(--white);
            text-align: center;
        }

        .logout-modal-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 21px;
        }

        .logout-dialog h3 {
            margin-bottom: 9px;
            font-size: 17px;
        }

        .logout-dialog p {
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .logout-modal-actions {
            display: flex;
            gap: 10px;
        }

        .logout-modal-actions button {
            flex: 1;
            padding: 11px;
            border: none;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .cancel-logout {
            background: #f0f1f3;
            color: #555;
        }

        .confirm-logout {
            background: var(--primary);
            color: var(--white);
        }

        @media (max-width: 900px) {
            .main-wrapper {
                margin-left: var(--sidebar-width);
            }

            .content {
                padding: 22px 18px 35px;
            }

            .topbar {
                padding: 0 18px;
            }
        }
    </style>

</head>

<body>

    @php
        $isAdmin = Auth::user()->role === 'admin';
        $dashboardRoute = $isAdmin ? 'admin.dashboard' : 'karyawan.dashboard';
        $productsRoute = $isAdmin ? 'admin.products.index' : 'karyawan.products.index';
        $ordersRoute = $isAdmin ? 'admin.orders.index' : 'karyawan.orders.index';
        $roleLabel = $isAdmin ? 'Administrator' : 'Karyawan';
    @endphp

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-pizza-slice"></i>
            </div>

            <div>
                <h2>PizzaMozza</h2>
                <p>{{ $isAdmin ? 'Admin Dashboard' : 'Karyawan Dashboard' }}</p>
            </div>
        </div>

        <nav class="sidebar-menu">

            <p class="menu-title">MAIN MENU</p>

            <ul class="menu-list">

                <li class="menu-item">
                    <a
                        href="{{ route($dashboardRoute) }}"
                        class="menu-link {{ request()->routeIs('admin.dashboard', 'karyawan.dashboard') ? 'active' : '' }}"
                    >
                        <i class="bi bi-grid-1x2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if ($isAdmin)
                    <li class="menu-item">
                        <a
                            href="{{ route('admin.employees.index') }}"
                            class="menu-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}"
                        >
                            <i class="bi bi-people"></i>
                            <span>Data Karyawan</span>
                        </a>
                    </li>

                    <li class="menu-item">
                        <a
                            href="{{ route('admin.customers.index') }}"
                            class="menu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
                        >
                            <i class="bi bi-people"></i>
                            <span>Data Pelanggan</span>
                        </a>
                    </li>
                @endif

                <li class="menu-item">
                    <a
                        href="{{ route($productsRoute) }}"
                        class="menu-link {{ request()->routeIs('admin.products.*', 'karyawan.products.*') ? 'active' : '' }}"
                    >
                        <i class="bi bi-box-seam"></i>
                        <span>Data Produk</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a
                        href="{{ route($ordersRoute) }}"
                        class="menu-link {{ request()->routeIs('admin.orders.*', 'karyawan.orders.*') ? 'active' : '' }}"
                    >
                        <i class="bi bi-receipt"></i>
                        <span>Pesanan</span>
                    </a>
                </li>

                @if ($isAdmin)
                    <li class="menu-item">
                        <a
                            href="{{ route('admin.sales-report.index') }}"
                            class="menu-link {{ request()->routeIs('admin.sales-report.*') ? 'active' : '' }}"
                        >
                            <i class="bi bi-bar-chart-line"></i>
                            <span>Laporan Penjualan</span>
                        </a>
                    </li>
                @endif

            </ul>

        </nav>

        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="admin-avatar">
                    <i class="bi bi-person"></i>
                </div>

                <div class="admin-info">
                    <strong>{{ Auth::user()->name ?? 'Admin PizzaMozza' }}</strong>
                    <span>{{ $roleLabel }}</span>
                </div>
            </div>

            <button type="button" class="logout-button" onclick="openLogoutModal()">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>

        </div>

    </aside>

    <div class="main-wrapper">

        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="topbar-title">@yield('page-title', '')</span>
            </div>

            <div class="topbar-right">
                <div class="topbar-admin">
                    <div>
                        <strong>{{ Auth::user()->name ?? 'Admin PizzaMozza' }}</strong>
                        <span>{{ $roleLabel }}</span>
                    </div>
                    <div class="topbar-avatar">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>

    </div>

    <div class="logout-modal" id="logoutModal">
        <div class="logout-dialog">
            <div class="logout-modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <h3>Keluar dari Sistem?</h3>
            <p>Apakah Anda yakin ingin mengakhiri sesi PizzaMozza saat ini?</p>
            <div class="logout-modal-actions">
                <button type="button" class="cancel-logout" onclick="closeLogoutModal()">Batal</button>
                <form action="{{ route('logout') }}" method="POST" style="flex: 1; display: flex;">
                    @csrf
                    <button type="submit" class="confirm-logout">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            if (window.innerWidth <= 900) {
                document.body.classList.toggle('sidebar-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        }

        function openLogoutModal() {
            document.getElementById('logoutModal').classList.add('show');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('show');
        }

        document.getElementById('logoutModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeLogoutModal();
            }
        });
    </script>

    @stack('scripts')
</body>

</html>