<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    // Membuat akun admin untuk pengujian
    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }


    // 1. Admin dapat membuka halaman daftar produk
    public function test_admin_can_open_product_index(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->get(route('admin.products.index'));

        $response->assertStatus(200);
    }


    // 2. Admin dapat membuka halaman tambah produk
    public function test_admin_can_open_product_create_page(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->get(route('admin.products.create'));

        $response->assertStatus(200);
    }


    // 3. Admin dapat menambahkan produk
    public function test_admin_can_store_product(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name'        => 'Pizza Mozzarella',
                'category'    => 'pizza',
                'description' => 'Pizza dengan keju mozzarella',
                'price'       => 50000,
                'stock'       => 10,
            ]);

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name'  => 'Pizza Mozzarella',
            'price' => 50000,
        ]);
    }


    // 4. Admin dapat melihat detail produk
    public function test_admin_can_view_product_detail(): void
    {
        $admin = $this->admin();

        $product = Product::create([
            'name'        => 'Pizza Test',
            'category'    => 'pizza',
            'description' => 'Produk untuk testing',
            'price'       => 45000,
            'stock'       => 10,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.products.show', $product->id));

        $response->assertStatus(200);
    }


    // 5. Admin dapat membuka halaman edit produk
    public function test_admin_can_open_product_edit_page(): void
    {
        $admin = $this->admin();

        $product = Product::create([
            'name'        => 'Pizza Test',
            'category'    => 'pizza',
            'description' => 'Produk untuk testing',
            'price'       => 45000,
            'stock'       => 10,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.products.edit', $product->id));

        $response->assertStatus(200);
    }


    // 6. Admin dapat memperbarui produk
    public function test_admin_can_update_product(): void
    {
        $admin = $this->admin();

        $product = Product::create([
            'name'        => 'Pizza Lama',
            'category'    => 'pizza',
            'description' => 'Deskripsi lama',
            'price'       => 40000,
            'stock'       => 5,
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.products.update', $product->id), [
                'name'        => 'Pizza Baru',
                'category'    => 'pizza',
                'description' => 'Deskripsi baru',
                'price'       => 55000,
                'stock'       => 15,
            ]);

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id'    => $product->id,
            'name'  => 'Pizza Baru',
            'price' => 55000,
        ]);
    }


    // 7. Admin dapat menghapus produk
    public function test_admin_can_delete_product(): void
    {
        $admin = $this->admin();

        $product = Product::create([
            'name'        => 'Pizza Hapus',
            'category'    => 'pizza',
            'description' => 'Produk untuk dihapus',
            'price'       => 30000,
            'stock'       => 5,
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product->id));

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}