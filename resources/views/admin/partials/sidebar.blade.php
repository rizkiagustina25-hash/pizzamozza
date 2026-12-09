<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    :root {
        --red: #941919;
        --red-hover: #b52d2d;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 265px;
        background: var(--red);
        display: flex;
        flex-direction: column;
        z-index: 100;
        font-family: Arial, Helvetica, sans-serif;
    }

    .sidebar a,
    .sidebar a:hover,
    .sidebar a:focus,
    .sidebar a:visited {
        text-decoration: none !important;
    }

    /* =====================================
       BRAND
    ===================================== */

    .brand {
        height: 88px;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 11px;
        border-bottom: 1px solid rgba(255, 255, 255, .15);
    }

    .brand-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--red-hover);
        color: #fff;
        font-size: 20px;
        flex-shrink: 0;
    }

    .brand-content h1 {
        color: #fff;
        font-size: 23px;
        font-weight: 700;
        line-height: 1.1;
    }

    .brand-content p {
        margin-top: 4px;
        font-size: 11px;
        color: #f5dede;
    }

    /* =====================================
       SIDEBAR MENU
    ===================================== */

    .sidebar-menu {
        padding: 24px 15px;
    }

    .menu-title {
        margin: 0 12px 12px;
        font-size: 10px;
        font-weight: 700;
        color: #f5dede;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .menu-list {
        list-style: none;
    }

    .menu-item {
        margin-bottom: 5px;
    }

    .menu-link {
        min-height: 45px;
        padding: 0 14px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .menu-link:hover,
    .menu-link.active {
        background: var(--red-hover);
        color: #fff;
    }

    .menu-icon {
        width: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    /* =====================================
       SIDEBAR PROFILE
    ===================================== */

    .sidebar-bottom {
        margin-top: auto;
        padding: 18px 16px;
        border-top: 1px solid rgba(255, 255, 255, .15);
    }

    .admin-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 15px;
        padding: 5px 6px;
    }

    .admin-avatar {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 50%;
        background: var(--red-hover);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 17px;
    }

    .admin-info {
        min-width: 0;
    }

    .admin-info strong {
        display: block;
        font-size: 12px;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-info span {
        display: block;
        margin-top: 4px;
        font-size: 10px;
        color: #f5dede;
    }

    .logout-button {
        width: 100%;
        height: 38px;
        border: 1px solid rgba(255, 255, 255, .4);
        border-radius: 8px;
        background: #fff;
        color: var(--red);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
    }

    .logout-button:hover {
        background: #f5dede;
    }
</style>

{{-- SIDEBAR --}}
<aside class="sidebar">

    {{-- BRAND --}}
    <div class="brand">

        <div class="brand-icon">
            <i class="fa-solid fa-pizza-slice"></i>
        </div>

        <div class="brand-content">
            <h1>PizzaMozza</h1>

            <p>
                {{ auth()->user()->role === 'admin'
                    ? 'Admin Dashboard'
                    : 'Karyawan Dashboard' }}
            </p>
        </div>

    </div>

    {{-- MENU --}}
    <nav class="sidebar-menu">

        <div class="menu-title">Main Menu</div>

        <ul class="menu-list">

            @if(auth()->user()->role === 'admin')

                <li class="menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <span class="menu-icon">
                            <i class="bi bi-grid-1x2"></i>
                        </span>

                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{ route('admin.employees.index') }}"
                        class="menu-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">

                        <span class="menu-icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <span>Data Karyawan</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{ route('admin.customers.index') }}"
                        class="menu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

                        <span class="menu-icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <span>Data Pelanggan</span>
                    </a>
                </li>

            @else

                <li class="menu-item">
                    <a href="{{ route('karyawan.dashboard') }}"
                        class="menu-link {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">

                        <span class="menu-icon">
                            <i class="bi bi-grid-1x2"></i>
                        </span>

                        <span>Dashboard</span>
                    </a>
                </li>

            @endif

            <li class="menu-item">

                <a href="{{ auth()->user()->role === 'admin'
                    ? route('admin.products.index')
                    : route('karyawan.products.index') }}"
                    class="menu-link {{ request()->routeIs('admin.products.*', 'karyawan.products.*') ? 'active' : '' }}">

                    <span class="menu-icon">
                        <i class="bi bi-box-seam"></i>
                    </span>

                    <span>Data Produk</span>
                </a>

            </li>

            <li class="menu-item">

                <a href="{{ auth()->user()->role === 'admin'
                    ? route('admin.orders.index')
                    : route('karyawan.orders.index') }}"
                    class="menu-link {{ request()->routeIs('admin.orders.*', 'karyawan.orders.*') ? 'active' : '' }}">

                    <span class="menu-icon">
                        <i class="bi bi-receipt"></i>
                    </span>

                    <span>Pesanan</span>
                </a>

            </li>

            {{-- LAPORAN PENJUALAN KHUSUS ADMIN --}}
            @if(auth()->user()->role === 'admin')

                <li class="menu-item">

                    <a href="{{ route('admin.sales-report.index') }}"
                        class="menu-link {{ request()->routeIs('admin.sales-report.*') ? 'active' : '' }}">

                        <span class="menu-icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </span>

                        <span>Laporan Penjualan</span>
                    </a>

                </li>

                <li class="menu-item">

                    <a href="{{ route('admin.saw.index') }}"
                        class="menu-link {{ request()->routeIs('admin.saw.*') ? 'active' : '' }}">

                        <span class="menu-icon">
                            <i class="bi bi-award"></i>
                        </span>

                        <span>Best Seller</span>
                    </a>

                </li>

            @endif

        </ul>

    </nav>

    {{-- PROFILE DAN LOGOUT --}}
    <div class="sidebar-bottom">

        <div class="admin-profile">

            <div class="admin-avatar">
                <i class="bi bi-person"></i>
            </div>

            <div class="admin-info">

                <strong>
                    {{ auth()->user()->name ?? 'Pengguna PizzaMozza' }}
                </strong>

                <span>
                    {{ auth()->user()->role === 'admin'
                        ? 'Administrator'
                        : 'Karyawan' }}
                </span>

            </div>

        </div>

        <form action="{{ route('logout') }}"
            method="POST"
            id="logoutForm">

            @csrf

            <button type="button"
                class="logout-button"
                onclick="openLogoutModal()">

                <i class="bi bi-box-arrow-right"></i>
                Keluar

            </button>

        </form>

    </div>

</aside>
