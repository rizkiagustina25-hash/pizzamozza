<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - PizzaMozza Karyawan</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <style>
        /* =========================================
           VARIABEL & RESET
        ========================================= */
        :root {
            --pm-maroon: #941919;
            --pm-maroon-dark: #781313;
            --pm-maroon-hover: #b52d2d;
            --pm-cream: #fffaf3;
            --pm-cream-dark: #f5ebe3;
            --pm-border: #f0e1d5;
            --pm-text: #34241f;
            --pm-muted: #81716a;
            --pm-white: #ffffff;
            --sidebar-width: 265px;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scrollbar-gutter: stable;
        }

        body {
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 14px;
            background: var(--pm-cream);
            color: var(--pm-text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        /* =========================================
           SIDEBAR
        ========================================= */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            background: var(--pm-maroon);
            z-index: 200;
            display: flex;
            flex-direction: column;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            height: 72px;
            min-height: 72px;
            padding: 14px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
            flex-shrink: 0;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .brand-subtitle {
            margin-top: 3px;
            font-size: 10px;
            color: #f5dede;
        }

        .sidebar-menu {
            padding: 24px 15px;
            flex: 1;
            overflow-y: auto;
        }

        .menu-title {
            margin: 0 12px 12px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: #e8bcbc;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 45px;
            padding: 0 14px;
            margin-bottom: 6px;
            border-radius: 9px;
            color: var(--pm-white);
            font-size: 13px;
            font-weight: 600;
            transition: background .2s;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, .10);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, .20);
        }

        .menu-badge {
            margin-left: auto;
            min-width: 22px;
            height: 22px;
            padding: 0 7px;
            border-radius: 999px;
            background: #ffffff;
            color: var(--pm-maroon);
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-user {
            padding: 18px 16px;
            border-top: 1px solid rgba(255, 255, 255, .15);
        }

        .sidebar-user-inner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px;
            margin: -6px;
            border-radius: 10px;
            transition: background .2s;
        }

        a.sidebar-user-inner:hover {
            background: rgba(255, 255, 255, .10);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--pm-white);
            color: var(--pm-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .user-info {
            min-width: 0;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
            color: var(--pm-white);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            margin-top: 3px;
            font-size: 10px;
            color: #e8bcbc;
        }

        .logout-button {
            width: 100%;
            height: 38px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background: var(--pm-white);
            color: var(--pm-maroon);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .2s;
        }

        .logout-button:hover {
            background: #f5e5e5;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 150;
        }

        /* =========================================
           MAIN & TOPBAR
        ========================================= */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            min-height: 64px;
            padding: 12px 34px;
            background: var(--pm-white);
            border-bottom: 1px solid var(--pm-border);
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid var(--pm-border);
            border-radius: 9px;
            background: var(--pm-white);
            color: var(--pm-maroon);
            font-size: 20px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--pm-text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-user {
            text-align: right;
        }

        .topbar-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #333;
        }

        .topbar-user-role {
            margin-top: 3px;
            font-size: 10px;
            color: #999;
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff0f4;
            color: var(--pm-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        /* =========================================
           PAGE
        ========================================= */
        .page {
            flex: 1;
            padding: 30px 30px 20px;
            min-width: 0;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .heading-label {
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 500;
            color: var(--pm-maroon);
        }

        .page-heading h1 {
            font-size: 28px;
            line-height: 1.15;
            margin-bottom: 6px;
        }

        .page-description {
            font-size: 14px;
            color: var(--pm-muted);
        }

        .footer {
            padding: 18px 34px 26px;
            text-align: center;
            font-size: 12px;
            color: var(--pm-muted);
        }

        /* =========================================
           KOMPONEN UMUM
        ========================================= */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 22px;
            border: none;
            border-radius: 8px;
            background: var(--pm-maroon);
            color: var(--pm-white);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-primary:hover {
            background: var(--pm-maroon-hover);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 20px;
            border: 1px solid var(--pm-border);
            border-radius: 8px;
            background: var(--pm-white);
            color: var(--pm-text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-secondary:hover {
            background: var(--pm-cream-dark);
        }

        .panel {
            background: var(--pm-white);
            border: 1px solid var(--pm-border);
            border-radius: 15px;
            overflow: hidden;
        }

        .panel-header {
            min-height: 76px;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid var(--pm-border);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
        }

        .panel-subtitle {
            margin-top: 5px;
            font-size: 12px;
            color: var(--pm-muted);
        }

        .panel-link {
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 600;
            color: var(--pm-maroon);
        }

        .panel-link:hover {
            text-decoration: underline;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        .data-table th {
            padding: 12px 14px;
            text-align: left;
            white-space: nowrap;
            font-size: 11px;
            font-weight: 600;
            color: var(--pm-muted);
            background: var(--pm-cream);
            border-bottom: 1px solid var(--pm-border);
        }

        .data-table td {
            padding: 13px 14px;
            font-size: 13px;
            color: #59453d;
            vertical-align: middle;
            border-bottom: 1px solid var(--pm-cream-dark);
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover td {
            background: #fffdf9;
        }

        /* Penyesuaian otomatis layar laptop 13"-14" agar tabel fit tanpa scroll */
        @media (max-width: 1366px) {
            .page {
                padding: 24px 22px 18px;
            }

            .data-table th,
            .data-table td {
                padding: 11px 10px;
                font-size: 12px;
            }
        }

        /* STATUS PESANAN & PEMBAYARAN */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.pending    { background: #fff3d6; color: #946200; }
        .status.processing { background: #f5e5df; color: var(--pm-maroon); }
        .status.shipped    { background: #f0eaff; color: #6845a5; }
        .status.completed  { background: #eaf8ef; color: #26864b; }
        .status.cancelled  { background: #ffeded; color: #c43838; }
        .status.paid       { background: #eaf8ef; color: #26864b; }
        .status.unpaid     { background: #fff3d6; color: #946200; }

        /* PAGINASI */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 24px;
            border-top: 1px solid var(--pm-border);
        }

        .pagination-info {
            font-size: 12px;
            color: var(--pm-muted);
        }

        .pagination-list {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            list-style: none;
        }

        .page-link {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--pm-border);
            border-radius: 8px;
            background: var(--pm-white);
            color: var(--pm-text);
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background .2s;
        }

        a.page-link:hover {
            background: var(--pm-cream-dark);
        }

        .page-link.active {
            background: var(--pm-maroon);
            border-color: var(--pm-maroon);
            color: var(--pm-white);
        }

        .page-link.disabled {
            color: #c4b8b1;
            background: var(--pm-cream);
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: var(--pm-muted);
        }

        .empty-state i {
            display: block;
            margin-bottom: 10px;
            font-size: 34px;
            color: #d9c3b8;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-success {
            background: #eaf8ef;
            border: 1px solid #bfe5cc;
            color: #1f7a45;
        }

        .alert-error {
            background: #ffeded;
            border: 1px solid #f3c2c2;
            color: #b02f2f;
        }

        .alert ul {
            margin-top: 6px;
            padding-left: 18px;
        }

        /* =========================================
           MODAL LOGOUT
        ========================================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 500;
            padding: 20px;
            background: rgba(0, 0, 0, .5);
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 380px;
            padding: 30px 26px 26px;
            border-radius: 16px;
            background: var(--pm-white);
            text-align: center;
        }

        .modal-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #fdeaea;
            color: var(--pm-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .modal-box h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .modal-box p {
            font-size: 13px;
            color: var(--pm-muted);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
        }

        .modal-actions form {
            flex: 1;
        }

        .modal-actions button {
            width: 100%;
            height: 42px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .modal-actions .cancel-button {
            flex: 1;
            border: 1px solid var(--pm-border);
            background: var(--pm-white);
            color: var(--pm-text);
        }

        .modal-actions .confirm-button {
            border: none;
            background: var(--pm-maroon);
            color: var(--pm-white);
        }

        .modal-actions .confirm-button:hover {
            background: var(--pm-maroon-hover);
        }

        /* =========================================
           RESPONSIF
        ========================================= */
        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            body.sidebar-open .sidebar-backdrop {
                display: block;
            }

            body.sidebar-open {
                overflow: hidden;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .menu-toggle {
                display: inline-flex;
            }

            .topbar {
                display: flex;
                padding: 12px 18px;
            }

            .page {
                padding: 24px 18px 16px;
            }
        }

        @media (max-width: 560px) {
            .pagination {
                padding: 14px 18px;
                justify-content: center;
            }

            .topbar-user {
                display: none;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fa-solid fa-pizza-slice"></i>
            </div>

            <div>
                <div class="brand-name">PizzaMozza</div>
                <div class="brand-subtitle">Karyawan Dashboard</div>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-title">Main Menu</div>

            <a href="{{ route('karyawan.dashboard') }}"
               class="menu-item {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('karyawan.products.index') }}"
               class="menu-item {{ request()->routeIs('karyawan.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Data Produk</span>
            </a>

            <a href="{{ route('karyawan.orders.index') }}"
               class="menu-item {{ request()->routeIs('karyawan.orders.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i>
                <span>Pesanan</span>

                @if (($pendingOrdersBadge ?? 0) > 0)
                    <span class="menu-badge" title="Pesanan menunggu diproses">
                        {{ $pendingOrdersBadge > 99 ? '99+' : $pendingOrdersBadge }}
                    </span>
                @endif
            </a>

        </nav>

        <div class="sidebar-user">
            <a href="{{ route('karyawan.profile.edit') }}"
               class="sidebar-user-inner"
               title="Profil Saya">
                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">Karyawan</div>
                </div>
            </a>

            <button type="button" class="logout-button" data-open-logout>
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </div>

    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <main class="main-content">

        <header class="topbar">
            <div class="topbar-left">
                <button type="button"
                        class="menu-toggle"
                        id="menuToggle"
                        aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>

                <span class="topbar-title">@yield('title', 'Dashboard')</span>
            </div>

            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="topbar-user-name">{{ auth()->user()->name }}</div>
                    <div class="topbar-user-role">Karyawan</div>
                </div>

                <div class="topbar-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </header>

        <div class="page">

            @if (session('success'))
                <div class="alert alert-success" role="status" data-autohide>
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        Terdapat kesalahan:
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')

        </div>

        <footer class="footer">
            © {{ date('Y') }} PizzaMozza. Semua hak dilindungi.
        </footer>

    </main>

    {{-- MODAL KONFIRMASI LOGOUT --}}
    <div class="modal-overlay" id="logoutModal" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="logoutTitle">

            <div class="modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>

            <h3 id="logoutTitle">Konfirmasi Keluar</h3>
            <p>Apakah Anda yakin ingin keluar dari akun?</p>

            <div class="modal-actions">
                <button type="button" class="cancel-button" data-close-logout>
                    Tidak
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="confirm-button">
                        Ya, Keluar
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        (function () {
            const body = document.body;
            const logoutModal = document.getElementById('logoutModal');

            // ---- Menu samping (mobile) ----
            const setSidebar = (open) => body.classList.toggle('sidebar-open', open);

            document.getElementById('menuToggle')
                .addEventListener('click', () => setSidebar(true));
            document.getElementById('sidebarBackdrop')
                .addEventListener('click', () => setSidebar(false));

            // ---- Modal logout ----
            const setLogout = (open) => {
                logoutModal.classList.toggle('show', open);
                logoutModal.setAttribute('aria-hidden', open ? 'false' : 'true');
                body.style.overflow = open ? 'hidden' : '';
            };

            document.querySelectorAll('[data-open-logout]')
                .forEach((btn) => btn.addEventListener('click', () => {
                    setSidebar(false);
                    setLogout(true);
                }));

            document.querySelectorAll('[data-close-logout]')
                .forEach((btn) => btn.addEventListener('click', () => setLogout(false)));

            logoutModal.addEventListener('click', (event) => {
                if (event.target === logoutModal) setLogout(false);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                setLogout(false);
                setSidebar(false);
            });

            // ---- Notifikasi sukses hilang sendiri ----
            document.querySelectorAll('[data-autohide]').forEach((el) => {
                setTimeout(() => {
                    el.style.transition = 'opacity .4s';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 400);
                }, 5000);
            });

            // ---- Cegah klik ganda pada tombol kirim form ----
            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || form.method.toLowerCase() === 'get') return;

                const buttons = form.querySelectorAll('button[type="submit"]');
                setTimeout(() => buttons.forEach((b) => { b.disabled = true; }), 0);
            });

            // Aktifkan lagi jika halaman dibuka lewat tombol kembali browser
            window.addEventListener('pageshow', (event) => {
                if (!event.persisted) return;
                document.querySelectorAll('button[type="submit"]:disabled')
                    .forEach((b) => { b.disabled = false; });
            });
        })();
    </script>

    @stack('scripts')

</body>

</html>