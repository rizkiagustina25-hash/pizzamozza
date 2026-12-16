@props(['product' => null])

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<div class="pm-media-wrapper" style="display:flex;flex-direction:column;gap:20px;">
    {{-- 1. FOTO UTAMA --}}
    <div style="border:1px solid #e7d8cc;border-radius:14px;padding:18px;background:#fffdf9;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
            <div>
                <strong style="font-size:14px;color:#34241f;">Foto Utama Produk</strong>
                <div style="font-size:12px;color:#81716a;">Ditampilkan di kartu menu & daftar produk. Bisa di-adjust/crop sebelum disimpan.</div>
            </div>
            <label for="mainImageInput"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;background:#941919;color:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                <i class="bi bi-crop"></i> Pilih & Atur Foto Utama
            </label>
        </div>

        <input type="file" id="mainImageInput" name="image" accept="image/jpeg,image/png,image/webp" style="display:none;">

        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-top:12px;">
            <div id="mainPreviewBox" style="width:130px;height:130px;border-radius:12px;overflow:hidden;border:1px solid #e7d8cc;background:#f5ebe3;display:flex;align-items:center;justify-content:center;">
                @if (!empty($product?->image))
                    <img id="mainPreviewImg" src="{{ $product->image_url }}" alt="Foto Utama" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <img id="mainPreviewImg" src="" alt="Preview" style="width:100%;height:100%;object-fit:cover;display:none;">
                    <span id="mainPreviewPlaceholder" style="font-size:12px;color:#81716a;text-align:center;padding:8px;">Belum ada foto</span>
                @endif
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="button" id="reCropMainBtn"
                        style="display:none;align-items:center;gap:6px;padding:7px 12px;border-radius:8px;border:1px solid #e7d8cc;background:#fff;color:#34241f;font-size:12px;font-weight:600;cursor:pointer;">
                    <i class="bi bi-aspect-ratio"></i> Crop Ulang Foto Utama
                </button>
                <span id="mainImageInfo" style="font-size:12px;color:#81716a;">Format JPG, PNG, WEBP (Maks. 4 MB)</span>
            </div>
        </div>
    </div>

    {{-- 2. GALERI FOTO TAMBAHAN (MULTI-UPLOAD) --}}
    <div style="border:1px solid #e7d8cc;border-radius:14px;padding:18px;background:#fffdf9;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
            <div>
                <strong style="font-size:14px;color:#34241f;">Foto Tambahan / Galeri Produk</strong>
                <div style="font-size:12px;color:#81716a;">Tambahkan beberapa foto pendukung (tampak samping, potongan pizza, kemasan, dll). Setiap foto bisa di-crop.</div>
            </div>
            <label for="galleryPickerInput"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;background:#f5e5df;color:#941919;font-size:12px;font-weight:700;cursor:pointer;">
                <i class="bi bi-images"></i> + Tambah Foto Galeri
            </label>
        </div>

        <input type="file" id="galleryPickerInput" accept="image/jpeg,image/png,image/webp" multiple style="display:none;">
        <input type="file" id="galleryFinalInput" name="gallery[]" multiple style="display:none;">
        <div id="deletedImagesContainer"></div>

        {{-- Daftar foto galeri yang sudah ada (saat edit) + foto baru --}}
        <div id="galleryGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px;margin-top:14px;">
            @if ($product && $product->relationLoaded('images'))
                @foreach ($product->images as $gImg)
                    <div class="existing-gallery-card" data-existing-id="{{ $gImg->id }}"
                         style="position:relative;border-radius:10px;overflow:hidden;border:1px solid #e7d8cc;background:#fff;aspect-ratio:1/1;">
                        <img src="{{ $gImg->image_url }}" alt="Foto Galeri" style="width:100%;height:100%;object-fit:cover;">
                        <button type="button" class="remove-existing-gallery"
                                title="Hapus foto ini"
                                style="position:absolute;top:6px;right:6px;width:26px;height:26px;border:none;border-radius:50%;background:rgba(180,35,35,.9);color:#fff;font-size:12px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                            ✕
                        </button>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

