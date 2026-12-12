<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Topping;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    private function usesDatabaseCart(): bool
    {
        return Auth::check() && Schema::hasTable('cart_items');
    }

    private function getCartData(): array
    {
        $cart = [];
        $total = 0;

        if ($this->usesDatabaseCart()) {
            $items = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->get();

            foreach ($items as $item) {
                if (!$item->product) {
                    continue;
                }

                $unitPrice = (float) $item->price;
                $quantity = (int) $item->quantity;
                $subtotal = $unitPrice * $quantity;

                $cart[$item->id] = [
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'name' => $item->product->name,
                    'product_name' => $item->product->name,
                    'variant_name' => $item->variant_name ?? 'Reguler',
                    'price' => $unitPrice,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'toppings' => $item->toppings ?? [],
                    'notes' => $item->notes ?? '',
                    'image' => $item->product->image
                        ?? $item->product->gambar
                        ?? $item->product->foto
                        ?? null,
                ];

                $total += $subtotal;
            }

            session()->put('cart', $cart);
        } else {
            $cart = session()->get('cart', []);

            foreach ($cart as $item) {
                $total += (float) (
                    $item['subtotal']
                    ?? (
                        (float) ($item['unit_price'] ?? $item['price'] ?? 0)
                        * (int) ($item['quantity'] ?? 1)
                    )
                );
            }
        }

        return [$cart, $total];
    }

    public function index(): View
    {
        [$cart, $total] = $this->getCartData();

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'toppings' => ['sometimes', 'array'],
            'toppings.*' => ['integer', 'distinct', 'exists:toppings,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::with('variants')
            ->findOrFail($validated['product_id']);

        $variant = null;

        if (!empty($validated['variant_id'])) {
            $variant = $product->variants->firstWhere(
                'id',
                (int) $validated['variant_id']
            );

            if (!$variant) {
                throw ValidationException::withMessages([
                    'variant_id' => 'Varian tidak sesuai dengan produk.',
                ]);
            }
        } elseif ($product->variants->isNotEmpty()) {
            $variant = $product->variants->sortBy('price')->first();
        }

        $quantity = (int) $validated['quantity'];
        $variantName = $variant?->name ?? 'Reguler';

        $toppingIdsInput = $validated['toppings'] ?? [];

        $toppings = Topping::query()
            ->where('active', true)
            ->whereIn('id', $toppingIdsInput)
            ->get();

        if ($toppings->count() !== count($toppingIdsInput)) {
            throw ValidationException::withMessages([
                'toppings' => 'Ada topping yang tidak tersedia atau tidak aktif.',
            ]);
        }

        $isLarge = str_contains(strtolower($variantName), 'large');

        $toppingRows = $toppings->map(function ($topping) use ($isLarge) {
            return [
                'id' => $topping->id,
                'name' => $topping->name,
                'price' => (float) (
                    $isLarge
                        ? $topping->price_large
                        : $topping->price_medium
                ),
            ];
        })->values()->all();

        $basePrice = $variant
            ? (float) $variant->price
            : (float) $product->price;

        $unitPrice = $basePrice + collect($toppingRows)->sum('price');
        $notes = trim($validated['notes'] ?? '');

        $toppingIds = collect($toppingRows)
            ->pluck('id')
            ->sort()
            ->values()
            ->all();

        if ((int) $product->stock <= 0) {
            $msg = "Stok produk {$product->name} sedang habis.";

            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->withInput()->with('error', $msg);
        }

        if ($this->usesDatabaseCart()) {
            $existingItems = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->get();

            $existingProductQty = (int) $existingItems->sum('quantity');

            if (($existingProductQty + $quantity) > (int) $product->stock) {
                $msg = "Stok produk {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.";

                if ($request->expectsJson()) {
                    return response()->json(['message' => $msg], 422);
                }

                return back()->withInput()->with('error', $msg);
            }

            $matchingItems = $existingItems
                ->where('variant_id', $variant?->id)
                ->where('price', $unitPrice)
                ->where('notes', $notes ?: null);

            $cartItem = $matchingItems->first(function ($item) use ($toppingIds) {
                $existingToppingIds = collect($item->toppings ?? [])
                    ->pluck('id')
                    ->sort()
                    ->values()
                    ->all();

                return $existingToppingIds === $toppingIds;
            });

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'variant_name' => $variantName,
                    'price' => $unitPrice,
                    'toppings' => $toppingRows,
                    'notes' => $notes ?: null,
                    'quantity' => $quantity,
                ]);
            }
        } else {
            $cart = session()->get('cart', []);

            $existingProductQty = collect($cart)
                ->where('product_id', $product->id)
                ->sum('quantity');

            if (($existingProductQty + $quantity) > (int) $product->stock) {
                $msg = "Stok produk {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.";

                if ($request->expectsJson()) {
                    return response()->json(['message' => $msg], 422);
                }

                return back()->withInput()->with('error', $msg);
            }

            $cartKey = $product->id
                . '-'
                . ($variant?->id ?? 'default')
                . '-'
                . md5(json_encode([
                    'toppings' => $toppingIds,
                    'notes' => $notes,
                ]));

            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] += $quantity;
                $cart[$cartKey]['subtotal'] =
                    $cart[$cartKey]['unit_price'] * $cart[$cartKey]['quantity'];
            } else {
                $cart[$cartKey] = [
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'name' => $product->name,
                    'product_name' => $product->name,
                    'variant_name' => $variantName,
                    'price' => $unitPrice,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $unitPrice * $quantity,
                    'toppings' => $toppingRows,
                    'notes' => $notes,
                    'image' => $product->image
                        ?? $product->gambar
                        ?? $product->foto
                        ?? null,
                ];
            }

            session()->put('cart', $cart);
        }

        [$cart, $total] = $this->getCartData();
        $cartCount = array_sum(array_column($cart, 'quantity'));

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang.',
                'cart_count' => $cartCount,
                'cart_total' => $total,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, int|string $key): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) $validated['quantity'];

        if ($this->usesDatabaseCart()) {
            $item = CartItem::where('id', $key)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $product = Product::find($item->product_id);

            if (!$product || $quantity > (int) $product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Jumlah produk melebihi stok yang tersedia.');
            }

            $otherItemsQty = CartItem::where('user_id', Auth::id())
                ->where('product_id', $item->product_id)
                ->where('id', '!=', $item->id)
                ->sum('quantity');

            if (($otherItemsQty + $quantity) > (int) $product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok produk {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.");
            }

            $item->update(['quantity' => $quantity]);
        } else {
            $cart = session()->get('cart', []);

            if (!isset($cart[$key])) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak ditemukan di keranjang.');
            }

            $product = Product::find($cart[$key]['product_id'] ?? null);

            if (!$product || (int) $product->stock <= 0) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok produk sedang habis.');
            }

            $otherItemsQty = collect($cart)
                ->except($key)
                ->where('product_id', $product->id)
                ->sum('quantity');

            if (($otherItemsQty + $quantity) > (int) $product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok produk {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.");
            }

            $cart[$key]['quantity'] = $quantity;
            $unitPrice = (float) ($cart[$key]['unit_price'] ?? $cart[$key]['price'] ?? 0);
            $cart[$key]['unit_price'] = $unitPrice;
            $cart[$key]['price'] = $unitPrice;
            $cart[$key]['subtotal'] = $unitPrice * $quantity;

            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(int|string $key): RedirectResponse
    {
        if ($this->usesDatabaseCart()) {
            CartItem::where('id', $key)
                ->where('user_id', Auth::id())
                ->firstOrFail()
                ->delete();
        } else {
            $cart = session()->get('cart', []);

            if (!isset($cart[$key])) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak ditemukan di keranjang.');
            }

            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        if ($this->usesDatabaseCart()) {
            CartItem::where('user_id', Auth::id())->delete();
        }

        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
