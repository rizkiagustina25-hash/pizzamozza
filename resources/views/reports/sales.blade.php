<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - PizzaMozza</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================
           MAIN & TOPBAR
        ========================= */
        .main-wrapper {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 64px;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #292929;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: right;
        }

        .topbar-right strong {
            display: block;
            font-size: 12px;
        }

        .topbar-right span {
            font-size: 10px;
            color: #888;
        }

        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff0f0;
            color: #941919;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-area {
            padding: 28px 32px;
        }

        /* =========================
           CONTENT STYLES
        ========================= */
        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 27px;
            color: #292929;
        }

        .page-heading p {
            margin-top: 8px;
            color: #888;
            font-size: 12px;
        }

        .panel {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 23px;
            border-bottom: 1px solid #eee;
        }

        .panel-header h3 {
            font-size: 15px;
            color: #333;
        }

        .panel-header h3 i {
            color: #941919;
            margin-right: 5px;
        }

        .panel-header p {
            margin-top: 6px;
            color: #999;
            font-size: 11px;
        }

        .filter-form {
            padding: 22px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        .filter-select {
            height: 43px;
            width: 210px;
            padding: 0 14px;
            margin-right: auto;
            border: 1px solid #dedede;
            border-radius: 8px;
            background: #fff;
            color: #444;
            font-size: 12px;
            outline: none;
        }

        .filter-select:focus {
            border-color: #941919;
        }

        .btn {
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
            transition: .2s;
        }

        .btn-filter { background: #941919; color: #fff; }
        .btn-filter:hover { background: #781313; }
        .btn-reset { background: #fff; color: #555; border: 1px solid #ddd; }
        .btn-reset:hover { background: #f5f5f5; }
        .btn-print { background: #27814c; color: #fff; }
        .btn-print:hover { background: #1d693c; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .green { background: #e8f7ed; color: #27814c; }
        .red { background: #fff0f0; color: #941919; }
        .orange { background: #fff3e3; color: #d18a22; }

        .stat-info span { display: block; font-size: 11px; color: #888; margin-bottom: 8px; }
        .stat-info strong { font-size: 20px; color: #292929; }

        .chart-container { height: 370px; padding: 25px; position: relative; }
        .chart-canvas { height: 320px; position: relative; }
        .chart-empty { height: 300px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
        .chart-empty i { font-size: 45px; color: #941919; margin-bottom: 15px; }
        .chart-empty h4 { font-size: 15px; color: #444; }
        .chart-empty p { max-width: 400px; margin-top: 9px; color: #999; font-size: 11px; line-height: 1.7; }

        .ranking-list { padding: 10px 23px; }
        .ranking-item { display: flex; justify-content: space-between; align-items: center; padding: 16px 0; border-bottom: 1px solid #eee; font-size: 12px; }
        .ranking-item:last-child { border-bottom: none; }
        .ranking-left { display: flex; align-items: center; gap: 12px; }
        .ranking-number { width: 30px; height: 30px; background: #fff0f0; color: #941919; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .ranking-name { font-weight: bold; color: #444; }
        .ranking-total { color: #941919; font-weight: bold; }

        .table-wrapper { width: 100%; overflow-x: auto; }
        table { width: 100%; min-width: 750px; border-collapse: separate; border-spacing: 0; }
        thead { background: #faf7f5; }
        th { padding: 17px 18px; text-align: left; color: #776a64; font-size: 10px; font-weight: 700; letter-spacing: .5px; white-space: nowrap; }
        td { padding: 18px; border-top: 1px solid #eee; font-size: 12px; color: #555; vertical-align: middle; }
        tbody tr:hover { background: #fffaf8; }

        .order-number { color: #941919; font-weight: 700; white-space: nowrap; }
        .customer-name { font-size: 12px; font-weight: 700; color: #333; margin-bottom: 5px; }
        .customer-email { color: #999; font-size: 10px; }
        .product-name { padding: 3px 0; color: #555; }
        .total-price { font-size: 12px; font-weight: 700; color: #333; white-space: nowrap; }
        .paid { display: inline-flex; align-items: center; gap: 6px; padding: 7px 11px; border-radius: 20px; background: #e8f7ed; color: #27814c; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .date { color: #777; line-height: 1.7; font-size: 11px; white-space: nowrap; }
        .quantity { font-weight: bold; color: #444; }

        .empty { padding: 45px 20px; text-align: center; }
        .empty i { font-size: 35px; color: #941919; margin-bottom: 12px; }
        .empty strong { display: block; font-size: 14px; }
        .empty p { color: #999; font-size: 11px; margin-top: 8px; }

        @media (max-width: 1000px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .filter-form { gap: 10px; }
            .filter-select { width: 100%; margin-right: 0; }
        }

        @media print {
            .sidebar, .topbar, .filter-panel { display: none !important; }
            .main-wrapper { margin-left: 0 !important; }
            .panel, .stat-card { break-inside: avoid; box-shadow: none; }
            .page-heading h2 { font-size: 23px; }
            .chart-container { height: 300px; }
        }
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
            color: #941919;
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
            background: #941919;
            color: #fff;
        }

        .confirm-logout:hover {
            background: #7d1414;
        }

        @keyframes popupFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <i class="bi bi-list"></i>
                <span>Laporan Penjualan</span>
            </div>
            <div class="topbar-right">
                <div>
                    <strong>{{ auth()->user()->name ?? 'Admin PizzaMozza' }}</strong>
                    <span>Administrator</span>
                </div>
                <div class="topbar-avatar"><i class="bi bi-person"></i></div>
            </div>
        </header>

        <main class="content-area">
            <!-- JUDUL HALAMAN -->
            <div class="page-heading">
                <h2>Laporan Penjualan</h2>
                <p>Informasi pendapatan, transaksi, dan produk terjual di sistem PizzaMozza.</p>
            </div>

            <!-- FILTER LAPORAN -->
            <section class="panel filter-panel">
                <div class="panel-header">
                    <h3><i class="bi bi-funnel"></i> Filter Laporan</h3>
                    <p>Pilih periode laporan penjualan.</p>
                </div>

                <form action="{{ route('admin.sales-report.index') }}" method="GET" class="filter-form">
                    <select name="period" class="filter-select">
                        <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari</option>
                        <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Minggu</option>
                        <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan</option>
                        <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Tahun</option>
                    </select>

                    <button type="submit" class="btn btn-filter">
                        <i class="bi bi-search"></i> Tampilkan
                    </button>

                    <a href="{{ route('admin.sales-report.index') }}" class="btn btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>

                    <button type="button" class="btn btn-print" onclick="window.print()">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </form>
            </section>

            <!-- RINGKASAN PENJUALAN -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="bi bi-wallet2"></i></div>
                    <div class="stat-info">
                        <span>Total Pendapatan</span>
                        <strong>Rp{{ number_format($totalSales, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red"><i class="bi bi-receipt"></i></div>
                    <div class="stat-info">
                        <span>Total Transaksi</span>
                        <strong>{{ number_format($totalTransactions, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange"><i class="bi bi-box-seam"></i></div>
                    <div class="stat-info">
                        <span>Produk Terjual</span>
                        <strong>{{ number_format($totalProducts, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <!-- GRAFIK PENJUALAN -->
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-graph-up"></i> Grafik Penjualan</h3>
                    <p>Grafik pendapatan berdasarkan tanggal transaksi.</p>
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
                            <p>Grafik penjualan akan muncul setelah terdapat transaksi yang memenuhi kriteria laporan pada periode yang dipilih.</p>
                        </div>
                    @endif
                </div>
            </section>

            <!-- PRODUK TERLARIS -->
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-trophy"></i> Produk Terlaris</h3>
                    <p>Lima produk dengan jumlah penjualan tertinggi.</p>
                </div>

                <div class="ranking-list">
                    @forelse ($productRanking as $product)
                        <div class="ranking-item">
                            <div class="ranking-left">
                                <div class="ranking-number">{{ $loop->iteration }}</div>
                                <div class="ranking-name">{{ $product['name'] }}</div>
                            </div>
                            <div class="ranking-total">{{ $product['quantity'] }} terjual</div>
                        </div>
                    @empty
                        <div class="empty">
                            <i class="bi bi-box-seam"></i>
                            <strong>Belum Ada Data Produk</strong>
                            <p>Produk terlaris akan muncul setelah terdapat transaksi yang memenuhi kriteria laporan.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- RIWAYAT PENJUALAN -->
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-receipt"></i> Riwayat Penjualan</h3>
                    <p>Daftar transaksi yang telah selesai dan dibayar.</p>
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
                                    <td>{{ $loop->iteration }}</td>
                                    <td><div class="order-number">#PM{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div></td>
                                    <td>
                                        <div class="customer-name">{{ $order->user->name ?? 'Pelanggan' }}</div>
                                        <div class="customer-email">{{ $order->user->email ?? '-' }}</div>
                                    </td>
                                    <td>
                                        @foreach ($order->items as $item)
                                            <div class="product-name">{{ $item->product->name ?? 'Produk dihapus' }}</div>
                                        @endforeach
                                    </td>
                                    <td><span class="quantity">{{ $order->items->sum('quantity') }}</span></td>
                                    <td><div class="total-price">Rp{{ number_format($order->total_price, 0, ',', '.') }}</div></td>
                                    <td>
                                        <span class="paid">
                                            <i class="bi bi-check-circle-fill"></i> Dibayar
                                        </span>
                                    </td>
                                    <td>
                                        <div class="date">
                                            {{ $order->created_at->format('d/m/Y') }}<br>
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
                                            <p>Transaksi yang selesai dan dibayar akan muncul di halaman laporan ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('salesChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, 'rgba(139, 30, 30, 0.25)');
            gradient.addColorStop(1, 'rgba(139, 30, 30, 0.01)');

            new Chart(canvas, {
                type: 'line',
                data: {
                    labels: @json($chartLabels ?? []),
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: @json($chartValues ?? []),
                        borderColor: '#8B1E1E',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#8B1E1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.35,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (context) {
                                    const val = Number(context.parsed.y || 0);
                                    return ' Pendapatan: Rp ' + val.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: {
                                color: '#6b7280',
                                font: { size: 11 },
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{-- POPUP KONFIRMASI LOGOUT --}}
    <div class="logout-modal" id="logoutModal" aria-hidden="true">
        <div class="logout-dialog" role="dialog" aria-modal="true" aria-labelledby="logoutTitle">
            <div class="logout-modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <h3 id="logoutTitle">Keluar dari Akun?</h3>
            <p>Apakah kamu yakin ingin keluar dari dashboard PizzaMozza?</p>
            <div class="logout-modal-actions">
                <button type="button" class="cancel-logout" onclick="closeLogoutModal()">Tidak, Kembali</button>
                <button type="button" class="confirm-logout" onclick="confirmLogout()">Ya, Keluar</button>
            </div>
        </div>
    </div>

    <script>
        const logoutModal = document.getElementById('logoutModal');

        function openLogoutModal() {
            logoutModal.classList.add('show');
            logoutModal.setAttribute('aria-hidden', 'false');
        }

        function closeLogoutModal() {
            logoutModal.classList.remove('show');
            logoutModal.setAttribute('aria-hidden', 'true');
        }

        function confirmLogout() {
            document.getElementById('logoutForm').submit();
        }

        logoutModal.addEventListener('click', function (event) {
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>
</body>
</html>