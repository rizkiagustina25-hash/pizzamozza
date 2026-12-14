<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /** Stok dianggap menipis jika jumlahnya di bawah atau sama dengan angka ini. */
    public const LOW_STOCK = 5;

    /**
     * Daftar produk: pencarian, filter kategori/stok, urutan, dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Product::with('variants');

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

    /**
     * Halaman tambah produk.
     */
    public function create()
    {
        return view('karyawan.products.create');
    }

    /**
     * Simpan produk baru beserta variannya.
     */
    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['image'] = $this->uploadImage($request);

        DB::transaction(function () use ($data) {
            $product = Product::create([
                'name'        => $data['name'],
                'category'    => $data['category'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'stock'       => $data['stock'],
                'image'       => $data['image'],
            ]);

            $this->syncVariants($product, $data['variants'] ?? []);
        });

        return redirect()
            ->route('karyawan.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Halaman ubah produk.
     */
    public function edit(Product $product)
    {
        $product->load('variants');

        return view('karyawan.products.edit', compact('product'));
    }

    /**
     * Perbarui produk beserta variannya.
     */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        // Tanpa gambar baru, gambar lama tetap dipakai.
        $newImage = $this->uploadImage($request);
        $oldImage = $product->image;
        $image    = $newImage ?? $oldImage;

        DB::transaction(function () use ($data, $product, $image) {
            $product->update([
                'name'        => $data['name'],
                'category'    => $data['category'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'],
                'stock'       => $data['stock'],
                'image'       => $image,
            ]);

            $this->syncVariants($product, $data['variants'] ?? []);
        });

        // Foto lama dibersihkan hanya setelah data tersimpan.
        if ($newImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('karyawan.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus produk beserta variannya.
     */
    public function destroy(Product $product)
    {
        try {
            DB::transaction(function () use ($product) {
                $product->variants()->delete();
                $product->delete();
            });
        } catch (QueryException $e) {
            // Biasanya karena produk sudah tercatat di pesanan.
            return redirect()
                ->route('karyawan.products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah dipakai pada pesanan.');
        }

        $this->deleteImage($product->image);

        return redirect()
            ->route('karyawan.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /* ---------------------------------------------------------------
     | Helper
     --------------------------------------------------------------- */

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name'             => 'required|string|max:255',
            'category'         => 'required|string|max:100',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'stock'            => 'required|integer|min:0',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'variants'         => 'nullable|array',
            'variants.*.name'  => 'nullable|string|max:100',
            'variants.*.price' => 'nullable|numeric|min:0',
        ]);
    }

    /**
     * Simpan gambar ke public/image (sama seperti admin).
     * Mengembalikan nama file, atau null jika tidak ada upload.
     */
    private function uploadImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file   = $request->file('image');
        $folder = public_path('image');

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $filename = uniqid('product_', true) . '.' . $file->extension();
        $file->move($folder, $filename);

        return $filename;
    }

    /**
     * Hapus file foto yang diunggah lewat form produk.
     * Hanya file berawalan "product_" di public/image yang disentuh,
     * sehingga foto bawaan/seed tidak ikut terhapus.
     */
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

    /**
     * Ganti seluruh varian produk dengan data dari form.
     * Baris yang nama/harganya kosong dilewati.
     */
    private function syncVariants(Product $product, array $variants): void
    {
        $product->variants()->delete();

        $order = 0;

        foreach ($variants as $variant) {
            if (
                empty($variant['name']) ||
                !isset($variant['price']) ||
                $variant['price'] === ''
            ) {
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
