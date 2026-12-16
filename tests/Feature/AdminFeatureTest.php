<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin PizzaMozza',
            'email' => 'admin@pizzamozza.test',
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    /**
     * READ: Admin dapat membuka dashboard dan seluruh halaman manajemen utama
     */
    public function test_admin_can_read_dashboard_and_management_pages(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.products.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.employees.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.customers.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.sales-report.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.saw.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.best-seller.index'))->assertStatus(200);
    }

    /**
     * CREATE: Admin dapat menambahkan produk baru ke database
     */
    public function test_admin_can_create_product(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Super Supreme Pizza',
            'category' => 'pizza',
            'description' => 'Pizza spesial dengan daging sapi, ayam, dan paprika.',
            'price' => 95000,
            'stock' => 25,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'Super Supreme Pizza',
            'category' => 'pizza',
            'price' => 95000,
            'stock' => 25,
        ]);
    }

    /**
     * CREATE (Validasi Gagal): Admin ditolak jika menambah produk dengan data kosong/minus
     */
    public function test_admin_cannot_create_product_with_invalid_data(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => '',
            'category' => '',
            'price' => -5000,
            'stock' => -1,
        ]);

        $response->assertSessionHasErrors(['name', 'category', 'price', 'stock']);
    }

    /**
     * CREATE: Admin dapat menambahkan akun karyawan baru
     */
    public function test_admin_can_create_employee(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.employees.store'), [
            'name' => 'Karyawan Dapur 1',
            'email' => 'karyawan1@pizzamozza.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'no_hp' => '081299998888',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'karyawan1@pizzamozza.test',
            'role' => 'karyawan',
        ]);
    }

    /**
     * UPDATE: Admin dapat mengubah data produk
     */
    public function test_admin_can_update_product(): void
    {
        $admin = $this->createAdmin();

        $product = Product::create([
            'name' => 'Tuna Melt',
            'category' => 'pizza',
            'description' => 'Pizza tuna',
            'price' => 70000,
            'stock' => 15,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Tuna Melt Special',
            'category' => 'pizza',
            'description' => 'Pizza tuna dengan ekstra keju',
            'price' => 82000,
            'stock' => 30,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Tuna Melt Special',
            'price' => 82000,
            'stock' => 30,
        ]);
    }

    /**
     * UPDATE: Admin dapat memperbarui status pesanan
     */
    public function test_admin_can_update_order_status(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create(['role' => 'pelanggan']);

        $order = Order::create([
            'user_id' => $customer->id,
            'total_price' => 95000,
            'status' => 'pending',
            'address' => 'Jl. Ahmad Yani No. 10, Pelaihari',
            'phone' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.orders.updateStatus', $order), [
            'status' => 'processing',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    /**
     * DELETE: Admin dapat menghapus produk
     */
    public function test_admin_can_delete_product(): void
    {
        $admin = $this->createAdmin();

        $product = Product::create([
            'name' => 'Produk Hapus',
            'category' => 'snack',
            'price' => 25000,
            'stock' => 5,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        $response->assertRedirect();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}