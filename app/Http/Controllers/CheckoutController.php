<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $total = collect($cart)->sum(
            fn ($item) => (float) (
                $item['subtotal'] ??
                ((float) ($item['unit_price'] ?? $item['price'] ?? 0) * (int) ($item['quantity'] ?? 0))
            )
        );

        $shippingCost = 10000;

        $user = Auth::user()->load('addresses');

$addresses = $user->addresses;

$primaryAddress = $addresses->firstWhere('is_primary', true)
    ?? $addresses->first();


$user = Auth::user()->load('addresses');

$addresses = $user->addresses;

$primaryAddress = $addresses->firstWhere('is_primary', true)
    ?? $addresses->first();

return view('checkout.index', compact(
    'cart',
    'total',
    'shippingCost',
    'addresses',
    'primaryAddress'
));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'delivery_method' => ['required', 'in:delivery,take_away'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        $deliveryMethod = $validated['delivery_method'];

        $shippingCost = $deliveryMethod === 'delivery'
            ? 10000
            : 0;

        if (
            $deliveryMethod === 'delivery' &&
            empty(trim((string) ($validated['address'] ?? '')))
        ) {
            return back()
                ->withErrors(['address' => 'Alamat pengiriman wajib diisi.'])
                ->withInput();
        }

        $address = $deliveryMethod === 'delivery'
            ? trim((string) $validated['address'])
            : 'Take Away - Diambil langsung di toko';

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        foreach ($cart as $item) {
            if (empty($item['product_id']) || empty($item['quantity'])) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', 'Data keranjang tidak lengkap. Silakan tambahkan produk kembali.');
            }
        }

        // Validasi stok untuk setiap produk.
        $requestedQuantities = collect($cart)
            ->groupBy('product_id')
            ->map(fn ($items) => $items->sum(
                fn ($item) => (int) $item['quantity']
            ));

        $products = Product::whereIn(
            'id',
            $requestedQuantities->keys()
        )->get()->keyBy('id');

        foreach ($requestedQuantities as $productId => $qty) {
            $product = $products->get($productId);

            if (!$product || (int) $product->stock <= 0) {
                $name = $product?->name ?? 'Produk';

                return redirect()
                    ->route('cart.index')
                    ->with('error', "Stok produk {$name} sedang habis.");
            }

            if ((int) $product->stock < $qty) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', "Stok produk {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.");
            }
        }

        $subtotal = collect($cart)->sum(
            fn ($item) => (float) (
                $item['subtotal'] ??
                ((float) ($item['unit_price'] ?? $item['price'] ?? 0) * (int) $item['quantity'])
            )
        );

        $total = $subtotal + $shippingCost;

        // Gunakan kembali pesanan pending milik pelanggan.
        $orderId = session()->get('order_id');

        $order = null;

        if ($orderId) {
            $order = Order::where('id', $orderId)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->where('payment_status', 'pending')
                ->first();
        }

        $order = DB::transaction(function () use (
            $order,
            $cart,
            $total,
            $address,
            $deliveryMethod,
            $shippingCost
        ) {
            if (!$order) {
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total_price' => $total,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'address' => $address,
                    'delivery_method' => $deliveryMethod,
                    'shipping_cost' => $shippingCost,
                ]);
            } else {
                $order->update([
                    'total_price' => $total,
                    'address' => $address,
                    'delivery_method' => $deliveryMethod,
                    'shipping_cost' => $shippingCost,
                    'snap_token' => null,
                ]);

                // Hapus item lama sebelum menyimpan keranjang terbaru.
                $order->items()->delete();
            }

            foreach ($cart as $item) {
                $unitPrice = (float) (
                    $item['unit_price'] ?? $item['price'] ?? 0
                );

                $quantity = (int) $item['quantity'];

                OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'quantity' => $quantity,
                'price' => $unitPrice,
                'subtotal' => (float) (
                    $item['subtotal'] ?? ($unitPrice * $quantity)
                ),
                'notes' => $item['notes'] ?? null,
                'toppings' => $item['toppings'] ?? [],
            ]);
            }

            return $order;
        });

        session()->put('order_id', $order->id);

        // Hindari token pembayaran lama.
        session()->forget('snap_token');

        return redirect()->route('payment.index');
    }
}