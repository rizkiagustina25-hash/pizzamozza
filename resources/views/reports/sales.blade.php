@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@push('styles')
<style>
        .page-heading{
            margin-bottom: 25px;
        }

        .page-heading small{
            color: #ed1c24;
            font-size: 11px;
            font-weight: bold;
        }

        .page-heading h2{
            font-size: 27px;
            margin-top: 8px;
            color: #292929;
        }

        .page-heading p{
            margin-top: 8px;
            color: #888;
            font-size: 12px;
        }

        /* =========================
           PANEL
        ========================= */

        .panel{
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .panel-header{
            padding: 20px 23px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .panel-header h3{
            font-size: 15px;
            color: #333;
            margin: 0;
        }

        .panel-header h3 i{
            color: #941919;
            margin-right: 5px;
        }

        .panel-header p{
            margin-top: 6px;
            color: #999;
            font-size: 11px;
        }

        .period-badge{
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 8px;
            background: #fff5f3;
            border: 1px solid #f0d6d2;
            color: #941919;
            font-size: 12px;
            font-weight: 700;
        }

        /* =========================
           FILTER LAPORAN
        ========================= */

        .filter-form{
            padding: 22px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .filter-select-group{
            display: flex;
            align-items: center;
            gap: 10px;
            margin-right: auto;
        }

        .filter-select-group label{
            font-size: 12px;
            font-weight: 700;
            color: #555;
            white-space: nowrap;
        }

        .filter-select{
            height: 43px;
            width: 240px;
            padding: 0 14px;
            border: 1px solid #dedede;
            border-radius: 8px;
            background: #fff;
            color: #333;
            font-size: 12.5px;
            font-weight: 600;
            outline: none;
            cursor: pointer;
        }

        .filter-select:focus{
            border-color: #941919;
            box-shadow: 0 0 0 3px rgba(148, 25, 25, .08);
        }

        .btn{
            height: 43px;
            min-width: 105px;
            padding: 0 18px;
            border: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
        }

        .btn-filter{
            background: #941919;
            color: #fff;
        }

        .btn-filter:hover{
            background: #781313;
        }

        .btn-reset{
            background: #fff;
            color: #555;
            border: 1px solid #ddd;
        }

        .btn-reset:hover{
            background: #f5f5f5;
        }

        .btn-print{
            background: #27814c;
            color: #fff;
        }

        .btn-print:hover{
            background: #1d693c;
        }

        /* =========================
           SUMMARY CARDS
        ========================= */

        .stats-grid{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card{
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: .2s;
        }

        .stat-card:hover{
            transform: translateY(-2px);
            box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
        }

        .stat-icon{
            width: 52px;
            height: 52px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .green{
            background: #e8f7ed;
            color: #27814c;
        }

        .red{
            background: #fff0f0;
            color: #941919;
        }

        .orange{
            background: #fff3e3;
            color: #d18a22;
        }

        .stat-info span{
            display: block;
            font-size: 11px;
            color: #888;
            margin-bottom: 8px;
        }

        .stat-info strong{
            font-size: 20px;
            color: #292929;
        }

        /* =========================
           GRAFIK PENJUALAN
        ========================= */

        .chart-container{
            height: 370px;
            padding: 25px;
            position: relative;
        }

        .chart-canvas{
            height: 320px;
            position: relative;
        }

        .chart-empty{
            height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .chart-empty i{
            font-size: 45px;
            color: #941919;
            margin-bottom: 15px;
        }

        .chart-empty h4{
            font-size: 15px;
            color: #444;
        }

        .chart-empty p{
            max-width: 400px;
            margin-top: 9px;
            color: #999;
            font-size: 11px;
            line-height: 1.7;
        }

        /* =========================
           PRODUK TERLARIS
        ========================= */

        .ranking-list{
            padding: 10px 23px;
        }

        .ranking-item{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        .ranking-item:last-child{
            border-bottom: none;
        }

        .ranking-left{
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ranking-number{
            width: 30px;
            height: 30px;
            background: #fff0f0;
            color: #941919;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .ranking-name{
            font-weight: bold;
            color: #444;
        }

        .ranking-total{
            color: #941919;
            font-weight: bold;
        }

        /* =========================
           TABEL RIWAYAT PENJUALAN
        ========================= */

        .table-wrapper{
            width: 100%;
            overflow-x: auto;
        }

        table{
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead{
            background: #faf7f5;
        }

        th{
            padding: 15px 10px;
            text-align: left;
            color: #776a64;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .4px;
            border-bottom: 1px solid #eee5df;
        }

        td{
            padding: 15px 10px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #555;
            vertical-align: middle;
            word-wrap: break-word;
        }

        /* Proporsi lebar 8 kolom pas 100% tanpa scroll samping */
        th:nth-child(1), td:nth-child(1) { width: 5%; text-align: center; }   /* NO */
        th:nth-child(2), td:nth-child(2) { width: 12%; }                      /* PESANAN */
        th:nth-child(3), td:nth-child(3) { width: 22%; }                      /* PELANGGAN */
        th:nth-child(4), td:nth-child(4) { width: 18%; }                      /* PRODUK */
        th:nth-child(5), td:nth-child(5) { width: 8%; text-align: center; }   /* JUMLAH */
        th:nth-child(6), td:nth-child(6) { width: 12%; }                      /* TOTAL HARGA */
        th:nth-child(7), td:nth-child(7) { width: 12%; }                      /* PEMBAYARAN */
        th:nth-child(8), td:nth-child(8) { width: 11%; }                      /* TANGGAL */

        tbody tr:hover{
            background: #fffaf8;
        }

        .order-number{
            color: #941919;
            font-weight: 700;
            white-space: nowrap;
        }

        .customer-name{
            font-size: 12px;
            font-weight: 700;
            color: #333;
            margin-bottom: 3px;
            overflow-wrap: anywhere;
        }

        .customer-email{
            color: #999;
            font-size: 10.5px;
            overflow-wrap: anywhere;
        }

        .product-name{
            padding: 2px 0;
            color: #555;
            font-size: 11.5px;
        }

        .total-price{
            font-size: 12px;
            font-weight: 700;
            color: #333;
            white-space: nowrap;
        }

        .paid{
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e8f7ed;
            color: #27814c;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .date{
            color: #777;
            line-height: 1.5;
            font-size: 11px;
            white-space: nowrap;
        }

        .quantity{
            font-weight: bold;
            color: #444;
        }

        /* =========================
           DATA KOSONG
        ========================= */

        .empty{
            padding: 45px 20px;
            text-align: center;
        }

        .empty i{
            font-size: 35px;
            color: #941919;
            margin-bottom: 12px;
        }

        .empty strong{
            display: block;
            font-size: 14px;
        }

        .empty p{
            color: #999;
            font-size: 11px;
            margin-top: 8px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1000px) {
            .stats-grid{
                grid-template-columns: repeat(2, 1fr);
            }

            table{
                table-layout: auto;
                min-width: 780px;
            }
        }

        @media (max-width: 700px) {
            .stats-grid{
                grid-template-columns: 1fr;
            }

            .filter-form{
                gap: 10px;
            }

            .filter-select-group{
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                margin-right: 0;
            }

            .filter-select{
                width: 100%;
            }
        }

        /* =========================
           PRINT
        ========================= */

        @media print {
            .filter-panel{
                display: none;
            }

            .panel, .stat-card{
                break-inside: avoid;
                box-shadow: none;
            }

            .page-heading h2{
                font-size: 23px;
            }

            .chart-container{
                height: 300px;
            }
        }
</style>
@endpush

@section('content')

            <!-- JUDUL HALAMAN -->

            <div class="page-heading">

                <h2>Laporan Penjualan</h2>

                <p>
                    Informasi pendapatan, transaksi, dan produk terjual
                    di sistem PizzaMozza ({{ $periodLabel }}: {{ $periodRange }}).
                </p>

            </div>

            <!-- FILTER LAPORAN -->

            <section class="panel filter-panel">

                <div class="panel-header">
                    <div>
                        <h3>
                            <i class="bi bi-funnel"></i>
                            Filter Laporan
                        </h3>

                        <p>
                            Pilih rentang waktu laporan penjualan yang ingin ditampilkan.
                        </p>
                    </div>

                    <div class="period-badge">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ $periodLabel }} · {{ $periodRange }}</span>
                    </div>
                </div>

                <form action="{{ route('admin.sales-report.index') }}"
                    method="GET"
                    class="filter-form">

                    <div class="filter-select-group">
                        <label for="periodSelect">Periode:</label>

                        <select id="periodSelect" name="period" class="filter-select">
                            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>
                                Hari Ini
                            </option>

                            <option value="this_week" {{ $period === 'this_week' ? 'selected' : '' }}>
                                Minggu Ini
                            </option>

                            <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>
                                Bulan Ini
                            </option>

                            <option value="year" {{ $period === 'year' ? 'selected' : '' }}>
                                Tahun Ini
                            </option>

                            <option value="all" {{ $period === 'all' ? 'selected' : '' }}>
                                Semua Waktu
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-filter">
                        <i class="bi bi-search"></i>
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.sales-report.index') }}"
                        class="btn btn-reset">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>

                    <button type="button"
                        class="btn btn-print"
                        onclick="window.print()">

                        <i class="bi bi-printer"></i>
                        Cetak Laporan
                    </button>

                </form>

            </section>

            <!-- RINGKASAN PENJUALAN -->

            <div class="stats-grid">

                <div class="stat-card">

                    <div class="stat-icon green">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div class="stat-info">

                        <span>Total Pendapatan ({{ $periodLabel }})</span>

                        <strong>
                            Rp{{ number_format($totalSales, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon red">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div class="stat-info">

                        <span>Total Transaksi ({{ $periodLabel }})</span>

                        <strong>
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon orange">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div class="stat-info">

                        <span>Produk Terjual ({{ $periodLabel }})</span>

                        <strong>
                            {{ number_format($totalProducts, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

            </div>

            <!-- GRAFIK PENJUALAN -->

            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h3>
                            <i class="bi bi-graph-up"></i>
                            Grafik Penjualan
                        </h3>

                        <p>
                            Grafik pendapatan periode {{ strtolower($periodLabel) }} ({{ $periodRange }}).
                        </p>
                    </div>
                </div>

                <div class="chart-container">

                    @if (count($chartLabels) > 0)

                        <div class="chart-canvas">
                            <canvas id="salesChart"></canvas>
                        </div>

                    @else

                        <div class="chart-empty">

                            <i class="bi bi-bar-chart-line"></i>

                            <h4>Belum Ada Data Grafik</h4>

                            <p>
                                Grafik penjualan akan muncul setelah terdapat
                                transaksi yang memenuhi kriteria laporan
                                pada periode yang dipilih.
                            </p>

                        </div>

                    @endif

                </div>

            </section>

            <!-- PRODUK TERLARIS -->

            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h3>
                            <i class="bi bi-trophy"></i>
                            Produk Terlaris
                        </h3>

                        <p>
                            Lima produk dengan jumlah penjualan tertinggi pada periode {{ strtolower($periodLabel) }}.
                        </p>
                    </div>
                </div>

                <div class="ranking-list">

                    @forelse ($productRanking as $product)

                        <div class="ranking-item">

                            <div class="ranking-left">

                                <div class="ranking-number">
                                    {{ $loop->iteration }}
                                </div>

                                <div class="ranking-name">
                                    {{ $product['name'] }}
                                </div>

                            </div>

                            <div class="ranking-total">
                                {{ $product['quantity'] }} terjual
                            </div>

                        </div>

                    @empty

                        <div class="empty">

                            <i class="bi bi-box-seam"></i>

                            <strong>Belum Ada Data Produk</strong>

                            <p>
                                Produk terlaris akan muncul setelah terdapat
                                transaksi yang memenuhi kriteria laporan.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>

            <!-- RIWAYAT PENJUALAN -->

            <section class="panel">

                <div class="panel-header">
                    <div>
                        <h3>
                            <i class="bi bi-receipt"></i>
                            Riwayat Penjualan
                        </h3>

                        <p>
                            Daftar transaksi yang telah selesai dan dibayar ({{ $periodLabel }}).
                        </p>
                    </div>
                </div>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>NO</th>
                                <th>PESANAN</th>
                                <th>PELANGGAN</th>
                                <th>PRODUK</th>
                                <th>JUMLAH</th>
                                <th>TOTAL HARGA</th>
                                <th>PEMBAYARAN</th>
                                <th>TANGGAL</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($orders as $order)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="order-number">
                                            #PM{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </td>

                                    <td>

                                        <div class="customer-name">
                                            {{ $order->user->name ?? 'Pelanggan' }}
                                        </div>

                                        <div class="customer-email">
                                            {{ $order->user->email ?? '-' }}
                                        </div>

                                    </td>

                                    <td>

                                        @forelse ($order->items as $item)

                                            <div class="product-name">
                                                {{ $item->product->name ?? 'Produk dihapus' }}
                                            </div>

                                        @empty

                                            <span style="color:#aaa;font-size:11px;">-</span>

                                        @endforelse

                                    </td>

                                    <td>
                                        <span class="quantity">
                                            {{ $order->items->sum('quantity') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="total-price">
                                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                        </div>
                                    </td>

                                    <td>

                                        <span class="paid">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Dibayar
                                        </span>

                                    </td>

                                    <td>

                                        <div class="date">

                                            {{ $order->created_at->format('d/m/Y') }}

                                            <br>

                                            {{ $order->created_at->format('H:i') }} WIB

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8">

                                        <div class="empty">

                                            <i class="bi bi-inbox"></i>

                                            <strong>Belum Ada Penjualan</strong>

                                            <p>
                                                Transaksi yang selesai dan dibayar
                                                akan muncul di halaman laporan ini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>

@endsection

@push('scripts')
    <script>
        const chartLabels = @json($chartLabels);
        const chartValues = @json($chartValues);

        const chartElement = document.getElementById('salesChart');

        const rupiahFormatter = new Intl.NumberFormat('id-ID');

        if (chartElement) {

            new Chart(chartElement, {

                type: 'line',

                data: {
                    labels: chartLabels,

                    datasets: [
                        {
                            data: chartValues,

                            backgroundColor: 'rgba(148, 25, 25, 0.85)',
                            hoverBackgroundColor: '#b52d2d',

                            borderColor: '#941919',
                            borderWidth: 2,
                            tension: 0.25,
                            fill: false
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            backgroundColor: '#292929',
                            titleColor: '#fff',
                            bodyColor: '#fff',

                            padding: 12,
                            displayColors: false,

                            callbacks: {
                                label: function(context) {
                                    return 'Pendapatan: Rp' +
                                        rupiahFormatter.format(context.raw || 0);
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            },

                            ticks: {
                                color: '#888',
                                font: {
                                    size: 11
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                color: '#888',
                                precision: 0,

                                callback: function(value) {
                                    return 'Rp' +
                                        new Intl.NumberFormat('id-ID', {
                                            notation: 'compact',
                                            maximumFractionDigits: 1
                                        }).format(value);
                                }
                            },

                            grid: {
                                color: '#eeeeee'
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush