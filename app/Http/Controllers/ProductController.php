<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Topping;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman daftar produk pelanggan.
     */
    public function index(Request $request)
    {
        $query = Product::with('variants');

        // Filter berdasarkan kategori.
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Pencarian berdasarkan nama produk.
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->get();

        // Daftar kategori untuk pilihan filter pada halaman produk.
        $categories = Product::query()
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Penting: route /produk harus menampilkan halaman produk,
        // bukan dashboard pelanggan.
        return view('products.index', compact(
            'products',
            'categories'
        ));
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(int $id)
    {
        $product = Product::with('variants')->findOrFail($id);

        $toppings = Topping::where('active', true)
            ->orderBy('name')
            ->get();

        return view('products.show', compact(
            'product',
            'toppings'
        ));
    }
}