{{-- MODAL CROPPER --}}
<div id="pmCropperModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.7);padding:20px;align-items:center;justify-content:center;">
    <div style="width:100%;max-width:640px;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.3);">
        <div style="padding:16px 20px;border-bottom:1px solid #f0e1d5;display:flex;justify-content:space-between;align-items:center;">
            <strong style="font-size:16px;color:#34241f;">Atur & Crop Foto Produk</strong>
            <button type="button" id="cropCloseBtn" style="border:none;background:none;font-size:20px;cursor:pointer;color:#81716a;">✕</button>
        </div>

        <div style="padding:16px 20px;">
            {{-- Pilihan Rasio & Rotasi --}}
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
                <button type="button" class="crop-ratio-btn" data-ratio="1" style="padding:6px 12px;border-radius:6px;border:1px solid #941919;background:#941919;color:#fff;font-size:12px;font-weight:600;cursor:pointer;">1:1 (Kotak)</button>
                <button type="button" class="crop-ratio-btn" data-ratio="1.3333" style="padding:6px 12px;border-radius:6px;border:1px solid #e7d8cc;background:#fff;color:#34241f;font-size:12px;font-weight:600;cursor:pointer;">4:3</button>
                <button type="button" class="crop-ratio-btn" data-ratio="NaN" style="padding:6px 12px;border-radius:6px;border:1px solid #e7d8cc;background:#fff;color:#34241f;font-size:12px;font-weight:600;cursor:pointer;">Bebas</button>
                <button type="button" id="cropRotateLeft" style="margin-left:auto;padding:6px 10px;border-radius:6px;border:1px solid #e7d8cc;background:#fff;font-size:12px;cursor:pointer;">↺ Putar</button>
                <button type="button" id="cropZoomIn" style="padding:6px 10px;border-radius:6px;border:1px solid #e7d8cc;background:#fff;font-size:12px;cursor:pointer;">+ Zoom</button>
                <button type="button" id="cropZoomOut" style="padding:6px 10px;border-radius:6px;border:1px solid #e7d8cc;background:#fff;font-size:12px;cursor:pointer;">− Zoom</button>
            </div>

            <div style="width:100%;height:340px;background:#1e1e1e;border-radius:10px;overflow:hidden;">
                <img id="cropTargetImage" src="" alt="Crop Area" style="display:block;max-width:100%;">
            </div>
        </div>

        <div style="padding:14px 20px;border-top:1px solid #f0e1d5;display:flex;justify-content:flex-end;gap:10px;">
            <button type="button" id="cropCancelBtn" style="padding:9px 18px;border-radius:8px;border:1px solid #e7d8cc;background:#fff;font-size:13px;font-weight:600;cursor:pointer;">Batal</button>
            <button type="button" id="cropApplyBtn" style="padding:9px 20px;border-radius:8px;border:none;background:#941919;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Terapkan Hasil Crop</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
