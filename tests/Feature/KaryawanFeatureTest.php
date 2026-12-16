<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaryawanFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createKaryawan(): User
    {
        return User::factory()->create([
            'name' => 'Karyawan Uji',
            'email' => 'karyawan@pizzamozza.test',
            'role' => 'karyawan',
            'status' => 'active',
        ]);
    }

    /**
     * READ: Karyawan dapat membuka dashboard, daftar produk, daftar pesanan, dan profil
     */
    public function test_karyawan_can_read_dashboard_products_orders_and_profile(): void
    {
        $karyawan = $this->createKaryawan();

        $this->actingAs($karyawan)->get(route('karyawan.dashboard'))->assertStatus(200);
        $this->actingAs($karyawan)->get(route('karyawan.products.index'))->assertStatus(200);
        $this->actingAs($karyawan)->get(route('karyawan.orders.index'))->assertStatus(200);
        $this->actingAs($karyawan)->get(route('karyawan.profile.edit'))->assertStatus(200);
    }

    /**
     * CREATE: Karyawan dapat menambahkan produk baru
     */
    public function test_karyawan_can_create_product(): void
    {
        $karyawan = $this->createKaryawan();

        $response = $this->actingAs($karyawan)->post(route('karyawan.products.store'), [
            'name' => 'BBQ Chicken Pizza',
            'category' => 'pizza',
            'description' => 'Pizza ayam saus barbeque khas PizzaMozza.',
            'price' => 78000,
            'stock' => 18,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'BBQ Chicken Pizza',
            'category' => 'pizza',
            'price' => 78000,
            'stock' => 18,
        ]);
    }

    /**
     * CREATE (Validasi Gagal): Karyawan ditolak jika menambah produk dengan data tidak valid
     */
    public function test_karyawan_cannot_create_product_with_invalid_data(): void
    {
        $karyawan = $this->createKaryawan();

        $response = $this->actingAs($karyawan)->post(route('karyawan.products.store'), [
            'name' => '',
            'category' => '',
            'price' => -1000,
            'stock' => -5,
        ]);

        $response->assertSessionHasErrors(['name', 'category', 'price', 'stock']);
    }

    /**
     * UPDATE: Karyawan dapat mengubah data produk
     */
    public function test_karyawan_can_update_product(): void
    {
        $karyawan = $this->createKaryawan();

        $product = Product::create([
            'name' => 'Hawaiian Pizza',
            'category' => 'pizza',
            'description' => 'Pizza nanas dan daging asap.',
            'price' => 72000,
            'stock' => 12,
        ]);

        $response = $this->actingAs($karyawan)->put(route('karyawan.products.update', $product), [
            'name' => 'Hawaiian Deluxe Pizza',
            'category' => 'pizza',
            'description' => 'Pizza nanas dan daging asap ekstra keju.',
            'price' => 84000,
            'stock' => 20,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Hawaiian Deluxe Pizza',
            'price' => 84000,
            'stock' => 20,
        ]);
    }

    /**
     * UPDATE: Karyawan dapat memperbarui status pesanan & konfirmasi pembayaran tunai
     */
    public function test_karyawan_can_update_order_status_and_confirm_cash(): void
    {
        $karyawan = $this->createKaryawan();
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 78000,
            'status' => 'pending',
            'payment_method' => 'cash',
            'address' => 'Jl. A. Yani Km. 3, Pelaihari',
            'phone' => '081234567899',
        ]);

        $this->actingAs($karyawan)
            ->put(route('karyawan.orders.updateStatus', $order), ['status' => 'processing'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);

        $this->actingAs($karyawan)
            ->put(route('karyawan.orders.confirmCashPayment', $order))
            ->assertRedirect();
    }

    /**
     * UPDATE: Karyawan dapat memperbarui profilnya sendiri
     */
    public function test_karyawan_can_update_profile(): void
    {
        $karyawan = $this->createKaryawan();

        $response = $this->actingAs($karyawan)->put(route('karyawan.profile.update'), [
            'name' => 'Karyawan Senior',
            'email' => 'karyawan@pizzamozza.test',
            'no_hp' => '085211112222',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $karyawan->id,
            'name' => 'Karyawan Senior',
        ]);
    }

    /**
     * DELETE: Karyawan dapat menghapus data produk
     */
    public function test_karyawan_can_delete_product(): void
    {
        $karyawan = $this->createKaryawan();

        $product = Product::create([
            'name' => 'Minuman Cola',
            'category' => 'drink',
            'price' => 15000,
            'stock' => 30,
        ]);

        $response = $this->actingAs($karyawan)->delete(route('karyawan.products.destroy', $product));

        $response->assertRedirect();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /**
     * OTORISASI: Karyawan tidak bisa mengakses halaman Admin maupun Pelanggan
     */
    public function test_karyawan_cannot_access_admin_or_customer_routes(): void
    {
        $karyawan = $this->createKaryawan();

        $adminRes = $this->actingAs($karyawan)->get(route('admin.dashboard'));
        $this->assertTrue(in_array($adminRes->status(), [302, 403]));

        $customerRes = $this->actingAs($karyawan)->get(route('dashboard'));
        $this->assertTrue(in_array($customerRes->status(), [302, 403]));
    }
}