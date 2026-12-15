@extends('layouts.karyawan')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* HERO SAMBUTAN */
    .hero {
        position: relative;
        min-height: 230px;
        margin-bottom: 24px;
        padding: 38px 44px;
        border-radius: 18px;
        overflow: hidden;
        color: #fff;
        display: flex;
        align-items: center;
        background: var(--pm-maroon);
        isolation: isolate;
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -2;
        background:
            linear-gradient(90deg,
                #941919 0%,
                rgba(148, 25, 25, .96) 40%,
                rgba(148, 25, 25, .55) 62%,
                rgba(120, 19, 19, .05) 100%),
            url("{{ asset('images/pizza-banner.jpeg') }}");
        background-size: cover;
        background-position: center 55%;
        background-repeat: no-repeat;
    }

    .hero::after {
        content: "";
        position: absolute;
        right: 180px;
        bottom: -150px;
        width: 300px;
        height: 300px;
        z-index: -1;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 50%;
    }

    .hero-content {
        max-width: 560px;
    }

    .hero-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #ffd36b;
    }

    .hero h2 {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 12px;
    }

    .hero h2 em {
        display: block;
        font-style: normal;
        color: #ffd36b;
    }

    .hero p {
        font-size: 14px;
        line-height: 1.6;
        color: #fbe9e9;
    }

    .hero-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 9px 16px;
        border-radius: 999px;
        background: #ffe1a3;
        color: var(--pm-maroon-dark);
        font-size: 12px;
        font-weight: 700;
    }

    .hero-logo {
        position: absolute;
        right: 190px;
        bottom: 26px;
        font-size: 28px;
        color: rgba(255, 211, 107, .9);
    }

    /* STAT CARDS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .stat-card {
        display: block;
        padding: 24px 22px;
        background: var(--pm-white);
        border: 1px solid var(--pm-border);
        border-radius: 15px;
        transition: transform .2s, box-shadow .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(148, 25, 25, .08);
    }

    .stat-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
        font-size: 12px;
        font-weight: 600;
        color: var(--pm-maroon);
    }

    .stat-card:hover .stat-link i {
        transform: translateX(3px);
    }

    .stat-link i {
        transition: transform .2s;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-title {
        font-size: 14px;
        color: var(--pm-muted);
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: #f5e5df;
        color: var(--pm-maroon);
    }

    .stat-card.orange .stat-icon {
        background: #fff0df;
        color: #a85e20;
    }

    .stat-card.rose .stat-icon {
        background: #fdeaea;
        color: #b52d2d;
    }

    .stat-card.green .stat-icon {
        background: #edf5e9;
        color: #477746;
    }

    .stat-number {
        margin-top: 17px;
        font-size: 29px;
        font-weight: 700;
    }

    .stat-description {
        margin-top: 8px;
        font-size: 12px;
        color: var(--pm-muted);
    }

    /* QUICK ACTIONS SEBARIS DI BAWAH 4 CARD */
    .quick-actions-section {
        margin-bottom: 24px;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .quick-action {
        min-height: 76px;
        padding: 16px 22px;
        display: flex;
        align-items: center;
        gap: 14px;
        border-right: 1px solid var(--pm-cream-dark);
        transition: background .2s;
    }

    .quick-action:last-child {
        border-right: none;
    }

    .quick-action:hover {
        background: var(--pm-cream);
    }

    .quick-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #f5e5df;
        color: var(--pm-maroon);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .quick-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--pm-text);
    }

    .quick-description {
        margin-top: 4px;
        font-size: 11px;
        color: var(--pm-muted);
    }

    /* GRID KONTEN */
    .content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(300px, 1fr);
        gap: 23px;
        align-items: start;
    }

    .orders-section {
        margin-top: 24px;
    }

    /* DAFTAR PRODUK */
    .product-item {
        min-height: 76px;
        padding: 15px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid var(--pm-cream-dark);
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-left {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .product-image {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--pm-cream);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 22px;
        color: var(--pm-maroon);
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-name {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .product-category {
        font-size: 11px;
        color: var(--pm-muted);
    }

    .product-right {
        flex-shrink: 0;
        text-align: right;
    }

    .product-price {
        font-size: 13px;
        font-weight: 700;
    }

    .product-stock {
        margin-top: 4px;
        font-size: 10px;
        font-weight: 600;
        color: #26864b;
    }

    .product-stock.empty {
        color: #c43838;
    }

    /* PERLU TINDAKAN */
    .right-column {
        display: flex;
        flex-direction: column;
        gap: 23px;
        min-width: 0;
    }

    .todo-item {
        min-height: 76px;
        padding: 15px 24px;
        display: flex;
        align-items: center;
        gap: 14px;
        border-bottom: 1px solid var(--pm-cream-dark);
        transition: background .2s;
    }

    .todo-item:last-child {
        border-bottom: none;
    }

    .todo-item:hover {
        background: var(--pm-cream);
    }

    .todo-count {
        min-width: 40px;
        height: 40px;
        padding: 0 10px;
        flex-shrink: 0;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 700;
        background: #eaf8ef;
        color: #26864b;
    }

    .todo-item.alert .todo-count {
        background: #fff3d6;
        color: #946200;
    }

    .todo-item.danger .todo-count {
        background: #ffeded;
        color: #c43838;
    }

    .todo-title {
        font-size: 13px;
        font-weight: 600;
    }

    .todo-description {
        margin-top: 4px;
        font-size: 11px;
        color: #8d949e;
    }

    .todo-arrow {
        margin-left: auto;
        color: #c4b8b1;
    }

    .left-column {
        display: flex;
        flex-direction: column;
        gap: 23px;
        min-width: 0;
    }

    /* TABEL PESANAN */
    .order-id,
    .customer-name,
    .order-total {
        font-weight: 700;
        color: var(--pm-text);
    }

    .order-date {
        margin-top: 4px;
        font-size: 10px;
        color: #9aa0a6;
    }

    .detail-link {
        font-size: 12px;
        font-weight: 600;
        color: var(--pm-maroon);
    }

    .detail-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .quick-actions-grid {
            grid-template-columns: 1fr;
        }

        .quick-action {
            border-right: none;
            border-bottom: 1px solid var(--pm-cream-dark);
        }

        .quick-action:last-child {
            border-bottom: none;
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .hero {
            padding: 28px 22px;
            min-height: 0;
        }

        .hero h2 {
            font-size: 27px;
        }

        .hero-logo {
            display: none;
        }
    }

    @media (max-width: 560px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .panel-header,
        .product-item,
        .todo-item,
        .quick-action {
            padding-left: 18px;
            padding-right: 18px;
        }
    }
</style>
@endpush

@section('content')

    @php
        $statusMap = [
            'pending'    => 'Menunggu',
            'processing' => 'Diproses',
            'shipped'    => 'Dikirim',
            'completed'  => 'Selesai',
            'cancelled'  => 'Dibatalkan',
        ];
    @endphp

    {{-- HEADER HALAMAN --}}
    <div class="page-heading">
        <div>
            <h1>Dashboard</h1>
            <div class="page-description">
                Kelola operasional Pizza Mozza dari satu tempat.
            </div>
        </div>

        <a href="{{ route('karyawan.products.index') }}" class="btn-primary">
            <i class="bi bi-plus-lg"></i>
            <span>Lihat Data Produk</span>
        </a>
    </div>

    {{-- BANNER SAMBUTAN --}}
    <section class="hero">
        <div class="hero-content">
            <div class="hero-label">
                <i class="bi bi-star-fill"></i>
                <span>Selamat datang di PizzaMozza</span>
            </div>

            <h2>
                Selamat Datang,
                <em>{{ auth()->user()->name }}!</em>
            </h2>

            <p>Bersama, kita sajikan pizza lezat dan pelayanan terbaik untuk setiap pelanggan.</p>

            <span class="hero-chip">
                <i class="fa-solid fa-pizza-slice"></i>
                Semangat bekerja, sajikan yang terbaik!
            </span>
        </div>

        <i class="fa-solid fa-pizza-slice hero-logo"></i>
    </section>

    {{-- STATISTIK PESANAN --}}
    <div class="stats-grid">

        <a href="{{ route('karyawan.orders.index', ['status' => 'pending']) }}" class="stat-card">
            <div class="stat-top">
                <div class="stat-title">Pesanan Menunggu</div>
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="stat-number">{{ number_format($pesananPending, 0, ',', '.') }}</div>
            <div class="stat-description">Menunggu diproses</div>
            <span class="stat-link">Lihat detail <i class="bi bi-arrow-right"></i></span>
        </a>

        <a href="{{ route('karyawan.orders.index', ['status' => 'processing']) }}" class="stat-card orange">
            <div class="stat-top">
                <div class="stat-title">Sedang Diproses</div>
                <div class="stat-icon"><i class="bi bi-fire"></i></div>
            </div>
            <div class="stat-number">{{ number_format($pesananProcessing, 0, ',', '.') }}</div>
            <div class="stat-description">Sedang disiapkan dapur</div>
            <span class="stat-link">Lihat detail <i class="bi bi-arrow-right"></i></span>
        </a>

        <a href="{{ route('karyawan.orders.index', ['status' => 'shipped']) }}" class="stat-card rose">
            <div class="stat-top">
                <div class="stat-title">Sedang Dikirim</div>
                <div class="stat-icon"><i class="bi bi-truck"></i></div>
            </div>
            <div class="stat-number">{{ number_format($pesananShipped, 0, ',', '.') }}</div>
            <div class="stat-description">Dalam perjalanan ke pelanggan</div>
            <span class="stat-link">Lihat detail <i class="bi bi-arrow-right"></i></span>
        </a>

        <a href="{{ route('karyawan.orders.index', ['status' => 'completed']) }}" class="stat-card green">
            <div class="stat-top">
                <div class="stat-title">Pesanan Selesai</div>
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            </div>
            <div class="stat-number">{{ number_format($pesananCompleted, 0, ',', '.') }}</div>
            <div class="stat-description">Berhasil diterima pelanggan</div>
            <span class="stat-link">Lihat detail <i class="bi bi-arrow-right"></i></span>
        </a>

    </div>

    {{-- QUICK ACTIONS (SEBARIS DI BAWAH 4 CARD) --}}
    <section class="panel quick-actions-section">
        <div class="panel-header">
            <div>
                <div class="panel-title">Quick Actions</div>
                <div class="panel-subtitle">Akses cepat pengelolaan data</div>
            </div>
        </div>

        <div class="quick-actions-grid">
            <a href="{{ route('karyawan.products.index') }}" class="quick-action">
                <div class="quick-icon"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="quick-title">Kelola Produk</div>
                    <div class="quick-description">Tambah, ubah, dan hapus produk</div>
                </div>
            </a>

            <a href="{{ route('karyawan.orders.index') }}" class="quick-action">
                <div class="quick-icon"><i class="bi bi-bag-check"></i></div>
                <div>
                    <div class="quick-title">Kelola Pesanan</div>
                    <div class="quick-description">Lihat dan proses pesanan</div>
                </div>
            </a>

            <a href="{{ route('karyawan.products.create') }}" class="quick-action">
                <div class="quick-icon"><i class="bi bi-plus-lg"></i></div>
                <div>
                    <div class="quick-title">Tambah Produk</div>
                    <div class="quick-description">Buat produk baru beserta variannya</div>
                </div>
            </a>
        </div>
    </section>

    {{-- PRODUK TERBARU & PERLU TINDAKAN --}}
    <div class="content-grid">

        <div class="left-column">

            <section class="panel">

                <div class="panel-header">
                    <div>
                        <div class="panel-title">Produk Terbaru</div>
                        <div class="panel-subtitle">Menu yang terakhir ditambahkan</div>
                    </div>

                    <a href="{{ route('karyawan.products.index') }}" class="panel-link">
                        Lihat semua
                    </a>
                </div>

                @forelse ($produkTerbaru as $product)
                    @php
                        $adaVarian = $product->variants->isNotEmpty();
                        $harga = $adaVarian
                            ? $product->variants->min('price')
                            : $product->price;
                    @endphp

                    <div class="product-item">

                        <div class="product-left">
                            <div class="product-image">
                                @if (!empty($product->image))
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                @else
                                    <i class="fa-solid fa-pizza-slice"></i>
                                @endif
                            </div>

                            <div style="min-width:0;">
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-category">
                                    {{ ucfirst($product->category ?? 'Pizza') }}
                                </div>
                            </div>
                        </div>

                        <div class="product-right">
                            <div class="product-price">
                                @if ($harga !== null)
                                    {{ $adaVarian ? 'Mulai ' : '' }}Rp {{ number_format($harga, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </div>

                            @if ($product->stock > 0)
                                <div class="product-stock">Stok {{ $product->stock }}</div>
                            @else
                                <div class="product-stock empty">Habis</div>
                            @endif
                        </div>

                    </div>

                @empty
                    <div class="empty-state">
                        <i class="bi bi-egg-fried"></i>
                        Belum ada produk.
                    </div>
                @endforelse

            </section>

            @if ($produkStokRendah->isNotEmpty())
                <section class="panel">

                    <div class="panel-header">
                        <div>
                            <div class="panel-title">Stok Menipis</div>
                            <div class="panel-subtitle">Produk dengan stok {{ $lowStock }} atau kurang</div>
                        </div>

                        <a href="{{ route('karyawan.products.index', ['stock' => 'low']) }}" class="panel-link">
                            Lihat semua
                        </a>
                    </div>

                    @foreach ($produkStokRendah as $product)
                        <div class="product-item">
                            <div class="product-left">
                                <div class="product-image">
                                    @if (!empty($product->image))
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                    @else
                                        <i class="fa-solid fa-pizza-slice"></i>
                                    @endif
                                </div>

                                <div style="min-width:0;">
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-category">
                                        {{ ucfirst($product->category ?? 'Pizza') }}
                                    </div>
                                </div>
                            </div>

                            <div class="product-right">
                                @if ($product->stock > 0)
                                    <div class="product-stock" style="color:#946200;">
                                        Sisa {{ $product->stock }}
                                    </div>
                                @else
                                    <div class="product-stock empty">Habis</div>
                                @endif

                                <a href="{{ route('karyawan.products.edit', $product) }}"
                                   class="detail-link"
                                   style="display:inline-block;margin-top:6px;">
                                    Isi stok
                                </a>
                            </div>
                        </div>
                    @endforeach

                </section>
            @endif

        </div>

        <div class="right-column">

            <section class="panel">

                <div class="panel-header">
                    <div>
                        <div class="panel-title">Perlu Tindakan</div>
                        <div class="panel-subtitle">Yang perlu ditangani hari ini</div>
                    </div>
                </div>

                <a href="{{ route('karyawan.orders.index', ['status' => 'pending']) }}"
                   class="todo-item {{ $pesananPending > 0 ? 'alert' : '' }}">
                    <div class="todo-count">{{ $pesananPending }}</div>
                    <div>
                        <div class="todo-title">Pesanan menunggu</div>
                        <div class="todo-description">
                            {{ $pesananPending > 0 ? 'Segera proses pesanan masuk' : 'Tidak ada pesanan menunggu' }}
                        </div>
                    </div>
                    <i class="bi bi-chevron-right todo-arrow"></i>
                </a>

                <a href="{{ route('karyawan.orders.index', ['payment_method' => 'cash', 'payment_status' => 'pending']) }}"
                   class="todo-item {{ $tunaiBelumDikonfirmasi > 0 ? 'alert' : '' }}">
                    <div class="todo-count">{{ $tunaiBelumDikonfirmasi }}</div>
                    <div>
                        <div class="todo-title">Tunai belum dikonfirmasi</div>
                        <div class="todo-description">
                            {{ $tunaiBelumDikonfirmasi > 0 ? 'Konfirmasi setelah uang diterima' : 'Semua pembayaran tunai beres' }}
                        </div>
                    </div>
                    <i class="bi bi-chevron-right todo-arrow"></i>
                </a>

                <a href="{{ route('karyawan.products.index', ['stock' => 'low']) }}"
                   class="todo-item {{ $stokMenipis > 0 ? 'alert' : '' }}">
                    <div class="todo-count">{{ $stokMenipis }}</div>
                    <div>
                        <div class="todo-title">Stok menipis</div>
                        <div class="todo-description">
                            {{ $stokMenipis > 0 ? 'Stok ' . $lowStock . ' atau kurang' : 'Stok aman' }}
                        </div>
                    </div>
                    <i class="bi bi-chevron-right todo-arrow"></i>
                </a>

                <a href="{{ route('karyawan.products.index', ['stock' => 'empty']) }}"
                   class="todo-item {{ $stokHabis > 0 ? 'danger' : '' }}">
                    <div class="todo-count">{{ $stokHabis }}</div>
                    <div>
                        <div class="todo-title">Produk habis</div>
                        <div class="todo-description">
                            {{ $stokHabis > 0 ? 'Perlu diisi ulang' : 'Tidak ada produk habis' }}
                        </div>
                    </div>
                    <i class="bi bi-chevron-right todo-arrow"></i>
                </a>

            </section>

        </div>

    </div>

    {{-- PESANAN TERBARU --}}
    <section class="panel orders-section">

        <div class="panel-header">
            <div>
                <div class="panel-title">Pesanan Terbaru</div>
                <div class="panel-subtitle">Pesanan pelanggan yang terbaru masuk</div>
            </div>

            <a href="{{ route('karyawan.orders.index') }}" class="panel-link">
                Lihat semua
            </a>
        </div>

        <div class="table-wrapper">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesananTerbaru as $order)
                        @php
                            $statusClass = array_key_exists($order->status, $statusMap)
                                ? $order->status
                                : 'pending';
                        @endphp

                        <tr>
                            <td>
                                <div class="order-id">#{{ $order->id }}</div>
                                <div class="order-date">
                                    {{ $order->created_at?->format('d M Y H:i') }}
                                </div>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $order->user->name ?? 'Pelanggan' }}
                                </div>
                            </td>

                            <td>
                                <div class="order-total">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $statusMap[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('karyawan.orders.show', $order->id) }}"
                                   class="detail-link">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-bag-check"></i>
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

@endsection