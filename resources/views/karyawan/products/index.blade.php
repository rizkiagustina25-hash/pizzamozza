<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Produk - PizzaMozza</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pm-maroon: #941919;
            --pm-maroon-hover: #b52d2d;
            --pm-cream: #fffaf3;
            --pm-cream-dark: #f5ebe3;
            --pm-border: #f0e1d5;
            --pm-text: #34241f;
            --pm-muted: #81716a;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--pm-cream);
            color: var(--pm-text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================================
           SIDEBAR - KONSISTEN & TERKUNCI
        ========================================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 265px;
            background: var(--pm-maroon);
            color: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
            border-right: none;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            user-select: none;
        }

        .sidebar a {
            text-decoration: none;
            color: inherit;
        }

        /* BRAND */

        .sidebar-brand {
            height: 88px;
            padding: 18px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--pm-maroon-hover);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .brand-text {
            min-width: 0;
        }

        .brand-name {
            margin: 0;
            font-size: 22px;
            line-height: 1.15;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.3px;
        }

        .brand-subtitle {
            margin-top: 3px;
            font-size: 11px;
            line-height: 1.2;
            color: #f2cccc;
        }

        /* MENU */

        .sidebar-menu {
            padding: 24px 15px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            overflow-y: auto;
        }

        .menu-title {
            font-size: 10px;
            font-weight: 700;
            line-height: 1.2;
            color: #e8bcbc;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin: 0 0 6px 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            height: 45px;
            padding: 0 14px;
            margin: 0;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            transition: background-color 0.15s ease;
        }

        .menu-item:hover,
        .menu-item.active,
        .menu-item:focus,
        .menu-item:active {
            background: var(--pm-maroon-hover);
            color: #ffffff;
            padding: 0 14px;
            font-size: 13px;
            font-weight: 600;
            transform: none;
            outline: none;
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            line-height: 1;
        }

        .menu-label {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* PROFIL DAN LOGOUT */

        .sidebar-user {
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding: 18px 16px;
            flex-shrink: 0;
        }

        .sidebar-user-inner {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--pm-maroon-hover);
            color: #ffffff;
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
            line-height: 1.3;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 10px;
            line-height: 1.2;
            color: #e8bcbc;
            margin-top: 3px;
        }

        .logout-button {
            width: 100%;
            height: 38px;
            margin-top: 15px;
            padding: 0 12px;
            border: 1px solid #ffffff;
            border-radius: 8px;
            background: #ffffff;
            color: var(--pm-maroon);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.15s ease;
        }

        .logout-button:hover {
            background: #f5e5e5;
            color: var(--pm-maroon);
        }

        /* MAIN */
        .main-wrapper {
            margin-left: 265px;
            min-height: 100vh;
        }

        /* TOPBAR */
        .topbar {
            min-height: 72px;
            padding: 12px 34px;
            background: #ffffff;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-title {
            font-size: 13px;
            color: #777;
        }

        .topbar-admin {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-admin-info {
            text-align: right;
        }

        .topbar-admin-info strong {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #333;
        }

        .topbar-admin-info span {
            display: block;
            margin-top: 3px;
            font-size: 10px;
            color: #999;
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff0f4;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pm-maroon);
            font-size: 16px;
        }

        /* CONTENT */
        .content {
            padding: 35px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .heading-label {
            color: var(--pm-maroon);
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .page-heading h1 {
            font-size: 28px;
            font-weight: bold;
            color: var(--pm-text);
        }

        .page-heading p {
            color: var(--pm-muted);
            font-size: 14px;
            margin-top: 6px;
        }

        /* ALERT */
        .success-alert {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #15803d;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .error-alert {
            background: #fff0ef;
            border: 1px solid #efc5c2;
            color: #9b2424;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        /* FILTER */
        .filter-card {
            background: #ffffff;
            border: 1px solid var(--pm-border);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-input,
        .filter-select {
            min-height: 42px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0 13px;
            font-size: 13px;
            color: #444;
            background: #ffffff;
            outline: none;
        }

        .filter-input {
            flex: 1;
            min-width: 200px;
        }

        .filter-input:focus,
        .filter-select:focus {
            border-color: var(--pm-maroon);
        }

        .filter-select {
            min-width: 170px;
        }

        .filter-button,
        .reset-button {
            min-height: 42px;
            padding: 0 18px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .filter-button {
            background: var(--pm-maroon);
            color: #ffffff;
        }

        .filter-button:hover {
            background: var(--pm-maroon-hover);
        }

        .reset-button {
            background: #f0f0f0;
            color: #555;
        }

        .reset-button:hover {
            background: #e3e3e3;
        }

        /* TABLE */
        .table-card {
            background: #ffffff;
            border: 1px solid var(--pm-border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .table-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--pm-border);
        }

        .table-card-header h2 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .table-card-header p {
            font-size: 13px;
            color: #888;
            margin-top: 5px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .product-table thead {
            background: var(--pm-cream);
        }

        .product-table th {
            padding: 17px 22px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
            color: #555;
            white-space: nowrap;
        }

        .product-table td {
            padding: 17px 22px;
            border-bottom: 1px solid var(--pm-cream-dark);
            font-size: 14px;
            color: #555;
            vertical-align: middle;
        }

        .product-table tbody tr:hover {
            background: #fffafa;
        }

        .product-table tbody tr:last-child td {
            border-bottom: none;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fce8e8;
            color: var(--pm-maroon);
            font-size: 12px;
            font-weight: 600;
        }

        .stock-available {
            display: inline-block;
            padding: 6px 12px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .stock-empty {
            display: inline-block;
            padding: 6px 12px;
            background: #fee2e2;
            color: #dc2626;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px !important;
        }

        .empty-state i {
            font-size: 42px;
            color: #c9a0a0;
            display: block;
            margin-bottom: 12px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: var(--pm-muted);
            font-size: 12px;
            margin-top: 30px;
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 15px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0,0,0,.15);
            animation: modalFade .2s ease;
        }

        @keyframes modalFade {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-icon {
            width: 58px;
            height: 58px;
            background: #fce8e8;
            color: var(--pm-maroon);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 16px;
        }

        .modal-box h3 {
            font-size: 19px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .modal-box p {
            color: #888;
            font-size: 13px;
            margin-bottom: 23px;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .modal-actions button {
            flex: 1;
            padding: 11px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .cancel-button {
            background: #f3f4f6;
            color: #555;
            border: none;
        }

        .cancel-button:hover {
            background: #e5e7eb;
        }

        .confirm-button {
            background: var(--pm-maroon);
            color: #ffffff;
            border: none;
        }

        .confirm-button:hover {
            background: var(--pm-maroon-hover);
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .sidebar {
                width: 220px;
            }

            .main-wrapper {
                margin-left: 220px;
            }

            .content {
                padding: 20px;
            }

            .topbar {
                padding: 12px 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar-brand {
                height: 88px;
            }

            .sidebar-user {
                position: static;
                margin-top: 0;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .topbar {
                padding: 12px 16px;
            }

            .content {
                padding: 20px 12px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-input,
            .filter-select,
            .filter-button,
            .reset-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR KARYAWAN --}}
    <aside class="sidebar">

        <!-- BRAND -->
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fa-solid fa-pizza-slice"></i>
            </div>

            <div class="brand-text">
                <div class="brand-name">PizzaMozza</div>
                <div class="brand-subtitle">Karyawan Dashboard</div>
            </div>
        </div>

        <!-- MENU -->
        <nav class="sidebar-menu">
            <div class="menu-title">MAIN MENU</div>

            <a href="{{ route('karyawan.dashboard') }}"
               class="menu-item {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">
                    <i class="bi bi-grid-fill"></i>
                </span>
                <span class="menu-label">Dashboard</span>
            </a>

            <a href="{{ route('karyawan.products.index') }}"
               class="menu-item {{ request()->routeIs('karyawan.products.*') ? 'active' : '' }}">
                <span class="menu-icon">
                    <i class="bi bi-box-seam"></i>
                </span>
                <span class="menu-label">Data Produk</span>
            </a>

            <a href="{{ route('karyawan.orders.index') }}"
               class="menu-item {{ request()->routeIs('karyawan.orders.*') ? 'active' : '' }}">
                <span class="menu-icon">
                    <i class="bi bi-bag-check"></i>
                </span>
                <span class="menu-label">Pesanan</span>
            </a>
        </nav>

        <!-- PROFIL DAN LOGOUT -->
        <div class="sidebar-user">
            <div class="sidebar-user-inner">
                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="user-info">
                    <div class="user-name">
                        {{ auth()->user()->name ?? 'Karyawan PizzaMozza' }}
                    </div>
                    <div class="user-role">Karyawan</div>
                </div>
            </div>

            <button type="button"
                    class="logout-button"
                    onclick="openLogoutModal()">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <div class="main-wrapper">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-title">
               
            </div>

            <div class="topbar-admin">
                <div class="topbar-admin-info">
                    <strong>
                        {{ auth()->user()->name ?? 'Karyawan PizzaMozza' }}
                    </strong>
                    <span>Karyawan</span>
                </div>

                <div class="topbar-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="content">

            {{-- PAGE HEADING --}}
            <div class="page-heading">
                <div>
                    <div class="heading-label">
                        Management
                    </div>

                    <h1>Data Produk</h1>

                    <p>
                        Lihat informasi produk dan varian PizzaMozza.
                    </p>
                </div>

                <button type="button" onclick="openProductModal()"
                        class="filter-button" style="min-height:46px; padding:0 20px;">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Produk
                </button>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="success-alert" role="status">
                    <i class="bi bi-check-circle-fill mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="error-alert" role="alert">
                    <i class="bi bi-exclamation-circle-fill mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-alert" role="alert">
                    <p class="font-semibold mb-2">
                        Terdapat kesalahan:
                    </p>

                    <ul class="list-disc list-inside space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FILTER PRODUK --}}
            <div class="filter-card">
                <form action="{{ route('karyawan.products.index') }}"
                      method="GET"
                      class="filter-form">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama produk..."
                        class="filter-input">

                    <select name="category" class="filter-select">
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category }}"
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ ucfirst($category) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="filter-button">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('karyawan.products.index') }}"
                       class="reset-button">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                </form>
            </div>

            {{-- TABEL PRODUK --}}
            <div class="table-card">
                <div class="table-card-header">
                    <h2>
                        <i class="bi bi-box-seam text-[#941919] mr-1"></i>
                        Daftar Produk
                    </h2>

                    <p>
                        Berikut daftar produk yang tersedia di PizzaMozza.
                    </p>
                </div>

                <div class="table-wrapper">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Varian</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    {{-- FOTO PRODUK --}}
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ asset('image/' . basename($product->image)) }}"
                                                 alt="{{ $product->name }}"
                                                 style="width:58px;height:58px;object-fit:cover;border-radius:10px;"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <span style="display:none;width:58px;height:58px;border-radius:10px;background:#fce8e8;color:#941919;align-items:center;justify-content:center;">
                                                <i class="bi bi-image"></i>
                                            </span>
                                        @else
                                            <span style="display:flex;width:58px;height:58px;border-radius:10px;background:#fce8e8;color:#941919;align-items:center;justify-content:center;">
                                                <i class="bi bi-image"></i>
                                            </span>
                                        @endif
                                    </td>

                                    {{-- NAMA PRODUK --}}
                                    <td>
                                        <div>
                                            <p class="font-bold text-gray-800">
                                                {{ $product->name }}
                                            </p>

                                            <p class="text-sm text-gray-500 mt-1">
                                                ID Produk: {{ $product->id }}
                                            </p>
                                        </div>
                                    </td>

                                    {{-- KATEGORI --}}
                                    <td>
                                        <span class="category-badge">
                                            {{ ucfirst($product->category) }}
                                        </span>
                                    </td>

                                    {{-- HARGA --}}
                                    <td class="font-semibold whitespace-nowrap">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    {{-- STOK --}}
                                    <td>
                                        @if ($product->stock > 0)
                                            <span class="stock-available">
                                                {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="stock-empty">
                                                Habis
                                            </span>
                                        @endif
                                    </td>

                                    {{-- VARIAN --}}
                                    <td>
                                        @if ($product->variants->count() > 0)
                                            <div class="space-y-2">
                                                @foreach ($product->variants as $variant)
                                                    <div class="text-sm text-gray-600">
                                                        <span class="font-medium">
                                                            {{ $variant->name }}
                                                        </span>

                                                        <span class="text-gray-400 mx-1">
                                                            —
                                                        </span>

                                                        <span>
                                                            Rp {{ number_format($variant->price, 0, ',', '.') }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Tidak ada varian
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="bi bi-box-seam"></i>

                                        <p class="font-bold text-gray-700">
                                            Belum ada produk.
                                        </p>

                                        <p class="text-gray-400 text-sm mt-1">
                                            Data produk belum tersedia di PizzaMozza.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t text-sm text-gray-500">
                    Total produk: {{ $products->count() }}
                </div>
            </div>

            {{-- FOOTER --}}
            <footer class="footer">
                © {{ date('Y') }} PizzaMozza. All rights reserved.
            </footer>

        </main>
    </div>

    {{-- MODAL TAMBAH PRODUK --}}
    <div id="productModal" class="modal-overlay" onclick="closeProductModal()">
        <div class="modal-box" style="max-width:760px;max-height:90vh;overflow-y:auto;text-align:left;" onclick="event.stopPropagation()">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div>
                    <h3 style="font-size:21px;margin:0;">Tambah Produk Baru</h3>
                    <p style="margin:5px 0 0;color:#888;font-size:13px;">Lengkapi informasi produk PizzaMozza.</p>
                </div>
                <button type="button" onclick="closeProductModal()" style="border:0;background:#f3f4f6;border-radius:8px;width:36px;height:36px;cursor:pointer;font-size:20px;">×</button>
            </div>

            <form action="{{ route('karyawan.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                    <div style="grid-column:1/-1;">
                        <label class="block text-sm font-semibold mb-1">Nama Produk <span style="color:#b91c1c">*</span></label>
                        <input name="name" value="{{ old('name') }}" required maxlength="255" class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: Pizza Mozzarella">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Kategori <span style="color:#b91c1c">*</span></label>
                        <select name="category" required class="w-full border rounded-lg px-3 py-2">
                            <option value="">Pilih kategori</option>
                            <option value="Pizza" @selected(old('category') == 'Pizza')>Pizza</option>
                            <option value="Snack" @selected(old('category') == 'Snack')>Snack</option>
                            <option value="Paket" @selected(old('category') == 'Paket')>Paket Hemat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Harga Dasar (Rp) <span style="color:#b91c1c">*</span></label>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" step="1" required class="w-full border rounded-lg px-3 py-2" placeholder="30000">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Stok <span style="color:#b91c1c">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required class="w-full border rounded-lg px-3 py-2" placeholder="10">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Foto Produk</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full border rounded-lg px-3 py-2">
                        <small style="color:#888;">JPG, PNG, WEBP. Maksimal 2 MB.</small>
                    </div>
                    <div style="grid-column:1/-1;">
                        <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2" placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
                    <button type="button" onclick="closeProductModal()" class="cancel-button" style="padding:10px 18px;">Batal</button>
                    <button type="submit" class="confirm-button" style="padding:10px 20px;">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL LOGOUT --}}
    <div id="logoutModal" class="modal-overlay" onclick="closeLogoutModal()">
        <div class="modal-box" onclick="event.stopPropagation()">
            <div class="modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <h3>Keluar dari Akun?</h3>
            <p>Apakah Anda yakin ingin keluar dari halaman karyawan PizzaMozza?</p>
            <div class="modal-actions">
                <button type="button" class="cancel-button" onclick="closeLogoutModal()">Batal</button>
                <form action="{{ route('logout') }}" method="POST" style="flex:1;margin:0;">
                    @csrf
                    <button type="submit" class="confirm-button" style="width:100%;">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openProductModal() {
            const modal = document.getElementById('productModal');
            if (modal) modal.classList.add('show');
        }

        function closeProductModal() {
            const modal = document.getElementById('productModal');
            if (modal) modal.classList.remove('show');
        }

        function openLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) modal.classList.add('show');
        }

        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            if (modal) modal.classList.remove('show');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeProductModal();
                closeLogoutModal();
            }
        });
    </script>

</body>
</html>