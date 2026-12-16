<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductTopping;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $products = Product::with(['variants', 'toppings', 'images'])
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

    public function create()
    {
        return view('admin.products.create');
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

    private function deleteImage(?string $image): void
    {
        if (empty($image) || filter_var($image, FILTER_VALIDATE_URL)) {
            return;
        }

        $filename = basename(str_replace('\\', '/', $image));
        $path = public_path('image/' . $filename);

        if (is_file($path)) {
            @unlink($path);
        }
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
            'toppings'         => 'nullable|array',
            'toppings.*.name'  => 'nullable|string|max:100',
            'toppings.*.price' => 'nullable|numeric|min:0',
        ]);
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

        try {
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

                foreach ($data['variants'] ?? [] as $index => $variant) {
                    if (empty($variant['name']) || !isset($variant['price']) || $variant['price'] === '') {
                        continue;
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name'       => $variant['name'],
                        'price'      => $variant['price'],
                        'sort_order' => $index,
                    ]);
                }

                foreach ($data['toppings'] ?? [] as $index => $topping) {
                    if (empty($topping['name']) || !isset($topping['price']) || $topping['price'] === '') {
                        continue;
                    }

                    ProductTopping::create([
                        'product_id' => $product->id,
                        'name'       => $topping['name'],
                        'price'      => $topping['price'],
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            $this->deleteImage($imageName);
            foreach ($galleryNames as $gName) {
                $this->deleteImage($gName);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load(['variants', 'toppings', 'images']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['variants', 'toppings', 'images']);

        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        $oldImage = $product->image;
        $newImage = $this->saveUploadedFile($request->file('image'));

        $galleryNames = [];
        foreach ($request->file('gallery', []) as $file) {
            if ($saved = $this->saveUploadedFile($file)) {
                $galleryNames[] = $saved;
            }
        }

        $deletedFileNames = [];

        try {
            DB::transaction(function () use ($data, $product, $newImage, $galleryNames, &$deletedFileNames) {
                $product->update([
                    'name'        => $data['name'],
                    'category'    => $data['category'],
                    'description' => $data['description'] ?? null,
                    'price'       => $data['price'],
                    'stock'       => $data['stock'],
                    'image'       => $newImage ?? $product->image,
                ]);

                // Hapus foto galeri yang ditandai untuk dihapus
                if (!empty($data['delete_images'])) {
                    $toDelete = $product->images()->whereIn('id', $data['delete_images'])->get();
                    foreach ($toDelete as $imgRow) {
                        $deletedFileNames[] = $imgRow->image;
                        $imgRow->delete();
                    }
                }

                // Tambah foto galeri baru
                $nextOrder = (int) $product->images()->max('sort_order') + 1;
                foreach ($galleryNames as $gName) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $gName,
                        'sort_order' => $nextOrder++,
                    ]);
                }

                $product->variants()->delete();
                foreach ($data['variants'] ?? [] as $index => $variant) {
                    if (empty($variant['name']) || !isset($variant['price']) || $variant['price'] === '') {
                        continue;
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name'       => $variant['name'],
                        'price'      => $variant['price'],
                        'sort_order' => $index,
                    ]);
                }

                $product->toppings()->delete();
                foreach ($data['toppings'] ?? [] as $index => $topping) {
                    if (empty($topping['name']) || !isset($topping['price']) || $topping['price'] === '') {
                        continue;
                    }

                    ProductTopping::create([
                        'product_id' => $product->id,
                        'name'       => $topping['name'],
                        'price'      => $topping['price'],
                        'sort_order' => $index,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            if ($newImage) {
                $this->deleteImage($newImage);
            }
            foreach ($galleryNames as $gName) {
                $this->deleteImage($gName);
            }
            throw $e;
        }

        if ($newImage && $oldImage !== $newImage) {
            $this->deleteImage($oldImage);
        }

        foreach ($deletedFileNames as $delName) {
            $this->deleteImage($delName);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $oldImage = $product->image;
        $galleryFiles = $product->images->pluck('image')->all();

        DB::transaction(function () use ($product) {
            $product->images()->delete();
            $product->variants()->delete();
            $product->toppings()->delete();
            $product->delete();
        });

        $this->deleteImage($oldImage);
        foreach ($galleryFiles as $gFile) {
            $this->deleteImage($gFile);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}