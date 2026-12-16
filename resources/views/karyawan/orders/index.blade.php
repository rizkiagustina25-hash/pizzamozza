@extends('layouts.karyawan')

@section('title', 'Pesanan')

@push('styles')
<style>
    .filter-card {
        padding: 16px 20px;
        margin-bottom: 20px;
        background: var(--pm-white);
        border: 1px solid var(--pm-border);
        border-radius: 15px;
    }

    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .filter-row {
        display: grid;
        gap: 10px;
        align-items: center;
    }

    .filter-row-top {
        grid-template-columns: minmax(180px, 1.6fr) repeat(3, minmax(120px, 1fr));
    }

    .filter-row-bottom {
        grid-template-columns: minmax(150px, 1fr) minmax(210px, 1.4fr) auto auto;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 0 12px;
        border: 1px solid var(--pm-border);
        border-radius: 8px;
        background: var(--pm-white);
        color: var(--pm-text);
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .filter-form .btn-primary,
    .filter-form .btn-secondary {
        height: 40px;
        padding: 0 18px;
        white-space: nowrap;
    }

    .filter-input:focus,
    .filter-select:focus {
        border-color: var(--pm-maroon);
        box-shadow: 0 0 0 3px rgba(148, 25, 25, .12);
    }

    .summary-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        background: #f5e5df;
        color: var(--pm-maroon);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-number {
        font-weight: 700;
        color: var(--pm-text);
        white-space: nowrap;
    }

    .customer-name {
        font-weight: 600;
        color: var(--pm-text);
    }

    .customer-email,
    .date-text {
        margin-top: 3px;
        font-size: 11px;
        color: var(--pm-muted);
        word-break: break-word;
    }

    .total {
        font-weight: 700;
        color: var(--pm-text);
        white-space: nowrap;
    }

    .detail-button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 32px;
        padding: 0 10px;
        border-radius: 8px;
        background: #f5e5df;
        color: var(--pm-maroon);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        transition: background .2s;
    }

    .detail-button:hover {
        background: #ecd3ca;
    }

    @media (max-width: 1100px) {
        .filter-row-top,
        .filter-row-bottom {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-row-top .search-field {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 560px) {
        .filter-row-top,
        .filter-row-bottom {
            grid-template-columns: 1fr;
        }

        .panel-header {
            padding-left: 18px;
            padding-right: 18px;
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')

    @php
        $hasFilter = request('search') || request('period') || request('date')
            || request('status') || request('payment_status') || request('payment_method');

        $statusLabel = [
            'pending'    => 'Menunggu',
            'processing' => 'Diproses',
            'shipped'    => 'Dikirim',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
        ];
    @endphp

    <div class="page-heading">
        <div>
            <div class="heading-label">Management</div>
            <h1>Kelola Pesanan</h1>
            <div class="page-description">
                Lihat, cari, dan proses pesanan 1 bulan terakhir.
            </div>
        </div>

        <div class="summary-pill">
            <i class="bi bi-receipt-cutoff"></i>
            <span>
                {{ number_format($totalOrders, 0, ',', '.') }} pesanan
                · Rp{{ number_format($totalAmount, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="filter-card">
        <form action="{{ route('karyawan.orders.index') }}" method="GET" class="filter-form">

            <div class="filter-row filter-row-top">
                <input type="text"
                       name="search"
                       class="filter-input search-field"
                       value="{{ request('search') }}"
                       placeholder="Cari nama pelanggan / ID pesanan..."
                       aria-label="Cari pesanan">

                <select name="status" class="filter-select" aria-label="Filter status pesanan">
                    <option value="">Semua Status</option>
                    @foreach ($statusLabel as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <select name="payment_status" class="filter-select" aria-label="Filter status pembayaran">
                    <option value="">Semua Pembayaran</option>
                    <option value="pending" @selected(request('payment_status') === 'pending')>Belum Dibayar</option>
                    <option value="paid" @selected(request('payment_status') === 'paid')>Sudah Dibayar</option>
                </select>

                <select name="payment_method" class="filter-select" aria-label="Filter metode pembayaran">
                    <option value="">Semua Metode</option>
                    <option value="cash" @selected(request('payment_method') === 'cash')>Tunai</option>
                    <option value="qris" @selected(request('payment_method') === 'qris')>QRIS</option>
                </select>
            </div>

            <div class="filter-row filter-row-bottom">
                <input type="date"
                       name="date"
                       id="datePickerInput"
                       class="filter-input"
                       value="{{ request('date') }}"
                       min="{{ now()->subMonth()->format('Y-m-d') }}"
                       max="{{ now()->format('Y-m-d') }}"
                       aria-label="Pilih tanggal pesanan">

                <select name="period" id="periodSelect" class="filter-select" aria-label="Filter periode">
                    <option value="">Semua Pesanan (1 Bulan Terakhir)</option>
                    <option value="today" @selected(request('period') === 'today')>Penjualan Hari Ini</option>
                </select>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-search"></i>
                    Filter
                </button>

                <a href="{{ route('karyawan.orders.index') }}" class="btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL PESANAN --}}
    <section class="panel">

        <div class="panel-header">
            <div>
                <div class="panel-title">
                    <i class="bi bi-receipt" style="color:var(--pm-maroon);margin-right:6px;"></i>
                    Daftar Pesanan
                </div>
                <div class="panel-subtitle">
                    @if (request('period') === 'today')
                        Penjualan hari ini ({{ now()->format('d/m/Y') }}).
                    @elseif (request('date'))
                        Pesanan tanggal {{ \Carbon\Carbon::parse(request('date'))->format('d/m/Y') }}.
                    @else
                        Pesanan pelanggan yang tercatat dalam 1 bulan terakhir.
                    @endif
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <div class="order-number">
                                    #PM{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                </div>
                            </td>

                            <td>
                                <div class="customer-name">{{ $order->user->name ?? 'Pelanggan' }}</div>
                                <div class="customer-email">{{ $order->user->email ?? '-' }}</div>
                            </td>

                            <td>{{ $order->items_count }} produk</td>

                            <td>
                                <div class="total">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                <span class="status {{ array_key_exists($order->status, $statusLabel) ? $order->status : 'pending' }}">
                                    {{ $statusLabel[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                @if ($order->payment_status === 'paid')
                                    <span class="status paid">
                                        <i class="bi bi-check-circle-fill"></i> Dibayar
                                    </span>
                                @else
                                    <span class="status unpaid">
                                        <i class="bi bi-clock"></i>
                                        {{ $order->payment_method === 'cash' ? 'Bayar di tempat' : 'Menunggu' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="date-text" style="margin-top:0;">
                                    {{ $order->created_at->format('d/m/Y') }}<br>
                                    {{ $order->created_at->format('H:i') }} WIB
                                </div>
                            </td>

                            <td>
                                <a href="{{ route('karyawan.orders.show', $order->id) }}"
                                   class="detail-button">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <strong style="color:var(--pm-text);">
                                    {{ $hasFilter ? 'Pesanan tidak ditemukan' : 'Belum ada pesanan' }}
                                </strong>
                                <div style="margin-top:4px;font-size:12px;">
                                    {{ $hasFilter
                                        ? 'Tidak ada pesanan yang cocok dengan filter Anda.'
                                        : 'Pesanan pelanggan akan muncul di halaman ini.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $orders->links('karyawan.partials.pagination') }}

    </section>

@endsection

@push('scripts')
<script>
    (function () {
        const period = document.getElementById('periodSelect');
        const date = document.getElementById('datePickerInput');

        // Periode "hari ini" dan tanggal tertentu tidak dipakai bersamaan.
        period.addEventListener('change', () => {
            if (period.value === 'today') date.value = '';
        });

        date.addEventListener('change', () => {
            if (date.value) period.value = '';
        });
    })();
</script>
@endpush