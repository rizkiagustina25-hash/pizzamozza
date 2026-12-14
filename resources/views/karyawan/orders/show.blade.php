@extends('layouts.karyawan')

@section('title', 'Detail Pesanan')

@push('styles')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        font-size: 13px;
        font-weight: 600;
        color: var(--pm-maroon);
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(300px, 1fr);
        gap: 22px;
        align-items: start;
    }

    .detail-column {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    .card {
        padding: 24px;
        background: var(--pm-white);
        border: 1px solid var(--pm-border);
        border-radius: 15px;
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        font-size: 15px;
        font-weight: 700;
    }

    .card-title i {
        color: var(--pm-maroon);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .info-label {
        font-size: 11px;
        color: var(--pm-muted);
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .order-item {
        display: flex;
        gap: 14px;
        padding: 16px 0;
        border-bottom: 1px solid var(--pm-cream-dark);
    }

    .order-item:first-of-type {
        padding-top: 0;
    }

    .order-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .item-image,
    .item-placeholder {
        width: 64px;
        height: 64px;
        flex-shrink: 0;
        border-radius: 12px;
        object-fit: cover;
        background: var(--pm-cream);
        color: var(--pm-maroon);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .item-info {
        flex: 1;
        min-width: 0;
    }

    .item-name {
        font-size: 14px;
        font-weight: 700;
    }

    .item-detail {
        margin-top: 5px;
        font-size: 12px;
        line-height: 1.7;
        color: var(--pm-muted);
    }

    .item-note {
        margin-top: 9px;
        padding: 9px 11px;
        border-left: 3px solid var(--pm-maroon);
        border-radius: 6px;
        background: #fff8f0;
        color: #7a2929;
        font-size: 11px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .item-price {
        flex-shrink: 0;
        font-size: 13px;
        font-weight: 700;
    }

    .address {
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        font-size: 13px;
    }

    .summary-row span:first-child {
        color: var(--pm-muted);
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 8px;
        padding-top: 14px;
        border-top: 1px solid var(--pm-border);
        font-size: 15px;
        font-weight: 700;
    }

    .total-row .total-price {
        color: var(--pm-maroon);
    }

    .form-select,
    .form-textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--pm-border);
        border-radius: 8px;
        background: var(--pm-white);
        color: var(--pm-text);
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-select {
        height: 42px;
        padding: 0 14px;
    }

    .form-select:focus,
    .form-textarea:focus {
        border-color: var(--pm-maroon);
        box-shadow: 0 0 0 3px rgba(148, 25, 25, .12);
    }

    .reason-field {
        margin-top: 14px;
    }

    .reason-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .cash-box {
        margin-top: 16px;
        padding: 15px;
        border: 1px solid #f1dfb5;
        border-radius: 10px;
        background: #fff8e8;
    }

    .cash-box p {
        margin-bottom: 12px;
        font-size: 12px;
        line-height: 1.6;
        color: #805b16;
    }

    .full-width {
        width: 100%;
    }

    @media (max-width: 1000px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .card {
            padding: 18px 16px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .order-item {
            flex-wrap: wrap;
        }

        .item-price {
            margin-left: 78px;
        }
    }
</style>
@endpush

@section('content')

    @php
        $kode = '#PM' . str_pad($order->id, 6, '0', STR_PAD_LEFT);
        $subtotal = $order->total_price - $order->shipping_cost;
    @endphp

    <a href="{{ route('karyawan.orders.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pesanan
    </a>

    <div class="page-heading">
        <div>
            <div class="heading-label">Management</div>
            <h1>Detail Pesanan</h1>
            <div class="page-description">Pesanan {{ $kode }}</div>
        </div>

        <span class="status {{ $order->status }}" style="font-size:12px;padding:7px 14px;">
            {{ ['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->status] ?? ucfirst($order->status) }}
        </span>
    </div>

    <div class="detail-grid">

        {{-- KOLOM KIRI --}}
        <div class="detail-column">

            <section class="card">
                <h2 class="card-title">
                    <i class="bi bi-box"></i>
                    Informasi Pesanan
                </h2>

                <div class="info-grid">
                    <div>
                        <div class="info-label">Nomor Pesanan</div>
                        <div class="info-value">{{ $kode }}</div>
                    </div>

                    <div>
                        <div class="info-label">Tanggal Pesanan</div>
                        <div class="info-value">{{ $order->created_at->format('d F Y, H:i') }}</div>
                    </div>

                    <div>
                        <div class="info-label">Nama Pelanggan</div>
                        <div class="info-value">{{ $order->user->name ?? 'Pelanggan' }}</div>
                    </div>

                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $order->user->email ?? '-' }}</div>
                    </div>

                    @if (!empty($order->user?->no_hp))
                        <div>
                            <div class="info-label">No. HP</div>
                            <div class="info-value">{{ $order->user->no_hp }}</div>
                        </div>
                    @endif
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">
                    <i class="bi bi-cart"></i>
                    Produk Pesanan
                </h2>

                @forelse ($order->items as $item)
                    <div class="order-item">

                        @if ($item->product && $item->product->image)
                            <img src="{{ $item->product->image_url }}"
                                 alt="{{ $item->product->name }}"
                                 class="item-image"
                                 loading="lazy">
                        @else
                            <div class="item-placeholder">
                                <i class="fa-solid fa-pizza-slice"></i>
                            </div>
                        @endif

                        <div class="item-info">
                            <div class="item-name">{{ $item->product->name ?? 'Produk' }}</div>

                            <div class="item-detail">
                                Ukuran: {{ $item->variant->name ?? '-' }}<br>
                                Jumlah: {{ $item->quantity }}
                            </div>

                            @php
                                // Topping bisa tersimpan sebagai daftar, teks JSON, atau teks biasa.
                                $daftarTopping = $item->toppings;

                                if (is_string($daftarTopping)) {
                                    $hasil = json_decode($daftarTopping, true);
                                    $daftarTopping = is_array($hasil) ? $hasil : [$daftarTopping];
                                }

                                $daftarTopping = collect(is_array($daftarTopping) ? $daftarTopping : [])
                                    ->map(fn ($t) => is_array($t)
                                        ? ['name' => $t['name'] ?? 'Topping', 'price' => (float) ($t['price'] ?? 0)]
                                        : ['name' => (string) $t, 'price' => 0.0])
                                    ->all();
                            @endphp

                            @if (!empty($daftarTopping))
                                <div class="item-note">
                                    <i class="bi bi-plus-circle"></i>
                                    <strong>Topping Tambahan:</strong>
                                    @foreach ($daftarTopping as $topping)
                                        <div>
                                            {{ $topping['name'] }}
                                            @if ($topping['price'] > 0)
                                                (+Rp{{ number_format($topping['price'], 0, ',', '.') }})
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (!empty($item->notes))
                                <div class="item-note">
                                    <i class="bi bi-chat-left-text"></i>
                                    <strong>Catatan Pembeli:</strong><br>
                                    {{ $item->notes }}
                                </div>
                            @endif
                        </div>

                        <div class="item-price">
                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>

                    </div>
                @empty
                    <p style="font-size:13px;color:var(--pm-muted);">
                        Belum ada produk dalam pesanan ini.
                    </p>
                @endforelse
            </section>

            <section class="card">
                <h2 class="card-title">
                    <i class="bi bi-geo-alt"></i>
                    Alamat Pengiriman
                </h2>

                <div class="address">
                    {{ $order->address ?: 'Alamat belum tersedia.' }}
                </div>
            </section>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="detail-column">

            <section class="card">
                <h2 class="card-title">
                    <i class="bi bi-arrow-repeat"></i>
                    Status Pesanan
                </h2>

                <form action="{{ route('karyawan.orders.updateStatus', $order->id) }}"
                      method="POST"
                      id="statusForm">
                    @csrf
                    @method('PUT')

                    <select name="status" id="orderStatus" class="form-select" required>
                        @foreach (['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $order->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <div class="reason-field" id="cancellationReasonField" style="display:none;">
                        <label for="cancellation_reason">
                            Alasan Pembatalan <span style="color:#b91c1c;">*</span>
                        </label>

                        <textarea name="cancellation_reason"
                                  id="cancellation_reason"
                                  class="form-textarea"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Tuliskan alasan pembatalan pesanan...">{{ old('cancellation_reason', $order->cancellation_reason) }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary full-width" style="margin-top:16px;">
                        <i class="bi bi-save"></i>
                        Simpan Status
                    </button>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">
                    <i class="bi bi-credit-card"></i>
                    Pembayaran
                </h2>

                <div class="summary-row">
                    <span>Metode Pembayaran</span>
                    <strong>{{ $order->payment_method === 'cash' ? 'Cash / Tunai' : 'QRIS' }}</strong>
                </div>

                <div class="summary-row">
                    <span>Status</span>
                    @if ($order->payment_status === 'paid')
                        <span class="status paid"><i class="bi bi-check-circle"></i> Lunas</span>
                    @else
                        <span class="status unpaid">Menunggu Pembayaran</span>
                    @endif
                </div>

                @if (
                    $order->payment_method === 'cash' &&
                    $order->payment_status === 'pending' &&
                    $order->status !== 'cancelled'
                )
                    <div class="cash-box">
                        <p>Pastikan uang tunai sudah diterima sebelum mengonfirmasi pembayaran.</p>

                        <form action="{{ route('karyawan.orders.confirmCashPayment', $order->id) }}"
                              method="POST"
                              onsubmit="return confirm('Pastikan uang tunai sudah diterima. Konfirmasi pembayaran sekarang?');">
                            @csrf
                            @method('PUT')

                            <button type="submit" class="btn-primary full-width">
                                <i class="bi bi-check-circle"></i>
                                Konfirmasi Pembayaran Tunai
                            </button>
                        </form>
                    </div>
                @endif
            </section>

            <section class="card">
                <h2 class="card-title">
                    <i class="bi bi-receipt"></i>
                    Ringkasan Pembayaran
                </h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="summary-row">
                    <span>Ongkos Kirim</span>
                    <span>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>

                <div class="total-row">
                    <span>Total</span>
                    <span class="total-price">
                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </section>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const select = document.getElementById('orderStatus');
        const field = document.getElementById('cancellationReasonField');
        const input = document.getElementById('cancellation_reason');

        function toggleReason() {
            const cancelled = select.value === 'cancelled';
            field.style.display = cancelled ? 'block' : 'none';
            input.required = cancelled;
        }

        select.addEventListener('change', toggleReason);
        toggleReason();
    })();
</script>
@endpush
