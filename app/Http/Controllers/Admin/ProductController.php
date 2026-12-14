<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductTopping;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Menampilkan dan mencari produk.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $products = Product::with(['variants', 'toppings'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $subQuery->orWhere('id', (int) $search);
                    }
                });
            })
            ->latest()
            ->get();

        return view('admin.products.index', compact('products', 'search'));
    }

    /**
     * Menampilkan halaman tambah produk.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Upload gambar produk ke folder public/image.
     */
    private function uploadImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');

        if (!$file) {
            return null;
        }

        $folder = public_path('image');

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $extension = strtolower($file->extension());

        $filename = 'product_' . Str::uuid() . '.' . $extension;

        $file->move($folder, $filename);

        return $filename;
    }

    /**
     * Menghapus gambar produk dari folder public/image.
     */
    private function deleteImage(?string $image): void
    {
        if (empty($image)) {
            return;
        }

        // Jangan menghapus gambar dari URL eksternal.
        if (filter_var($image, FILTER_VALIDATE_URL)) {
            return;
        }

        $filename = basename(str_replace('\\', '/', $image));

        $path = public_path('image/' . $filename);

        if (is_file($path)) {
            unlink($path);
        }
    }

    /**
     * Validasi data produk.
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'variants' => 'nullable|array',
            'variants.*.name' => 'nullable|string|max:100',
            'variants.*.price' => 'nullable|numeric|min:0',

            'toppings' => 'nullable|array',
            'toppings.*.name' => 'nullable|string|max:100',
            'toppings.*.price' => 'nullable|numeric|min:0',
        ]);
    }

    /**
     * Menambahkan produk baru.
     */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        $imageName = $this->uploadImage($request);

        try {
            DB::transaction(function () use ($data, $imageName) {
                $product = Product::create([
                    'name' => $data['name'],
                    'category' => $data['category'],
                    'description' => $data['description'] ?? null,
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'image' => $imageName,
                ]);

                // Menyimpan varian produk.
                foreach ($data['variants'] ?? [] as $index => $variant) {
                    if (
                        empty($variant['name']) ||
                        !isset($variant['price']) ||
                        $variant['price'] === ''
                    ) {
                        continue;
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variant['name'],
                        'price' => $variant['price'],
                        'sort_order' => $index,
                    ]);
                }

                // Menyimpan extra topping produk.
                foreach ($data['toppings'] ?? [] as $index => $topping) {
                    if (
                        empty($topping['name']) ||
                        !isset($topping['price']) ||
                        $topping['price'] === ''
                    ) {
                        continue;
                    }

                    ProductTopping::create([
                        'product_id' => $product->id,
                        'name' => $topping['name'],
                        'price' => $topping['price'],
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Hapus gambar jika penyimpanan database gagal.
            if ($imageName) {
                $this->deleteImage($imageName);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Melihat detail produk.
     */
    public function show(Product $product)
    {
        $product->load(['variants', 'toppings']);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Menampilkan halaman edit produk.
     */
    public function edit(Product $product)
    {
        $product->load(['variants', 'toppings']);

        return view('admin.products.edit', compact('product'));
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        // Simpan nama gambar lama.
        $oldImage = $product->image;

        // Upload gambar baru jika tersedia.
        $newImage = $this->uploadImage($request);

        try {
            DB::transaction(function () use ($data, $product, $newImage) {
                $product->update([
                    'name' => $data['name'],
                    'category' => $data['category'],
                    'description' => $data['description'] ?? null,
                    'price' => $data['price'],
                    'stock' => $data['stock'],
                    'image' => $newImage ?? $product->image,
                ]);

                // Menghapus varian lama & simpan yang terbaru.
                $product->variants()->delete();

                foreach ($data['variants'] ?? [] as $index => $variant) {
                    if (
                        empty($variant['name']) ||
                        !isset($variant['price']) ||
                        $variant['price'] === ''
                    ) {
                        continue;
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variant['name'],
                        'price' => $variant['price'],
                        'sort_order' => $index,
                    ]);
                }

                // Menghapus extra topping lama & simpan yang terbaru.
                $product->toppings()->delete();

                foreach ($data['toppings'] ?? [] as $index => $topping) {
                    if (
                        empty($topping['name']) ||
                        !isset($topping['price']) ||
                        $topping['price'] === ''
                    ) {
                        continue;
                    }

                    ProductTopping::create([
                        'product_id' => $product->id,
                        'name' => $topping['name'],
                        'price' => $topping['price'],
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Hapus gambar baru jika update gagal.
            if ($newImage) {
                $this->deleteImage($newImage);
            }

            throw $e;
        }

        // Hapus gambar lama setelah update berhasil.
        if ($newImage && $oldImage !== $newImage) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product)
    {
        $oldImage = $product->image;

        DB::transaction(function () use ($product) {
            // Hapus varian & extra topping produk.
            $product->variants()->delete();
            $product->toppings()->delete();

            // Hapus data produk.
            $product->delete();
        });

        // Hapus file gambar produk.
        $this->deleteImage($oldImage);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}