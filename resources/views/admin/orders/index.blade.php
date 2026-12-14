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
        border: 1px solid #e6e0dc;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .02);
    }

    .panel-header {
        min-height: 72px;
        padding: 18px 24px;
        border-bottom: 1px solid #f0ece9;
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
        gap: 8px;
        color: #231f1e;
    }

    .panel-header h3 i {
        color: var(--red);
    }

    .panel-header p {
        margin: 4px 0 0;
        font-size: 12.5px;
        color: #8a817c;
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
        padding: 20px 24px;
        background: #fcfaf9;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .filter-search-row {
        position: relative;
        width: 100%;
    }

    .filter-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9b918c;
        font-size: 14px;
        pointer-events: none;
    }

    .filter-search-row .input {
        padding-left: 38px;
    }

    .filter-fields-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .filter-fields-row.karyawan-fields {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-label {
        font-size: 11px;
        font-weight: 700;
        color: #6e625c;
        letter-spacing: .2px;
    }

    .input,
    .select {
        width: 100%;
        height: 41px;
        padding: 0 12px;
        border: 1px solid #dfd7d2;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #2e2927;
        font-size: 13px;
        transition: .2s ease;
    }

    .input[type="date"] {
        cursor: pointer;
        color: #2e2927;
    }

    .input:focus,
    .select:focus {
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(148, 25, 25, .09);
    }

    .filter-actions-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 4px;
    }

    .filter-button,
    .reset-button {
        height: 40px;
        padding: 0 20px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 13px;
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
        border: 1px solid #ded5cf;
        background: #fff;
        color: #59453d;
    }

    .reset-button:hover {
        background: #f5ebe3;
        border-color: #d2c3ba;
    }

    /* ================= TABLE ================= */

    .table-panel {
        background: #fff;
        border: 1px solid #e6e0dc;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .02);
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

    /* ================= RESPONSIVE ================= */

    @media (max-width: 1100px) {
        .filter-fields-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 1024px) {
        .orders-table {
            table-layout: auto;
            min-width: 780px;
        }
    }

    @media (max-width: 600px) {
        .filter-form {
            padding: 16px;
        }

        .filter-fields-row,
        .filter-fields-row.karyawan-fields {
            grid-template-columns: 1fr;
        }

        .filter-actions-row {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .panel-header {
            padding: 17px;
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
                    {{ $orders->count() }} Pesanan · Rp{{ number_format($orders->sum('total_price'), 0, ',', '.') }}
                </span>
            </div>
        </div>

        <form action="{{ $ordersRoute }}" method="GET" class="filter-form">

            {{-- BARIS 1: PENCARIAN --}}
            <div class="filter-search-row">
                <i class="bi bi-search filter-search-icon"></i>
                <input type="text"
                    name="search"
                    class="input"
                    value="{{ request('search') }}"
                    placeholder="Cari nama pelanggan atau ID pesanan (contoh: #PM000012)..."
                    aria-label="Cari pesanan">
            </div>

            {{-- BARIS 2: 4 FILTER SEJAJAR --}}
            <div class="filter-fields-row {{ $isAdmin ? '' : 'karyawan-fields' }}">
                <div class="filter-field">
                    <label for="periodSelect" class="filter-label">Periode</label>
                    <select name="period"
                        id="periodSelect"
                        class="select"
                        onchange="handlePeriodChange(this)">
                        <option value="">Semua Pesanan {{ $isAdmin ? '' : '(1 Bulan Terakhir)' }}</option>
                        <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>
                            Penjualan Hari Ini
                        </option>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="datePickerInput" class="filter-label">Tanggal Spesifik</label>
                    <input type="date"
                        name="date"
                        id="datePickerInput"
                        class="input"
                        value="{{ request('date') }}"
                        @if($minDate) min="{{ $minDate }}" @endif
                        max="{{ $maxDate }}"
                        title="Pilih tanggal pesanan dari kalender"
                        onchange="handleDateChange(this)">
                </div>

                @if($isAdmin)
                    <div class="filter-field">
                        <label for="statusSelect" class="filter-label">Status Pesanan</label>
                        <select name="status" id="statusSelect" class="select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label for="paymentSelect" class="filter-label">Status Pembayaran</label>
                        <select name="payment_status" id="paymentSelect" class="select">
                            <option value="">Semua Pembayaran</option>
                            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                        </select>
                    </div>
                @endif
            </div>

            {{-- BARIS 3: TOMBOL AKSI RATA KANAN --}}
            <div class="filter-actions-row">
                <a href="{{ $ordersRoute }}" class="reset-button">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>

                <button type="submit" class="filter-button">
                    <i class="bi bi-funnel-fill"></i>
                    Terapkan Filter
                </button>
            </div>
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