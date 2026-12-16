<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public const LOW_STOCK = 5;

    public function index(Request $request)
    {
        $query = Product::with(['variants', 'images']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        match ($request->input('stock')) {
            'ready' => $query->where('stock', '>', 0),
            'low'   => $query->whereBetween('stock', [1, self::LOW_STOCK]),
            'empty' => $query->where('stock', 0),
            default => null,
        };

        match ($request->input('sort')) {
            'nama'        => $query->orderBy('name'),
            'stok'        => $query->orderBy('stock'),
            'harga_naik'  => $query->orderBy('price'),
            'harga_turun' => $query->orderByDesc('price'),
            default       => $query->latest(),
        };

        $products = $query->paginate(10)->withQueryString();

        $categories = Product::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('karyawan.products.index', [
            'products'   => $products,
            'categories' => $categories,
            'lowStock'   => self::LOW_STOCK,
        ]);
    }

    public function create()
    {
        return view('karyawan.products.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $imageName = $this->saveUploadedFile($request->file('image'));

        $galleryNames = [];
        foreach ($request->file('gallery', []) as $file) {
            if ($saved = $this->saveUploadedFile($file)) {
                $galleryNames[] = $saved;
            }
        }

        DB::transaction(function () use ($data, $imageName, $galleryNames) {
            $product = Product::create([
                'name'        => $data['name'],
                'category'    => $data['category'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'stock'       => $data['stock'],
                'image'       => $imageName,
            ]);

            foreach ($galleryNames as $idx => $gName) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $gName,
                    'sort_order' => $idx,
                ]);
            }

            $this->syncVariants($product, $data['variants'] ?? []);
        });

        return redirect()
            ->route('karyawan.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load(['variants', 'images']);

        return view('karyawan.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        $newImage = $this->saveUploadedFile($request->file('image'));
        $oldImage = $product->image;
        $image    = $newImage ?? $oldImage;

        $galleryNames = [];
        foreach ($request->file('gallery', []) as $file) {
            if ($saved = $this->saveUploadedFile($file)) {
                $galleryNames[] = $saved;
            }
        }

        $deletedFileNames = [];

        DB::transaction(function () use ($data, $product, $image, $galleryNames, &$deletedFileNames) {
            $product->update([
                'name'        => $data['name'],
                'category'    => $data['category'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'stock'       => $data['stock'],
                'image'       => $image,
            ]);

            if (!empty($data['delete_images'])) {
                $toDelete = $product->images()->whereIn('id', $data['delete_images'])->get();
                foreach ($toDelete as $imgRow) {
                    $deletedFileNames[] = $imgRow->image;
                    $imgRow->delete();
                }
            }

            $nextOrder = (int) $product->images()->max('sort_order') + 1;
            foreach ($galleryNames as $gName) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $gName,
                    'sort_order' => $nextOrder++,
                ]);
            }

            $this->syncVariants($product, $data['variants'] ?? []);
        });

        if ($newImage !== null) {
            $this->deleteImage($oldImage);
        }

        foreach ($deletedFileNames as $delName) {
            $this->deleteImage($delName);
        }

        return redirect()
            ->route('karyawan.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $galleryFiles = $product->images->pluck('image')->all();

        try {
            DB::transaction(function () use ($product) {
                $product->images()->delete();
                $product->variants()->delete();
                $product->delete();
            });
        } catch (QueryException $e) {
            return redirect()
                ->route('karyawan.products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah dipakai pada pesanan.');
        }

        $this->deleteImage($product->image);
        foreach ($galleryFiles as $gFile) {
            $this->deleteImage($gFile);
        }

        return redirect()
            ->route('karyawan.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name'             => 'required|string|max:255',
            'category'         => 'required|string|max:100',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'stock'            => 'required|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gallery'          => 'nullable|array|max:10',
            'gallery.*'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'delete_images'    => 'nullable|array',
            'delete_images.*'  => 'integer',
            'variants'         => 'nullable|array',
            'variants.*.name'  => 'nullable|string|max:100',
            'variants.*.price' => 'nullable|numeric|min:0',
        ]);
    }

    private function saveUploadedFile(?UploadedFile $file): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        $folder = public_path('image');

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $extension = strtolower($file->extension() ?: 'jpg');
        $filename = 'product_' . Str::uuid() . '.' . $extension;
        $file->move($folder, $filename);

        return $filename;
    }

    private function deleteImage(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $filename = basename($filename);

        if (!str_starts_with($filename, 'product_')) {
            return;
        }

        $path = public_path('image/' . $filename);

        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $product->variants()->delete();

        $order = 0;

        foreach ($variants as $variant) {
            if (empty($variant['name']) || !isset($variant['price']) || $variant['price'] === '') {
                continue;
            }

            ProductVariant::create([
                'product_id' => $product->id,
                'name'       => $variant['name'],
                'price'      => $variant['price'],
                'sort_order' => $order++,
            ]);
        }
    }
}