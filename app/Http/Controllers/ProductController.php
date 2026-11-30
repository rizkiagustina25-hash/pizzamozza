<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Topping;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $query = Product::with('variants');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->get();

        // Menyiapkan data pesanan
        $orders = collect();

        $user = Auth::user();

        if ($user instanceof User) {
            $orders = $user->orders()
                ->with(['items.product', 'items.variant'])
                ->latest()
                ->get();
        }

        return view('dashboard', compact('products', 'orders'));
    }

    // Menampilkan detail produk
    public function show(int $id)
    {
        $product = Product::with('variants')->findOrFail($id);

        $toppings = Topping::where('active', true)
            ->orderBy('name')
            ->get();

        return view('products.show', compact('product', 'toppings'));
    }
}