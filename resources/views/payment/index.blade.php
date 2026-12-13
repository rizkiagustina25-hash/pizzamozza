<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PizzaMozza</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --maroon: #941919;
            --maroon-dark: #750f16;
            --red: #c62828;
            --cream: #fffaf3;
            --text: #34241f;
            --muted: #7a6860;
            --border: #ecdcd0;
        }

        body {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
            padding-bottom: 40px;
        }

        /* HEADER */
        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            height: 70px;
            background: linear-gradient(110deg, var(--maroon-dark), var(--maroon));
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            box-shadow: 0 4px 15px rgba(90, 10, 10, .16);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
        }

        .back-checkout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border: 1px solid rgba(255, 255, 255, .65);
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: .2s;
        }

        .back-checkout:hover {
            background: white;
            color: var(--maroon);
        }

        /* CONTAINER */
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 28px 20px 60px;
        }

        /* STEPPER */
        .stepper-box {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 14px 20px;
            margin-bottom: 22px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .step-item.done { color: #16794c; }
        .step-item.active { color: var(--maroon); font-weight: 700; }

        .step-dot {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step-item.done .step-dot {
            background: #eaf8ef;
            border: 1px solid #bfe6cd;
            color: #16794c;
        }

        .step-item.active .step-dot {
            background: var(--maroon);
            color: white;
        }

        /* GRID */
        .payment-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 390px;
            gap: 22px;
            align-items: start;
        }

        /* CARD */
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(80, 30, 20, .05);
            margin-bottom: 18px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f4e8df;
        }

        .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #fdf2f2;
            border: 1px solid #f4d4d4;
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .card-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: var(--text);
        }

        /* CUSTOMER INFO */
        .customer-box {
            background: #fffaf5;
            border: 1px solid #f1e4d8;
            border-radius: 14px;
            padding: 14px;
            line-height: 1.65;
            font-size: 14px;
            color: var(--muted);
            overflow-wrap: anywhere;
        }

        .customer-box strong {
            color: var(--text);
            font-size: 15.5px;
        }

        /* PAYMENT METHOD OPTIONS */
        .method-list {
            display: grid;
            gap: 12px;
        }

        .method-option {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            border: 2px solid #e6d6ca;
            border-radius: 16px;
            cursor: pointer;
            background: #fffdfb;
            transition: .2s ease;
        }

        .method-option:hover {
            border-color: #cf9696;
        }

        .method-option.selected {
            border-color: var(--maroon);
            background: linear-gradient(135deg, #fff5f4 0%, #ffeceb 100%);
            box-shadow: 0 6px 16px rgba(148, 25, 25, 0.09);
        }

        .method-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--maroon);
            flex-shrink: 0;
        }

        .method-badge-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fbe9e7;
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .method-option.selected .method-badge-icon {
            background: var(--maroon);
            color: white;
        }

        .method-text strong {
            display: block;
            font-size: 16px;
            color: var(--maroon);
        }

        .method-text p {
            margin-top: 3px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.45;
        }

        /* GUIDE BOX */
        .guide-box {
            margin-top: 16px;
            padding: 16px;
            border-radius: 14px;
            background: #fff8ed;
            border: 1px solid #f2dfc3;
            color: #6b553e;
            font-size: 13px;
            line-height: 1.6;
        }

        .guide-box h4 {
            color: var(--maroon);
            font-size: 14.5px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .guide-steps {
            list-style: none;
            display: grid;
            gap: 8px;
        }

        .guide-steps li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .step-num {
            width: 21px;
            height: 21px;
            border-radius: 50%;
            background: var(--maroon);
            color: white;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* SUMMARY ITEMS */
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f4e8df;
        }

        .item-row:last-of-type {
            border-bottom: none;
        }

        .item-name {
            font-weight: 700;
            font-size: 14.5px;
            color: var(--text);
        }

        .item-meta {
            font-size: 12.5px;
            color: var(--muted);
            margin-top: 2px;
        }

        .item-price {
            font-weight: 700;
            font-size: 14.5px;
            color: var(--maroon);
            white-space: nowrap;
        }

        .summary-calc {
            margin-top: 14px;
            padding: 16px;
            border-radius: 14px;
            background: linear-gradient(135deg, #fff7f0, #ffede0);
            border: 1px solid #f1dccb;
        }

        .calc-row {
            display: flex;
            justify-content: space-between;
            font-size: 13.5px;
            color: #6b584f;
            margin-bottom: 8px;
        }

        .calc-total {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #dec8b7;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .calc-total span {
            font-weight: 700;
            font-size: 15px;
        }

        .calc-total strong {
            font-size: 22px;
            font-weight: 800;
            color: var(--maroon);
        }

        /* DESKTOP PAY BUTTON */
        .pay-button {
            width: 100%;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--maroon), var(--red));
            color: white;
            padding: 15px 20px;
            margin-top: 18px;
            font-size: 15.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(148, 25, 25, .2);
            transition: .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .pay-button:hover:not(:disabled) {
            background: var(--maroon-dark);
            transform: translateY(-2px);
        }

        .pay-button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            box-shadow: none;
        }

        .security-note {
            margin-top: 12px;
            padding: 10px 12px;
            background: #f0f8f2;
            border: 1px solid #cce7d2;
            border-radius: 10px;
            color: #266b38;
            font-size: 12.5px;
            text-align: center;
        }

        /* ALERTS */
        .alert {
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .alert-error {
            background: #fff0f0;
            color: #a91f1f;
            border: 1px solid #f3caca;
        }

        .alert-success {
            background: #eefaf0;
            color: #24753a;
            border: 1px solid #ccebd2;
        }

        /* STICKY BOTTOM BAR MOBILE */
        .mobile-sticky-bar {
            display: none;
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 800px) {
            body {
                padding-bottom: 92px;
            }

            .header {
                height: 60px;
                padding: 0 14px;
            }

            .logo {
                font-size: 18px;
            }

            .back-checkout {
                padding: 6px 11px;
                font-size: 12.5px;
            }

            .container {
                padding: 14px 12px 24px;
            }

            .stepper-box {
                padding: 10px 12px;
                margin-bottom: 14px;
                text-align: center;
            }

            .step-item {
                flex-direction: column;
                gap: 4px;
                font-size: 11px;
            }

            .payment-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .card {
                padding: 16px;
                border-radius: 16px;
                margin-bottom: 14px;
            }

            .method-option {
                padding: 13px;
                gap: 11px;
            }

            .method-badge-icon {
                width: 38px;
                height: 38px;
                font-size: 17px;
            }

            .method-text strong {
                font-size: 14.5px;
            }

            .method-text p {
                font-size: 12px;
            }

            .pay-button.desktop-only {
                display: none;
            }

            .mobile-sticky-bar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 200;
                background: #ffffff;
                border-top: 1px solid #ebd9cc;
                padding: 10px 14px;
                box-shadow: 0 -6px 20px rgba(60, 20, 10, 0.08);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .mobile-total-label {
                display: block;
                font-size: 11px;
                color: var(--muted);
            }

            .mobile-total-value {
                display: block;
                font-size: 17.5px;
                font-weight: 800;
                color: var(--maroon);
            }

            .mobile-pay-btn {
                border: none;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--maroon), var(--red));
                color: white;
                padding: 12px 18px;
                font-size: 13.5px;
                font-weight: 700;
                cursor: pointer;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .mobile-pay-btn:disabled {
                background: #9ca3af;
                cursor: not-allowed;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <a href="{{ route('dashboard') }}" class="logo">
        <i class="fa-solid fa-pizza-slice"></i>
        <span>PizzaMozza</span>
    </a>

    <a href="{{ route('checkout.index') }}" class="back-checkout">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
    </a>
</header>

<main class="container">

    {{-- STEPPER --}}
    <div class="stepper-box">
        <div class="step-item done">
            <span class="step-dot"><i class="bi bi-check-lg"></i></span>
            <span>1. Keranjang</span>
        </div>
        <div class="step-item done">
            <span class="step-dot"><i class="bi bi-check-lg"></i></span>
            <span>2. Checkout</span>
        </div>
        <div class="step-item active">
            <span class="step-dot">3</span>
            <span>3. Pembayaran</span>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('payment.process') }}" method="POST" id="paymentForm">
        @csrf

        <div class="payment-grid">

            {{-- KOLOM KIRI --}}
            <div>

                {{-- INFORMASI PELANGGAN --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon"><i class="bi bi-person-vcard-fill"></i></div>
                        <h2>Informasi Pengiriman</h2>
                    </div>

                    <div class="customer-box">
                        <strong>{{ auth()->user()->name }}</strong><br>
                        {{ auth()->user()->email }}<br>
                        <span style="display:inline-block; margin-top:4px; color:#5c4a41;">
                            <i class="bi bi-geo-alt-fill" style="color:var(--maroon);"></i>
                            {{ $order->address }}
                        </span>
                    </div>
                </div>

                {{-- METODE PEMBAYARAN --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon"><i class="bi bi-wallet2"></i></div>
                        <h2>Pilih Metode Pembayaran</h2>
                    </div>

                    @php $currentMethod = $payment_method ?? 'qris'; @endphp

                    <div class="method-list">
                        <label class="method-option {{ $currentMethod === 'qris' ? 'selected' : '' }}" id="optQris">
                            <input type="radio"
                                   name="payment_method"
                                   value="qris"
                                   {{ $currentMethod === 'qris' ? 'checked' : '' }}>
                            <div class="method-badge-icon">
                                <i class="bi bi-qr-code-scan"></i>
                            </div>
                            <div class="method-text">
                                <strong>QRIS (E-Wallet & M-Banking)</strong>
                                <p>Scan QRIS lewat DANA, OVO, GoPay, ShopeePay, atau Mobile Banking.</p>
                            </div>
                        </label>

                        <label class="method-option {{ $currentMethod === 'cash' ? 'selected' : '' }}" id="optCash">
                            <input type="radio"
                                   name="payment_method"
                                   value="cash"
                                   {{ $currentMethod === 'cash' ? 'checked' : '' }}>
                            <div class="method-badge-icon">
                                <i class="bi bi-cash-coin"></i>
                            </div>
                            <div class="method-text">
                                <strong>Cash / Tunai</strong>
                                <p>Bayar tunai langsung saat pesanan diterima atau diambil di toko.</p>
                            </div>
                        </label>
                    </div>

                    {{-- PANDUAN QRIS --}}
                    <div class="guide-box" id="qrisGuide" style="{{ $currentMethod === 'cash' ? 'display:none;' : '' }}">
                        <h4><i class="bi bi-lightbulb-fill"></i> Cara Pembayaran QRIS</h4>
                        <ul class="guide-steps">
                            <li>
                                <span class="step-num">1</span>
                                <span>Tekan tombol <strong>Bayar Sekarang</strong> untuk memunculkan kode QRIS.</span>
                            </li>
                            <li>
                                <span class="step-num">2</span>
                                <span>Pilih metode <strong>QRIS</strong> lalu scan menggunakan aplikasi m-banking atau e-wallet.</span>
                            </li>
                            <li>
                                <span class="step-num">3</span>
                                <span>Periksa nominal pembayaran dan konfirmasi hingga selesai.</span>
                            </li>
                        </ul>
                    </div>

                    {{-- PANDUAN CASH --}}
                    <div class="guide-box" id="cashGuide" style="{{ $currentMethod === 'cash' ? '' : 'display:none;' }}">
                        <h4><i class="bi bi-info-circle-fill"></i> Informasi Pembayaran Tunai</h4>
                        <p>
                            Pesanan akan tercatat sebagai <strong>Menunggu Pembayaran</strong>. Silakan siapkan uang pas dan serahkan kepada kurir atau kasir toko. Status berubah <strong>Lunas</strong> setelah dikonfirmasi admin.
                        </p>
                    </div>

                    <div class="security-note" id="paymentInfo">
                        {{ $currentMethod === 'cash'
                            ? 'Pembayaran tunai dikonfirmasi setelah uang diterima admin/kurir.'
                            : 'Transaksi QRIS aman & terverifikasi otomatis.' }}
                    </div>
                </div>

            </div>

            {{-- KOLOM KANAN: RINGKASAN PESANAN --}}
            <div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon"><i class="bi bi-bag-check-fill"></i></div>
                        <h2>Ringkasan Pesanan</h2>
                    </div>

                    @foreach ($order->items as $item)
                        <div class="item-row">
                            <div>
                                <div class="item-name">{{ $item->product->name ?? 'Produk' }}</div>
                                <div class="item-meta">
                                    {{ $item->variant ? $item->variant->name . ' • ' : '' }}Qty: {{ $item->quantity }}
                                </div>
                            </div>
                            <div class="item-price">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach

                    @php
                        $shippingCost = (float) ($order->shipping_cost ?? 0);
                        $subtotal = (float) $order->total_price - $shippingCost;
                    @endphp

                    <div class="summary-calc">
                        <div class="calc-row">
                            <span>Subtotal Produk</span>
                            <strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="calc-row">
                            <span>Ongkos Kirim</span>
                            <strong>{{ $shippingCost > 0 ? 'Rp' . number_format($shippingCost, 0, ',', '.') : 'Gratis' }}</strong>
                        </div>
                        <div class="calc-total">
                            <span>Total Bayar</span>
                            <strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    {{-- TOMBOL DESKTOP --}}
                    <button
                        type="submit"
                        class="pay-button desktop-only"
                        id="payButtonDesktop"
                        @if ($order->payment_status === 'paid') disabled @endif
                    >
                        <i class="bi bi-shield-check"></i>
                        <span id="payTextDesktop">
                            @if ($order->payment_status === 'paid')
                                Pesanan Sudah Dibayar
                            @elseif ($currentMethod === 'cash')
                                Konfirmasi Bayar Tunai
                            @else
                                Bayar Sekarang (QRIS)
                            @endif
                        </span>
                    </button>
                </div>
            </div>

        </div>

        {{-- STICKY BOTTOM BAR MOBILE ALA SHOPEE --}}
        <div class="mobile-sticky-bar">
            <div>
                <span class="mobile-total-label">Total Pembayaran</span>
                <strong class="mobile-total-value">Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong>
            </div>

            <button
                type="submit"
                class="mobile-pay-btn"
                id="payButtonMobile"
                @if ($order->payment_status === 'paid') disabled @endif
            >
                @if ($order->payment_status === 'paid')
                    Sudah Dibayar
                @elseif ($currentMethod === 'cash')
                    Konfirmasi Tunai
                @else
                    Bayar QRIS
                @endif
            </button>
        </div>

    </form>

</main>

{{-- MIDTRANS SNAP HANYA UNTUK QRIS --}}
@if (($payment_method ?? 'qris') === 'qris' && !empty($snapJsUrl))
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey ?? '' }}"></script>
@endif

@if (!empty($snapToken) && ($payment_method ?? 'qris') === 'qris')
    <script>
        window.addEventListener('load', function () {
            window.snap.pay(@json($snapToken), {
                onSuccess: function () {
                    window.location.href = "{{ route('payment.success') }}";
                },
                onPending: function () {
                    alert('Pembayaran sedang menunggu konfirmasi. Silakan selesaikan pembayaran QRIS.');
                },
                onError: function () {
                    alert('Pembayaran gagal. Silakan coba kembali.');
                },
                onClose: function () {
                    console.log('Popup pembayaran ditutup.');
                }
            });
        });
    </script>
@endif

<script>
    const paymentForm = document.getElementById('paymentForm');
    const payButtonDesktop = document.getElementById('payButtonDesktop');
    const payTextDesktop = document.getElementById('payTextDesktop');
    const payButtonMobile = document.getElementById('payButtonMobile');
    const paymentInfo = document.getElementById('paymentInfo');
    const qrisGuide = document.getElementById('qrisGuide');
    const cashGuide = document.getElementById('cashGuide');
    const optQris = document.getElementById('optQris');
    const optCash = document.getElementById('optCash');

    document.querySelectorAll('input[name="payment_method"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const isCash = this.value === 'cash';

            optQris?.classList.toggle('selected', !isCash);
            optCash?.classList.toggle('selected', isCash);

            if (qrisGuide) qrisGuide.style.display = isCash ? 'none' : 'block';
            if (cashGuide) cashGuide.style.display = isCash ? 'block' : 'none';

            if (payTextDesktop) {
                payTextDesktop.textContent = isCash ? 'Konfirmasi Bayar Tunai' : 'Bayar Sekarang (QRIS)';
            }
            if (payButtonMobile) {
                payButtonMobile.textContent = isCash ? 'Konfirmasi Tunai' : 'Bayar QRIS';
            }
            if (paymentInfo) {
                paymentInfo.textContent = isCash
                    ? 'Pembayaran tunai dikonfirmasi setelah uang diterima admin/kurir.'
                    : 'Transaksi QRIS aman & terverifikasi otomatis.';
            }
        });
    });

    paymentForm?.addEventListener('submit', function () {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        const isCash = selected && selected.value === 'cash';

        if (payButtonDesktop) payButtonDesktop.disabled = true;
        if (payTextDesktop) payTextDesktop.textContent = isCash ? 'Menyimpan...' : 'Memproses QRIS...';

        if (payButtonMobile) {
            payButtonMobile.disabled = true;
            payButtonMobile.textContent = isCash ? 'Menyimpan...' : 'Memproses...';
        }
    });
</script>

</body>
</html>