(function () {
    const modal = document.getElementById('pmCropperModal');
    const targetImg = document.getElementById('cropTargetImage');
    const mainInput = document.getElementById('mainImageInput');
    const mainPreviewImg = document.getElementById('mainPreviewImg');
    const mainPlaceholder = document.getElementById('mainPreviewPlaceholder');
    const reCropMainBtn = document.getElementById('reCropMainBtn');
    const mainInfo = document.getElementById('mainImageInfo');

    const galleryPicker = document.getElementById('galleryPickerInput');
    const galleryFinalInput = document.getElementById('galleryFinalInput');
    const galleryGrid = document.getElementById('galleryGrid');
    const deletedContainer = document.getElementById('deletedImagesContainer');

    let cropper = null;
    let cropMode = 'main'; // 'main' | 'gallery-new' | 'gallery-edit'
    let rawMainDataUrl = null;
    let pendingQueue = [];
    let galleryFiles = []; // { file: File, dataUrl: string, previewUrl: string }
    let editingGalleryIdx = null;

    function openCropper(dataUrl, mode, editIdx = null) {
        cropMode = mode;
        editingGalleryIdx = editIdx;
        targetImg.src = dataUrl;
        modal.style.display = 'flex';

        if (cropper) {
            cropper.destroy();
        }

        cropper = new Cropper(targetImg, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 0.9,
            responsive: true,
        });
    }

    function closeCropper() {
        modal.style.display = 'none';
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    // Rasio tombol
    document.querySelectorAll('.crop-ratio-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.crop-ratio-btn').forEach(b => {
                b.style.background = '#fff';
                b.style.color = '#34241f';
                b.style.borderColor = '#e7d8cc';
            });
            btn.style.background = '#941919';
            btn.style.color = '#fff';
            btn.style.borderColor = '#941919';

            const ratio = parseFloat(btn.dataset.ratio);
            if (cropper) cropper.setAspectRatio(ratio);
        });
    });

    document.getElementById('cropRotateLeft').addEventListener('click', () => cropper && cropper.rotate(-90));
    document.getElementById('cropZoomIn').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('cropZoomOut').addEventListener('click', () => cropper && cropper.zoom(-0.1));

    function cancelCrop() {
        closeCropper();
        if (cropMode === 'gallery-new' && pendingQueue.length > 0) {
            processNextGalleryQueue();
        }
    }

    document.getElementById('cropCancelBtn').addEventListener('click', cancelCrop);
    document.getElementById('cropCloseBtn').addEventListener('click', cancelCrop);

    // Terapkan hasil crop ke Blob -> File
    document.getElementById('cropApplyBtn').addEventListener('click', () => {
        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            maxWidth: 1200,
            maxHeight: 1200,
            imageSmoothingQuality: 'high',
        });

        canvas.toBlob((blob) => {
            if (!blob) return;
            const fileName = 'cropped_' + Date.now() + '.jpg';
            const croppedFile = new File([blob], fileName, { type: 'image/jpeg' });
            const previewUrl = URL.createObjectURL(croppedFile);

            if (cropMode === 'main') {
                const dt = new DataTransfer();
                dt.items.add(croppedFile);
                mainInput.files = dt.files;

                mainPreviewImg.src = previewUrl;
                mainPreviewImg.style.display = 'block';
                if (mainPlaceholder) mainPlaceholder.style.display = 'none';
                reCropMainBtn.style.display = 'inline-flex';
                mainInfo.textContent = 'Foto utama siap disimpan (' + Math.round(croppedFile.size / 1024) + ' KB)';
                closeCropper();
            } else if (cropMode === 'gallery-new') {
                galleryFiles.push({ file: croppedFile, dataUrl: targetImg.src, previewUrl });
                syncGalleryInput();
                renderNewGalleryCards();
                closeCropper();
                processNextGalleryQueue();
            } else if (cropMode === 'gallery-edit' && editingGalleryIdx !== null) {
                galleryFiles[editingGalleryIdx].file = croppedFile;
                galleryFiles[editingGalleryIdx].previewUrl = previewUrl;
                syncGalleryInput();
                renderNewGalleryCards();
                closeCropper();
            }
        }, 'image/jpeg', 0.9);
    });

    // Event Foto Utama
    mainInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            rawMainDataUrl = e.target.result;
            openCropper(rawMainDataUrl, 'main');
        };
        reader.readAsDataURL(file);
    });

    reCropMainBtn.addEventListener('click', () => {
        if (rawMainDataUrl) openCropper(rawMainDataUrl, 'main');
    });

    // Event Multi-Upload Galeri
    galleryPicker.addEventListener('change', function () {
        const files = Array.from(this.files || []);
        this.value = '';
        if (!files.length) return;

        pendingQueue = files;
        processNextGalleryQueue();
    });

    function processNextGalleryQueue() {
        if (pendingQueue.length === 0) return;
        const nextFile = pendingQueue.shift();
        const reader = new FileReader();
        reader.onload = (e) => {
            openCropper(e.target.result, 'gallery-new');
        };
        reader.readAsDataURL(nextFile);
    }

    function syncGalleryInput() {
        const dt = new DataTransfer();
        galleryFiles.forEach(item => dt.items.add(item.file));
        galleryFinalInput.files = dt.files;
    }

    function renderNewGalleryCards() {
        galleryGrid.querySelectorAll('.new-gallery-card').forEach(el => el.remove());

        galleryFiles.forEach((item, idx) => {
            const card = document.createElement('div');
            card.className = 'new-gallery-card';
            card.style.cssText = 'position:relative;border-radius:10px;overflow:hidden;border:2px solid #941919;background:#fff;aspect-ratio:1/1;';
            card.innerHTML = `
                <img src="${item.previewUrl}" alt="Baru" style="width:100%;height:100%;object-fit:cover;">
                <div style="position:absolute;bottom:6px;left:6px;right:6px;display:flex;justify-content:space-between;gap:4px;">
                    <button type="button" data-crop-idx="${idx}" style="padding:3px 7px;border:none;border-radius:5px;background:rgba(0,0,0,.75);color:#fff;font-size:10px;cursor:pointer;">Crop</button>
                    <button type="button" data-del-idx="${idx}" style="padding:3px 7px;border:none;border-radius:5px;background:rgba(180,35,35,.9);color:#fff;font-size:10px;cursor:pointer;">Hapus</button>
                </div>
            `;
            galleryGrid.appendChild(card);
        });
    }

    galleryGrid.addEventListener('click', (e) => {
        const cropBtn = e.target.closest('[data-crop-idx]');
        if (cropBtn) {
            const idx = Number(cropBtn.dataset.cropIdx);
            openCropper(galleryFiles[idx].dataUrl, 'gallery-edit', idx);
            return;
        }

        const delBtn = e.target.closest('[data-del-idx]');
        if (delBtn) {
            const idx = Number(delBtn.dataset.delIdx);
            galleryFiles.splice(idx, 1);
            syncGalleryInput();
            renderNewGalleryCards();
            return;
        }

        const delExistingBtn = e.target.closest('.remove-existing-gallery');
        if (delExistingBtn) {
            const card = delExistingBtn.closest('.existing-gallery-card');
            const id = card.dataset.existingId;
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'delete_images[]';
            hidden.value = id;
            deletedContainer.appendChild(hidden);
            card.remove();
        }
    });
})();
</script>