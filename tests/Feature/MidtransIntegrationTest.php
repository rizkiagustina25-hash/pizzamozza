<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Set konfigurasi Midtrans dummy untuk pengujian integrasi lokal
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-secret-key',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.signature_key' => 'SB-Mid-server-test-secret-key',
            'services.midtrans.merchant_id' => 'G123456789',
            'services.midtrans.is_production' => false,
        ]);
    }

    private function generateMidtransSignature(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . config('services.midtrans.signature_key')
        );
    }

    /**
     * INTEGRASI END-TO-END:
     * Cart -> Checkout -> Midtrans Webhook Settlement -> Stok Berkurang -> Karyawan Proses Order
     */
    public function test_end_to_end_checkout_midtrans_qris_payment_and_order_fulfillment(): void
    {
        // 1. Siapkan Pelanggan, Karyawan, dan Produk dengan stok awal 10
        $customer = User::factory()->create([
            'name' => 'Pelanggan Midtrans',
            'email' => 'pelanggan.midtrans@gmail.com',
            'role' => 'pelanggan',
            'status' => 'active',
        ]);

        $karyawan = User::factory()->create([
            'name' => 'Karyawan Dapur',
            'email' => 'karyawan.dapur@gmail.com',
            'role' => 'karyawan',
            'status' => 'active',
        ]);

        $product = Product::create([
            'name' => 'Cheese Volcano Large',
            'category' => 'pizza',
            'description' => 'Pizza keju lumer spesial.',
            'price' => 88000,
            'stock' => 10,
        ]);

        // 2. Pelanggan menambahkan 2 produk ke keranjang
        $this->actingAs($customer)
            ->post(route('cart.add'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect();

        // 3. Pelanggan melakukan checkout delivery (subtotal 176.000 + ongkir 10.000 = 186.000)
        $checkoutResponse = $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'delivery_method' => 'delivery',
                'address' => 'Jl. Ahmad Yani Km. 4, Pelaihari',
            ]);

        $checkoutResponse->assertRedirect(route('payment.index'));

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $this->assertEquals(186000, (int) $order->total_price);
        $this->assertEquals('pending', $order->payment_status);

        // Sebelum dibayar, stok produk harus tetap 10
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);

        // 4. Pelanggan membuka halaman pembayaran
        $this->actingAs($customer)
            ->get(route('payment.index'))
            ->assertStatus(200)
            ->assertSee('Cheese Volcano Large');

        // 5. Simulasi Webhook Callback dari Midtrans (QRIS Settlement)
        $midtransOrderId = 'PIZZAMOZZA-' . $order->id . '-1765872000';
        $statusCode = '200';
        $grossAmount = '186000.00';
        $signatureKey = $this->generateMidtransSignature($midtransOrderId, $statusCode, $grossAmount);

        $webhookResponse = $this->postJson(route('midtrans.notification'), [
            'transaction_time' => '2026-12-16 16:00:00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-midtrans-998877',
            'status_message' => 'midtrans payment notification',
            'status_code' => $statusCode,
            'signature_key' => $signatureKey,
            'payment_type' => 'qris',
            'order_id' => $midtransOrderId,
            'merchant_id' => 'G123456789',
            'gross_amount' => $grossAmount,
            'fraud_status' => 'accept',
        ]);

        $webhookResponse->assertStatus(200)
            ->assertJson(['message' => 'Notification processed']);

        // 6. Verifikasi status pesanan lunas & stok otomatis berkurang dari 10 menjadi 8
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'midtrans_transaction_id' => 'trx-midtrans-998877',
            'payment_type' => 'qris',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 8,
        ]);

        // 7. Karyawan memproses pesanan sampai selesai
        $this->actingAs($karyawan)
            ->put(route('karyawan.orders.updateStatus', $order), [
                'status' => 'completed',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        // 8. Pelanggan melihat halaman sukses pembayaran & detail pesanan
        $this->actingAs($customer)
            ->get(route('payment.success'))
            ->assertStatus(200);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order->id))
            ->assertStatus(200);
    }

    /**
     * INTEGRASI IDEMPOTENCY:
     * Webhook Midtrans yang dikirim ulang tidak boleh memotong stok dua kali
     */
    public function test_duplicate_midtrans_settlement_notification_does_not_deduct_stock_twice(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $product = Product::create([
            'name' => 'Extra Beef Large',
            'category' => 'pizza',
            'price' => 100000,
            'stock' => 5,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 100000,
            'status' => 'pending',
            'payment_status' => 'pending',
            'address' => 'Take Away - Diambil langsung di toko',
            'delivery_method' => 'take_away',
            'shipping_cost' => 0,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 50000,
            'subtotal' => 100000,
        ]);

        $midtransOrderId = 'PIZZAMOZZA-' . $order->id . '-1765872111';
        $payload = [
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-duplicate-111',
            'status_code' => '200',
            'signature_key' => $this->generateMidtransSignature($midtransOrderId, '200', '100000.00'),
            'payment_type' => 'qris',
            'order_id' => $midtransOrderId,
            'merchant_id' => 'G123456789',
            'gross_amount' => '100000.00',
            'fraud_status' => 'accept',
        ];

        // Webhook pertama -> stok berkurang dari 5 menjadi 3
        $this->postJson(route('midtrans.notification'), $payload)->assertStatus(200);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);

        // Webhook kedua (duplikat) -> stok tetap 3
        $this->postJson(route('midtrans.notification'), $payload)->assertStatus(200);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    }

    /**
     * INTEGRASI KEAMANAN WEBHOOK:
     * Menolak notifikasi Midtrans jika signature_key palsu atau nominal dimanipulasi
     */
    public function test_midtrans_notification_rejects_invalid_signature_and_amount_mismatch(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 75000,
            'status' => 'pending',
            'payment_status' => 'pending',
            'address' => 'Jl. Merdeka No. 1',
            'delivery_method' => 'delivery',
            'shipping_cost' => 10000,
        ]);

        $midtransOrderId = 'PIZZAMOZZA-' . $order->id . '-1765872222';

        // 1. Signature palsu -> 403 Forbidden
        $this->postJson(route('midtrans.notification'), [
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'signature_key' => 'signature-palsu-tidak-valid',
            'order_id' => $midtransOrderId,
            'gross_amount' => '75000.00',
        ])->assertStatus(403);

        // 2. Nominal tidak sesuai (misal dibayar 10.000 padahal tagihan 75.000) -> 400 Bad Request
        $this->postJson(route('midtrans.notification'), [
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'signature_key' => $this->generateMidtransSignature($midtransOrderId, '200', '10000.00'),
            'order_id' => $midtransOrderId,
            'gross_amount' => '10000.00',
        ])->assertStatus(400);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
        ]);
    }

    /**
     * INTEGRASI PEMBAYARAN TUNAI (CASH):
     * Checkout Take Away -> Pilih Cash di Payment -> Konfirmasi Lunas oleh Karyawan
     */
    public function test_end_to_end_checkout_cash_payment_and_karyawan_confirmation(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $karyawan = User::factory()->create(['role' => 'karyawan']);

        $product = Product::create([
            'name' => 'Tuna Melt Medium',
            'category' => 'pizza',
            'price' => 65000,
            'stock' => 7,
        ]);

        // Tambah ke keranjang & checkout take_away (ongkir 0)
        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'delivery_method' => 'take_away',
        ])->assertRedirect(route('payment.index'));

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        // Pelanggan memilih pembayaran tunai (cash)
        $this->actingAs($customer)
            ->post(route('payment.process'), [
                'payment_method' => 'cash',
            ])
            ->assertRedirect(route('customer.orders.show', $order->id));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_method' => 'cash',
            'payment_status' => 'pending',
        ]);

        // Karyawan mengonfirmasi pembayaran tunai
        $this->actingAs($karyawan)
            ->put(route('karyawan.orders.confirmCashPayment', $order))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);
    }
}