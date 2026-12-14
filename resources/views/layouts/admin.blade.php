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

        button, input, select {
            font-family: inherit;
        }

        /* SIDEBAR UTAMA */
        aside.sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 200;
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: var(--primary);
            color: #fff;
            transition: transform .25s ease;
        }

        aside.sidebar,
        aside.sidebar * {
            box-sizing: border-box;
        }

        aside.sidebar .brand {
            height: 72px;
            min-height: 72px;
            padding: 14px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            flex-shrink: 0;
        }

        aside.sidebar .brand-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255,255,255,.18);
            color: #fff;
            font-size: 18px;
            flex-shrink: 0;
        }

        aside.sidebar .brand h2 {
            margin: 0;
            color: #fff;
            font-size: 19px;
            line-height: 1.2;
            font-weight: 700;
        }

        aside.sidebar .brand p {
            margin-top: 3px;
            color: #f5dede;
            font-size: 10px;
            line-height: 1.2;
        }

        aside.sidebar .sidebar-menu {
            flex: 1 1 auto;
            min-height: 0;
            padding: 16px 12px;
            overflow-x: hidden;
            overflow-y: auto;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge lama */
        }

        aside.sidebar .sidebar-menu::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Edge */
        }

        aside.sidebar .menu-title {
            margin: 0 13px 10px;
            color: #f5dede;
            font-size: 10px;
            line-height: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        aside.sidebar .menu-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        aside.sidebar .menu-item {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        aside.sidebar .menu-link {
            min-height: 40px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 9px;
            color: #fff;
            font-size: 12.5px;
            line-height: 1.2;
            font-weight: 600;
            transition: background .2s ease, color .2s ease;
        }

        aside.sidebar .menu-link:hover,
        aside.sidebar .menu-link.active {
            background: #b52d2d;
            color: #fff;
        }

        aside.sidebar .menu-link i {
            width: 20px;
            min-width: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: inherit;
            font-size: 16px;
            flex-shrink: 0;
        }

        aside.sidebar .menu-link span {
            min-width: 0;
        }

        aside.sidebar .sidebar-bottom {
            margin-top: auto;
            padding: 14px;
            border-top: 1px solid rgba(255,255,255,.15);
            flex-shrink: 0;
        }

        aside.sidebar .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 11px;
            padding: 0 6px;
        }

        aside.sidebar .admin-avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255,255,255,.18);
            color: #fff;
            font-size: 15px;
            flex-shrink: 0;
        }

        aside.sidebar .admin-info {
            min-width: 0;
        }

        aside.sidebar .admin-info strong {
            display: block;
            overflow: hidden;
            color: #fff;
            font-size: 11.5px;
            line-height: 14px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        aside.sidebar .admin-info span {
            display: block;
            margin-top: 3px;
            color: #f5dede;
            font-size: 10px;
            line-height: 12px;
        }

        aside.sidebar .logout-button {
            width: 100%;
            height: 38px;
            min-height: 38px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 8px;
            background: #fff;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease;
        }

        aside.sidebar .logout-button:hover {
            background: #f5dede;
        }

        /* AREA KONTEN DAN TOPBAR */
        .main-wrapper {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            transition: margin-left .25s ease;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: 72px;
            min-height: 72px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .topbar-left {
            min-width: 180px;
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .sidebar-toggle {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #626a77;
            font-size: 19px;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            background: #f2f3f5;
            color: var(--primary);
        }

        .topbar-title {
            color: #272c35;
            font-size: 14px;
            font-weight: 700;
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: right;
        }

        .topbar-admin strong {
            display: block;
            color: #303540;
            font-size: 12px;
            font-weight: 700;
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
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 17px;
        }

        .content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 32px 45px;
            flex: 1;
        }

        /* MODAL LOGOUT */
        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0,0,0,.45);
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-dialog {
            width: 100%;
            max-width: 370px;
            padding: 27px;
            border-radius: 14px;
            background: #fff;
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
            border: 0;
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
            color: #fff;
        }

        /* SIDEBAR COLLAPSE DESKTOP */
        body.sidebar-collapsed aside.sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .main-wrapper {
            margin-left: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            aside.sidebar {
                transform: translateX(-100%);
            }

            .main-wrapper {
                margin-left: 0;
            }

            body.sidebar-open aside.sidebar {
                transform: translateX(0);
            }

            .content {
                padding: 22px 18px 35px;
            }

            .topbar {
                padding: 0 18px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 0 14px;
            }

            .topbar-left {
                min-width: 0;
                gap: 10px;
            }

            .topbar-title {
                font-size: 12px;
            }

            .topbar-admin strong {
                font-size: 11px;
            }

            .topbar-admin span {
                font-size: 9px;
            }

            .topbar-avatar {
                width: 34px;
                height: 34px;
                min-width: 34px;
            }

            .content {
                padding: 20px 14px 30px;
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

                    <li class="menu-item">
                        <a
                            href="{{ route('admin.best-seller.index') }}"
                            class="menu-link {{ request()->routeIs('admin.best-seller.*') ? 'active' : '' }}"
                        >
                            <i class="bi bi-trophy"></i>
                            <span>Best Seller</span>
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