<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan@pizzamozza.test',
            'role' => 'pelanggan',
            'status' => 'active',
        ], $overrides));
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Cheese Volcano',
            'description' => 'Pizza keju lumer spesial',
            'price' => 75000,
            'stock' => 20,
            'is_best_seller' => true,
        ], $overrides));
    }

    /**
     * READ: Pelanggan bisa membuka dashboard, pesanan saya, akun saya, dan daftar/detail produk
     */
    public function test_customer_can_read_dashboard_and_products(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Halo, Pelanggan Uji');

        $this->actingAs($customer)
            ->get(route('dashboard', ['menu' => 'orders']))
            ->assertStatus(200);

        $this->actingAs($customer)
            ->get(route('dashboard', ['menu' => 'profile']))
            ->assertStatus(200)
            ->assertSee('pelanggan@pizzamozza.test');

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertStatus(200)
            ->assertSee('Cheese Volcano');

        $this->actingAs($customer)
            ->get(route('products.show', $product))
            ->assertStatus(200)
            ->assertSee('Cheese Volcano');
    }

    /**
     * CREATE: Pelanggan dapat menambahkan produk ke keranjang (cart.add)
     */
    public function test_customer_can_add_product_to_cart(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $response = $this->actingAs($customer)
            ->post(route('cart.add'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

        $response->assertRedirect();

        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Cheese Volcano');
    }

    /**
     * CREATE: Pelanggan dapat memberi rating/ulasan pada produk (products.rating.store)
     */
    public function test_customer_can_create_product_rating(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $response = $this->actingAs($customer)
            ->post(route('products.rating.store', $product), [
                'rating' => 5,
                'comment' => 'Kejunya melimpah dan enak banget!',
            ]);

        $response->assertRedirect();
    }

    /**
     * UPDATE: Pelanggan dapat memperbarui profil akunnya (profile.update)
     */
    public function test_customer_can_update_profile(): void
    {
        $customer = $this->createCustomer();

        $response = $this->actingAs($customer)
            ->put(route('profile.update'), [
                'name' => 'Pelanggan Baru',
                'email' => 'pelanggan@pizzamozza.test',
                'no_hp' => '081234567890',
                'address' => 'Jl. Ahmad Yani, Pelaihari',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Pelanggan Baru',
        ]);
    }

    /**
     * DELETE: Pelanggan dapat mengosongkan keranjang (cart.clear)
     */
    public function test_customer_can_clear_cart(): void
    {
        $customer = $this->createCustomer();
        $product = $this->createProduct();

        $this->actingAs($customer)->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($customer)
            ->delete(route('cart.clear'));

        $response->assertRedirect();
    }

    /**
     * OTORISASI: Pelanggan dilarang mengakses halaman admin maupun karyawan
     */
    public function test_customer_cannot_access_admin_or_karyawan_routes(): void
    {
        $customer = $this->createCustomer();

        $adminResponse = $this->actingAs($customer)->get(route('admin.dashboard'));
        $this->assertTrue(in_array($adminResponse->status(), [302, 403]));

        $karyawanResponse = $this->actingAs($customer)->get(route('karyawan.dashboard'));
        $this->assertTrue(in_array($karyawanResponse->status(), [302, 403]));
    }
}