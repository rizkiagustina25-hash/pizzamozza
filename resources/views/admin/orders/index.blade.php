@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@push('styles')
<style>
    :root {
        --red: #941919;
        --red-hover: #b52d2d;
        --border: #e8e8e8;
        --text: #34241f;
        --muted: #888;
    }

    /* Pastikan sidebar & topbar bawaan layout sejajar rapi */
    aside.sidebar {
        width: 265px !important;
    }

    aside.sidebar > .brand,
    aside.sidebar > .sidebar-brand {
        height: 76px !important;
        min-height: 76px !important;
    }

    .topbar {
        height: 76px !important;
        min-height: 76px !important;
        margin: 0 !important;
        border-radius: 0 !important;
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
    }

    .content,
    .main-content {
        width: 100%;
        max-width: 100%;
    }

    .page-heading {
        margin-bottom: 24px;
    }

    .page-heading h2 {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.2;
        color: #181818;
        margin: 0;
    }

    .page-heading p {
        margin: 6px 0 0;
        color: #8a8a8a;
        font-size: 13.5px;
        line-height: 1.5;
    }

    /* ================= ALERT ================= */

    .alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 17px;
        margin-bottom: 22px;
        border: 1px solid #cdebd9;
        border-radius: 10px;
        background: #eaf8f0;
        color: #237642;
        font-size: 13px;
    }

    /* ================= FILTER PANEL ================= */

    .panel {
        background: #fff;
        border: 1px solid #e3e3e3;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .panel-header {
        min-height: 74px;
        padding: 18px 24px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .panel-header h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .panel-header p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #999;
    }

    .summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 9px;
        background: #fff5f3;
        border: 1px solid #f0d6d2;
        color: var(--red);
        font-size: 12.5px;
        font-weight: 700;
    }

    .filter-form {
        display: grid;
        grid-template-columns:
            minmax(200px, 1.5fr)
            minmax(185px, 1fr)
            minmax(175px, .9fr)
            auto auto;
        gap: 10px;
        padding: 20px 24px;
        align-items: center;
    }

    .filter-form.admin-filter-grid {
        grid-template-columns:
            minmax(160px, 1.3fr)
            minmax(145px, .85fr)
            minmax(145px, .85fr)
            minmax(135px, .8fr)
            minmax(145px, .85fr)
            auto auto;
    }

    .input,
    .select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #dedede;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #333;
        font-size: 12.5px;
        transition: .2s ease;
    }

    .input[type="date"] {
        cursor: pointer;
        color: #333;
    }

    .input:focus,
    .select:focus {
        border-color: var(--red-hover);
        box-shadow: 0 0 0 3px rgba(181, 45, 45, .08);
    }

    .filter-button,
    .reset-button {
        min-height: 42px;
        padding: 0 16px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: .2s ease;
        white-space: nowrap;
    }

    .filter-button {
        border: 0;
        background: var(--red);
        color: #fff;
    }

    .filter-button:hover {
        background: var(--red-hover);
    }

    .reset-button {
        border: 1px solid #e5d4c9;
        background: #fff;
        color: #59453d;
    }

    .reset-button:hover {
        background: #f5ebe3;
    }

    /* ================= TABLE ================= */

    .table-panel {
        background: #fff;
        border: 1px solid #e3e3e3;
        border-radius: 14px;
        overflow: hidden;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .orders-table thead {
        background: #faf3f1;
    }

    .orders-table th {
        padding: 14px 10px;
        text-align: left;
        color: #776a64;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .4px;
        border-bottom: 1px solid #eee5df;
    }

    .orders-table td {
        padding: 14px 10px;
        border-bottom: 1px solid #f0eae6;
        vertical-align: middle;
        font-size: 12px;
        word-wrap: break-word;
    }

    .orders-table th:nth-child(1), .orders-table td:nth-child(1) { width: 10.5%; }
    .orders-table th:nth-child(2), .orders-table td:nth-child(2) { width: 20%; }
    .orders-table th:nth-child(3), .orders-table td:nth-child(3) { width: 11%; }
    .orders-table th:nth-child(4), .orders-table td:nth-child(4) { width: 11.5%; }
    .orders-table th:nth-child(5), .orders-table td:nth-child(5) { width: 11.5%; }
    .orders-table th:nth-child(6), .orders-table td:nth-child(6) { width: 12.5%; }
    .orders-table th:nth-child(7), .orders-table td:nth-child(7) { width: 12.5%; }
    .orders-table th:nth-child(8), .orders-table td:nth-child(8) { width: 10.5%; text-align: center; }

    .orders-table tbody tr {
        transition: background .15s ease;
    }

    .orders-table tbody tr:nth-child(even) {
        background: #fcf9f8;
    }

    .orders-table tbody tr:hover {
        background: #fff1ef;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-number {
        color: var(--red);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .customer {
        margin-bottom: 3px;
        color: #333;
        font-size: 12.5px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .customer-email {
        color: #999;
        font-size: 10.5px;
        overflow-wrap: anywhere;
    }

    .product-count {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #66564e;
        white-space: nowrap;
    }

    .product-count i {
        color: var(--red-hover);
    }

    .total {
        color: #29201d;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ================= STATUS ================= */

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff2ca;
        color: #a66f00;
    }

    .status-processing {
        background: #e6f2ff;
        color: #2773ad;
    }

    .status-shipped {
        background: #fff0d7;
        color: #c47a00;
    }

    .status-completed {
        background: #e4f7eb;
        color: #27814c;
    }

    .status-cancelled {
        background: #eee;
        color: #666;
    }

    .payment-paid {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #27814c;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-pending {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #b77b00;
        font-weight: 700;
        white-space: nowrap;
    }

    .date-text {
        color: #655b56;
        font-size: 11px;
        line-height: 1.5;
        white-space: nowrap;
    }

    .detail-button {
        min-height: 33px;
        padding: 0 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        border: 1px solid var(--red);
        border-radius: 8px;
        color: var(--red);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .detail-button:hover {
        background: var(--red);
        color: #fff;
    }

    .empty {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: #fff0f0;
        color: var(--red);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .empty strong {
        display: block;
        color: #34241f;
        font-size: 15px;
    }

    .empty p {
        margin-top: 8px;
        color: #999;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 1280px) {
        .filter-form,
        .filter-form.admin-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .search-input {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 1024px) {
        .orders-table {
            table-layout: auto;
            min-width: 780px;
        }
    }

    @media (max-width: 600px) {
        .filter-form,
        .filter-form.admin-filter-grid {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .search-input {
            grid-column: auto;
        }

        .panel-header {
            padding: 17px;
        }

    }


        tbody tr {
            transition: background .15s ease;
        }

        tbody tr:nth-child(even) {
            background: #fcf9f8;
        }

        tbody tr:hover {
            background: #fff1ef;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .order-number {
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .customer {
            max-width: 190px;
            margin-bottom: 5px;
            color: #333;
            font-size: 12px;
            font-weight: 700;
        }

        .customer-email {
            color: #999;
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .product-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #66564e;
            white-space: nowrap;
        }

        .product-count i {
            color: var(--red-hover);
        }

        .total {
            color: #29201d;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* =====================================
           STATUS
        ===================================== */

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff2ca;
            color: #a66f00;
        }

        .status-processing {
            background: #e6f2ff;
            color: #2773ad;
        }

        .status-shipped {
            background: #fff0d7;
            color: #c47a00;
        }

        .status-completed {
            background: #e4f7eb;
            color: #27814c;
        }

        .status-cancelled {
            background: #eee;
            color: #666;
        }

        .payment-paid {
            color: #27814c;
            font-weight: 700;
            white-space: nowrap;
        }

        .payment-pending {
            color: #b77b00;
            font-weight: 700;
            white-space: nowrap;
        }

        .date-text {
            color: #655b56;
            font-size: 11px;
            line-height: 1.7;
            white-space: nowrap;
        }

        /* =====================================
           DETAIL BUTTON
        ===================================== */

        .detail-button {
            min-height: 35px;
            padding: 0 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 1px solid var(--red);
            border-radius: 8px;
            color: var(--red);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s ease;
        }

        .detail-button:hover {
            background: var(--red);
            color: #fff;
        }

        /* =====================================
           EMPTY STATE
        ===================================== */

        .empty {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 17px;
            border-radius: 50%;
            background: #fff0f0;
            color: var(--red);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .empty strong {
            display: block;
            color: #34241f;
            font-size: 15px;
        }

        .empty p {
            margin-top: 8px;
            color: #999;
            font-size: 12px;
            line-height: 1.6;
        }

        /* =====================================
           LOGOUT MODAL
        ===================================== */

        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 15, 15, .55);
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-dialog {
            width: 100%;
            max-width: 380px;
            padding: 30px 25px;
            text-align: center;
            background: #fffaf3;
            border: 1px solid #f0e1d5;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
            animation: popupFadeIn .2s ease;
        }

        .logout-modal-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f8e5e2;
            color: var(--red);
            font-size: 28px;
        }

        .logout-dialog h3 {
            margin-bottom: 10px;
            color: #34241f;
            font-size: 21px;
        }

        .logout-dialog p {
            margin-bottom: 24px;
            color: #81716a;
            font-size: 13px;
            line-height: 1.6;
        }

        .logout-modal-actions {
            display: flex;
            gap: 10px;
        }

        .logout-modal-actions button {
            flex: 1;
            min-height: 42px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .cancel-logout {
            border: 1px solid #e5d4c9;
            background: #fff;
            color: #59453d;
        }

        .cancel-logout:hover {
            background: #f5ebe3;
        }

        .confirm-logout {
            border: none;
            background: var(--red);
            color: #fff;
        }

        .confirm-logout:hover {
            background: var(--red-hover);
        }

        @keyframes popupFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1250px) {
            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .search-input {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 220px;
            }

            .main-wrapper {
                margin-left: 220px;
            }

            .content {
                padding: 25px 20px 40px;
            }

            .topbar {
                padding: 12px 20px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .admin-layout {
                display: block;
            }

            .sidebar-menu {
                padding: 12px 15px;
            }

            .sidebar-bottom {
                margin-top: 0;
            }

            .topbar {
                padding: 12px 15px;
            }

            .topbar-title {
                font-size: 11px;
            }

            .content {
                padding: 22px 14px 35px;
            }

            .page-heading h2 {
                font-size: 25px;
            }

            .filter-form {
                grid-template-columns: 1fr;
                padding: 16px;
            }

            .search-input {
                grid-column: auto;
            }

            .panel-header {
                padding: 17px;
            }

            .table-panel {
                border-radius: 10px;
            }
        }
    </style>
@endpush

@section('content')
@php
    $isAdmin = auth()->user()->role === 'admin';
    $ordersRoute = $isAdmin ? route('admin.orders.index') : route('karyawan.orders.index');
    $minDate = $isAdmin ? '' : now()->subMonth()->format('Y-m-d');
    $maxDate = now()->format('Y-m-d');
    $hasActiveFilter = request()->hasAny(['search', 'period', 'date', 'status', 'payment_status']) &&
        (request('search') || request('period') || request('date') || request('status') || request('payment_status'));
@endphp

    {{-- PAGE HEADING --}}
    <div class="page-heading">
        <h2>Kelola Pesanan</h2>
        <p>
            {{ $isAdmin
                ? 'Lihat, cari, dan pantau seluruh pesanan pelanggan PizzaMozza.'
                : 'Lihat, cari, dan pantau penjualan hari ini atau pesanan 1 bulan terakhir.' }}
        </p>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert" role="status">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert"
            role="alert"
            style="background:#fff0ef;border-color:#efc5c2;color:#9b2424;">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin:8px 0 0 18px;line-height:1.7;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- FILTER PANEL --}}
    <section class="panel">
        <div class="panel-header">
            <div>
                <h3>
                    <i class="bi bi-funnel"></i>
                    Pencarian dan Filter
                </h3>
                <p>
                    {{ $isAdmin
                        ? 'Temukan pesanan berdasarkan pelanggan, periode, tanggal, status, atau pembayaran.'
                        : 'Cari penjualan hari ini atau pilih tanggal pada kalender (maksimal 1 bulan terakhir).' }}
                </p>
            </div>

            <div class="summary-pill">
                <i class="bi bi-receipt-cutoff"></i>
                <span>
                    {{ $orders->count() }} Pesanan Â· Rp{{ number_format($orders->sum('total_price'), 0, ',', '.') }}
                </span>
            </div>
        </div>

        <form action="{{ $ordersRoute }}"
            method="GET"
            class="filter-form {{ $isAdmin ? 'admin-filter-grid' : '' }}">

            <input type="text"
                name="search"
                class="input search-input"
                value="{{ request('search') }}"
                placeholder="Cari nama pelanggan / ID pesanan..."
                aria-label="Cari pesanan">

            <select name="period"
                id="periodSelect"
                class="select"
                aria-label="Filter periode penjualan"
                onchange="handlePeriodChange(this)">
                <option value="">Semua Pesanan {{ $isAdmin ? '' : '(1 Bulan Terakhir)' }}</option>
                <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>
                    Penjualan Hari Ini
                </option>
            </select>

            <input type="date"
                name="date"
                id="datePickerInput"
                class="input"
                value="{{ request('date') }}"
                @if($minDate) min="{{ $minDate }}" @endif
                max="{{ $maxDate }}"
                aria-label="Pilih tanggal pesanan"
                title="Pilih tanggal pesanan dari kalender"
                onchange="handleDateChange(this)">

            @if($isAdmin)
                <select name="status"
                    class="select"
                    aria-label="Filter status pesanan">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Dikirim</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <select name="payment_status"
                    class="select"
                    aria-label="Filter status pembayaran">
                    <option value="">Semua Pembayaran</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                </select>
            @endif

            <button type="submit" class="filter-button">
                <i class="bi bi-search"></i>
                Filter
            </button>

            <a href="{{ $ordersRoute }}" class="reset-button">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>
        </form>
    </section>

    {{-- ORDERS TABLE --}}
    <section class="table-panel">
        <div class="panel-header">
            <div>
                <h3>
                    <i class="bi bi-receipt"></i>
                    Daftar Pesanan
                </h3>
                <p>
                    @if(request('period') === 'today')
                        Menampilkan daftar penjualan hari ini ({{ now()->format('d/m/Y') }}).
                    @elseif(request('date'))
                        Menampilkan daftar pesanan tanggal {{ \Carbon\Carbon::parse(request('date'))->format('d/m/Y') }}.
                    @else
                        Informasi pesanan pelanggan yang tercatat di sistem.
                    @endif
                </p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>PESANAN</th>
                        <th>PELANGGAN</th>
                        <th>PRODUK</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th>PEMBAYARAN</th>
                        <th>TANGGAL</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <div class="order-number">
                                    #PM{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                </div>
                            </td>
                            <td>
                                <div class="customer">{{ $order->user->name ?? 'Pelanggan' }}</div>
                                <div class="customer-email">{{ $order->user->email ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="product-count">
                                    <i class="bi bi-bag"></i>
                                    {{ $order->items->count() }} produk
                                </span>
                            </td>
                            <td>
                                <div class="total">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                @if($order->status === 'pending')
                                    <span class="status status-pending">Menunggu</span>
                                @elseif($order->status === 'processing')
                                    <span class="status status-processing">Diproses</span>
                                @elseif($order->status === 'shipped')
                                    <span class="status status-shipped">Dikirim</span>
                                @elseif($order->status === 'completed')
                                    <span class="status status-completed">Selesai</span>
                                @else
                                    <span class="status status-cancelled">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="payment-paid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Dibayar
                                    </span>
                                @else
                                    <span class="payment-pending">
                                        <i class="bi bi-clock"></i>
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="date-text">
                                    {{ $order->created_at->format('d/m/Y') }}
                                    <br>
                                    {{ $order->created_at->format('H:i') }} WIB
                                </div>
                            </td>
                            <td>
                                <a href="{{ $isAdmin
                                    ? route('admin.orders.show', $order->id)
                                    : route('karyawan.orders.show', $order->id) }}"
                                    class="detail-button">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty">
                                    <div class="empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>
                                    <strong>
                                        {{ $hasActiveFilter ? 'Pesanan Tidak Ditemukan' : 'Belum Ada Pesanan' }}
                                    </strong>
                                    <p>
                                        {{ $hasActiveFilter
                                            ? 'Tidak ada pesanan pada tanggal atau kriteria pencarian tersebut.'
                                            : 'Pesanan pelanggan akan muncul di halaman ini.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

<script>
    function handlePeriodChange(selectEl) {
        const dateInput = document.getElementById('datePickerInput');
        if (selectEl.value === 'today' && dateInput) {
            dateInput.value = '';
        }
    }

    function handleDateChange(dateEl) {
        const periodSelect = document.getElementById('periodSelect');
        if (dateEl.value && periodSelect) {
            periodSelect.value = '';
        }
    }
</script>
@endsection
