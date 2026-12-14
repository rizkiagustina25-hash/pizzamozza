{{-- Form bersama untuk tambah & ubah produk.
     Variabel: $action, $method (POST/PUT), $product (opsional), $submitLabel --}}
@php
    $product  = $product ?? null;
    $variants = old('variants', $product
        ? $product->variants->map(fn ($v) => ['name' => $v->name, 'price' => (int) $v->price])->all()
        : []);
@endphp

<form action="{{ $action }}"
      method="POST"
      enctype="multipart/form-data"
      class="product-form">

    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-grid">

        <div class="form-group full">
            <label for="name">Nama Produk <span class="req">*</span></label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $product->name ?? '') }}"
                   maxlength="255"
                   required
                   placeholder="Contoh: Pizza Mozzarella">
        </div>

        <div class="form-group">
            <label for="category">Kategori <span class="req">*</span></label>
            @php $kategori = old('category', $product->category ?? ''); @endphp
            <select id="category" name="category" required>
                <option value="">Pilih kategori</option>
                <option value="Pizza" @selected(strtolower($kategori) === 'pizza')>Pizza</option>
                <option value="Snack" @selected(strtolower($kategori) === 'snack')>Snack</option>
                @if ($kategori !== '' && !in_array(strtolower($kategori), ['pizza', 'snack'], true))
                    <option value="{{ $kategori }}" selected>{{ ucfirst($kategori) }}</option>
                @endif
            </select>
        </div>

        <div class="form-group">
            <label for="price">Harga Dasar (Rp) <span class="req">*</span></label>
            <input type="number"
                   id="price"
                   name="price"
                   value="{{ old('price', isset($product) ? (int) $product->price : '') }}"
                   min="0"
                   step="1"
                   required
                   placeholder="30000">
        </div>

        <div class="form-group">
            <label for="stock">Stok <span class="req">*</span></label>
            <input type="number"
                   id="stock"
                   name="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   min="0"
                   required
                   placeholder="10">
        </div>

        <div class="form-group">
            <label for="image">Foto Produk</label>

            @if (!empty($product?->image))
                <div class="current-image">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <span>Foto saat ini. Pilih file baru untuk menggantinya.</span>
                </div>
            @endif

            <input type="file"
                   id="image"
                   name="image"
                   accept="image/jpeg,image/png,image/webp">
            <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>

            <div class="current-image" id="imagePreview" style="display:none;margin:10px 0 0;">
                <img src="" alt="Pratinjau foto baru" id="imagePreviewImg">
                <span id="imagePreviewText"></span>
            </div>
        </div>

        <div class="form-group full">
            <label for="description">Deskripsi</label>
            <textarea id="description"
                      name="description"
                      rows="3"
                      placeholder="Deskripsi produk...">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        {{-- VARIAN --}}
        <div class="form-group full">
            <div class="variant-head">
                <div>
                    <label style="margin-bottom:2px;">Varian Produk</label>
                    <small>Opsional, misalnya ukuran atau rasa. Baris yang kosong diabaikan.</small>
                </div>

                <button type="button" class="btn-secondary" id="addVariant">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Varian
                </button>
            </div>

            <div id="variantsContainer">
                @foreach ($variants as $i => $variant)
                    <div class="variant-row">
                        <input type="text"
                               name="variants[{{ $i }}][name]"
                               value="{{ $variant['name'] ?? '' }}"
                               maxlength="100"
                               placeholder="Nama varian (contoh: Large)"
                               aria-label="Nama varian">

                        <input type="number"
                               name="variants[{{ $i }}][price]"
                               value="{{ $variant['price'] ?? '' }}"
                               min="0"
                               step="1"
                               placeholder="Harga (Rp)"
                               aria-label="Harga varian">

                        <button type="button" class="remove-variant" aria-label="Hapus varian">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <div class="form-actions">
        <a href="{{ route('karyawan.products.index') }}" class="btn-secondary">Batal</a>
        <button type="submit" class="btn-primary">
            <i class="bi bi-check-lg"></i>
            {{ $submitLabel }}
        </button>
    </div>

</form>

@push('styles')
<style>
    .form-card {
        max-width: 860px;
        padding: 28px;
        background: var(--pm-white);
        border: 1px solid var(--pm-border);
        border-radius: 15px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .req {
        color: #b91c1c;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group select,
    .form-group textarea,
    .variant-row input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--pm-border);
        border-radius: 8px;
        background: var(--pm-white);
        color: var(--pm-text);
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group input[type="file"] {
        width: 100%;
        font-size: 12px;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus,
    .variant-row input:focus {
        border-color: var(--pm-maroon);
        box-shadow: 0 0 0 3px rgba(148, 25, 25, .12);
    }

    .form-group small {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: var(--pm-muted);
    }

    .current-image {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
        font-size: 11px;
        color: var(--pm-muted);
    }

    .current-image img {
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        border-radius: 10px;
        object-fit: cover;
    }

    .variant-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .variant-head .btn-secondary {
        height: 38px;
    }

    #variantsContainer {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .variant-row {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr) 42px;
        gap: 10px;
    }

    .remove-variant {
        border: none;
        border-radius: 8px;
        background: #ffeded;
        color: #c43838;
        font-size: 15px;
        cursor: pointer;
    }

    .remove-variant:hover {
        background: #ffd9d9;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid var(--pm-border);
    }

    @media (max-width: 700px) {
        .form-card {
            padding: 20px 16px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .variant-row {
            grid-template-columns: 1fr 42px;
        }

        .variant-row input:nth-child(2) {
            grid-column: 1 / 2;
        }

        .form-actions {
            flex-direction: column-reverse;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        const container = document.getElementById('variantsContainer');
        let index = {{ count($variants) }};

        // Pratinjau foto sebelum disimpan.
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('imagePreviewImg');
        const previewText = document.getElementById('imagePreviewText');

        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];

            if (!file) {
                preview.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto melebihi 2 MB. Pilih foto yang lebih kecil.');
                fileInput.value = '';
                preview.style.display = 'none';
                return;
            }

            previewImg.src = URL.createObjectURL(file);
            previewText.textContent = 'Pratinjau foto baru: ' + file.name;
            preview.style.display = 'flex';
        });

        document.getElementById('addVariant').addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'variant-row';
            row.innerHTML = `
                <input type="text" name="variants[${index}][name]" maxlength="100"
                       placeholder="Nama varian (contoh: Large)" aria-label="Nama varian">
                <input type="number" name="variants[${index}][price]" min="0" step="1"
                       placeholder="Harga (Rp)" aria-label="Harga varian">
                <button type="button" class="remove-variant" aria-label="Hapus varian">
                    <i class="bi bi-trash"></i>
                </button>`;
            container.appendChild(row);
            row.querySelector('input').focus();
            index++;
        });

        container.addEventListener('click', function (event) {
            const button = event.target.closest('.remove-variant');
            if (button) button.closest('.variant-row').remove();
        });
    })();
</script>
@endpush