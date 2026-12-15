@extends('layouts.karyawan')

@section('title', 'Data Produk')

@push('styles')
<style>
    /* FILTER */
    .filter-card {
        padding: 16px 20px;
        margin-bottom: 20px;
        background: var(--pm-white);
        border: 1px solid var(--pm-border);
        border-radius: 15px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(160px, 1.5fr) repeat(3, minmax(115px, 1fr)) auto auto;
        gap: 10px;
        align-items: center;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 0 12px;
        border: 1px solid var(--pm-border);
        border-radius: 8px;
        background: var(--pm-white);
        color: var(--pm-text);
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .filter-form .btn-primary,
    .filter-form .btn-secondary {
        height: 40px;
        padding: 0 14px;
        white-space: nowrap;
    }

    .stock-low {
        background: #fff3d6;
        color: #946200;
    }

    .filter-input:focus,
    .filter-select:focus {
        border-color: var(--pm-maroon);
        box-shadow: 0 0 0 3px rgba(148, 25, 25, .12);
    }

    /* TABEL PRODUK */
    .product-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .product-thumb {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--pm-cream);
        color: var(--pm-maroon);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 18px;
    }

    .product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-name {
        font-weight: 700;
        color: var(--pm-text);
        line-height: 1.3;
    }

    .product-id {
        margin-top: 3px;
        font-size: 11px;
        color: var(--pm-muted);
    }

    .category-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 999px;
        background: #f5e5df;
        color: var(--pm-maroon);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .price-cell {
        font-weight: 700;
        color: var(--pm-text);
        white-space: nowrap;
    }

    .stock-available,
    .stock-empty {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .stock-available {
        background: #eaf8ef;
        color: #26864b;
    }

    .stock-empty {
        background: #ffeded;
        color: #c43838;
    }

    .variant-list {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .variant-item {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font-size: 12px;
    }

    .variant-name {
        font-weight: 600;
        color: var(--pm-text);
    }

    .variant-price {
        color: var(--pm-muted);
        white-space: nowrap;
    }

    .no-variant {
        font-size: 12px;
        color: #b5aaa3;
    }

    .table-footer {
        padding: 14px 24px;
        border-top: 1px solid var(--pm-border);
        font-size: 12px;
        color: var(--pm-muted);
    }

    /* AKSI */
    .action-cell {
        display: flex;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-edit,
    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 32px;
        padding: 0 10px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-edit {
        background: #f5e5df;
        color: var(--pm-maroon);
    }

    .btn-edit:hover {
        background: #ecd3ca;
    }

    .btn-delete {
        background: #ffeded;
        color: #c43838;
    }

    .btn-delete:hover {
        background: #ffd9d9;
    }

    @media (max-width: 960px) {
        .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-input {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 560px) {
        .filter-form {
            grid-template-columns: 1fr;
        }

        .panel-header,
        .table-footer {
            padding-left: 18px;
            padding-right: 18px;
        }
    }
</style>
@endpush

@section('content')

    {{-- HEADER HALAMAN --}}
    <div class="page-heading">
        <div>
            <div class="heading-label">Management</div>
            <h1>Data Produk</h1>
            <div class="page-description">
                Kelola produk dan varian PizzaMozza.
            </div>
        </div>

        <a href="{{ route('karyawan.products.create') }}" class="btn-primary">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    {{-- FILTER --}}
    <div class="filter-card">
        <form action="{{ route('karyawan.products.index') }}"
              method="GET"
              class="filter-form">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama produk..."
                   class="filter-input"
                   aria-label="Cari nama produk">

            <select name="category" class="filter-select" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category }}"
                        @selected(request('category') == $category)>
                        {{ ucfirst($category) }}
                    </option>
                @endforeach
            </select>

            <select name="stock" class="filter-select" aria-label="Filter stok">
                <option value="">Semua Stok</option>
                <option value="ready" @selected(request('stock') === 'ready')>Tersedia</option>
                <option value="low" @selected(request('stock') === 'low')>Menipis (≤ {{ $lowStock }})</option>
                <option value="empty" @selected(request('stock') === 'empty')>Habis</option>
            </select>

            <select name="sort" class="filter-select" aria-label="Urutkan">
                <option value="">Terbaru</option>
                <option value="nama" @selected(request('sort') === 'nama')>Nama A-Z</option>
                <option value="stok" @selected(request('sort') === 'stok')>Stok terendah</option>
                <option value="harga_naik" @selected(request('sort') === 'harga_naik')>Harga termurah</option>
                <option value="harga_turun" @selected(request('sort') === 'harga_turun')>Harga termahal</option>
            </select>

            <button type="submit" class="btn-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <a href="{{ route('karyawan.products.index') }}" class="btn-secondary">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>

        </form>
    </div>

    {{-- TABEL PRODUK --}}
    <section class="panel">

        <div class="panel-header">
            <div>
                <div class="panel-title">
                    <i class="bi bi-box-seam" style="color:var(--pm-maroon);margin-right:6px;"></i>
                    Daftar Produk
                </div>
                <div class="panel-subtitle">
                    Berikut daftar produk yang tersedia di PizzaMozza.
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Varian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>

                            <td>
                                <div class="product-cell">
                                    <div class="product-thumb">
                                        @if (!empty($product->image))
                                            <img src="{{ $product->image_url }}"
                                                 alt="{{ $product->name }}"
                                                 loading="lazy">
                                        @else
                                            <i class="fa-solid fa-pizza-slice"></i>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="product-name">{{ $product->name }}</div>
                                        <div class="product-id">ID Produk: {{ $product->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="category-badge">
                                    {{ ucfirst($product->category) }}
                                </span>
                            </td>

                            <td class="price-cell">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($product->stock > $lowStock)
                                    <span class="stock-available">{{ $product->stock }}</span>
                                @elseif ($product->stock > 0)
                                    <span class="stock-available stock-low">{{ $product->stock }} (menipis)</span>
                                @else
                                    <span class="stock-empty">Habis</span>
                                @endif
                            </td>

                            <td>
                                @if ($product->variants->isNotEmpty())
                                    <div class="variant-list">
                                        @foreach ($product->variants as $variant)
                                            <div class="variant-item">
                                                <span class="variant-name">{{ $variant->name }}</span>
                                                <span class="variant-price">
                                                    Rp {{ number_format($variant->price, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="no-variant">Tidak ada varian</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-cell">
                                    <a href="{{ route('karyawan.products.edit', $product) }}"
                                       class="btn-edit">
                                        <i class="bi bi-pencil-square"></i>
                                        Ubah
                                    </a>

                                    <button type="button"
                                            class="btn-delete"
                                            data-delete-url="{{ route('karyawan.products.destroy', $product) }}"
                                            data-delete-name="{{ $product->name }}">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>
                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-box-seam"></i>
                                <strong style="color:var(--pm-text);">Belum ada produk.</strong>
                                <div style="margin-top:4px;font-size:12px;">
                                    @if (request()->hasAny(['search', 'category', 'stock']))
                                        Tidak ada produk yang cocok dengan filter Anda.
                                    @else
                                        Data produk belum tersedia di PizzaMozza.
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="table-footer">
            Total produk: {{ $products->total() }}
        </div>

        {{ $products->links('karyawan.partials.pagination') }}

    </section>

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div class="modal-overlay" id="deleteModal" aria-hidden="true">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">

            <div class="modal-icon">
                <i class="bi bi-trash"></i>
            </div>

            <h3 id="deleteTitle">Hapus Produk?</h3>
            <p>
                Produk <strong id="deleteName"></strong> beserta variannya
                akan dihapus dan tidak dapat dikembalikan.
            </p>

            <div class="modal-actions">
                <button type="button" class="cancel-button" id="deleteCancel">
                    Batal
                </button>

                <form method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="confirm-button">
                        Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const nameEl = document.getElementById('deleteName');

        const setOpen = (open) => {
            modal.classList.toggle('show', open);
            modal.setAttribute('aria-hidden', open ? 'false' : 'true');
            document.body.style.overflow = open ? 'hidden' : '';
        };

        document.querySelectorAll('[data-delete-url]').forEach((btn) => {
            btn.addEventListener('click', () => {
                form.action = btn.dataset.deleteUrl;
                nameEl.textContent = btn.dataset.deleteName;
                setOpen(true);
            });
        });

        document.getElementById('deleteCancel')
            .addEventListener('click', () => setOpen(false));

        modal.addEventListener('click', (event) => {
            if (event.target === modal) setOpen(false);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setOpen(false);
        });
    })();
</script>
@endpush