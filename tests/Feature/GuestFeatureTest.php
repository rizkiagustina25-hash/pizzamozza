<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GuestFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * READ: Pengunjung tanpa login dapat mengakses landing page, katalog produk, dan halaman auth
     */
    public function test_guest_can_read_public_pages_and_products(): void
    {
        $product = Product::create([
            'name' => 'Mozzarella Supreme',
            'category' => 'pizza',
            'description' => 'Pizza keju mozzarella pilihan.',
            'price' => 80000,
            'stock' => 15,
            'is_best_seller' => true,
        ]);

        $this->get(route('home'))->assertStatus(200)->assertSee('Mozzarella Supreme');
        $this->get(route('products.index'))->assertStatus(200)->assertSee('Mozzarella Supreme');
        $this->get(route('products.show', $product))->assertStatus(200)->assertSee('Mozzarella Supreme');
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);
    }

    /**
     * CREATE: Free user dapat mendaftar akun baru sebagai pelanggan
     */
    public function test_guest_can_register_new_account(): void
    {
        $response = $this->post(route('register.process'), [
            'name' => 'Pengguna Baru',
            'email' => 'penggunabaru@gmail.com',
            'no_hp' => '081277776666',
            'address' => 'Jl. Ahmad Yani Km. 5, Pelaihari',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'name' => 'Pengguna Baru',
            'email' => 'penggunabaru@gmail.com',
            'role' => 'pelanggan',
        ]);
    }

    /**
     * AUTH: Free user dapat login dengan kredensial valid dan ditolak jika password salah
     */
    public function test_guest_can_login_with_valid_credentials_and_fail_with_invalid(): void
    {
        $user = User::factory()->create([
            'name' => 'User Login',
            'email' => 'userlogin@gmail.com',
            'password' => Hash::make('rahasia123'),
            'role' => 'pelanggan',
            'status' => 'active',
        ]);

        // Gagal jika password salah
        $this->post(route('login.process'), [
            'email' => 'userlogin@gmail.com',
            'password' => 'salah123',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();

        // Berhasil jika password benar
        $this->post(route('login.process'), [
            'email' => 'userlogin@gmail.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * OTORISASI: Free user yang belum login diarahkan ke halaman login saat mengakses fitur terproteksi
     */
    public function test_guest_cannot_access_protected_role_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('cart.index'))->assertRedirect(route('login'));
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('karyawan.dashboard'))->assertRedirect(route('login'));
    }
}