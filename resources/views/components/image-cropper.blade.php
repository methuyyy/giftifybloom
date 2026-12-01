{{--
    Komponen crop foto produk (rasio 1:1).
    Menyediakan window.GiftifyCropper.crop(file, index, total) -> Promise<File|null>.
    Hasil crop selalu 1000 x 1000 px agar rasio & resolusi foto produk seragam.
--}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous"/>

<div id="cropModal" class="admin-modal-overlay hidden items-center justify-center bg-black/50 p-4 overflow-y-auto" style="display:none;">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden my-auto">
        <div class="px-5 py-4 border-b border-[#f0e8ff]">
            <h3 class="text-sm font-bold text-gray-800">Sesuaikan Foto (1:1)</h3>
            <p class="text-xs text-[#a18bb5] mt-0.5">Geser & zoom agar produk pas di dalam kotak. Hasil otomatis kotak 1000 × 1000 px.</p>
        </div>

        <div class="p-5">
            <div class="relative w-full bg-[#faf5ff] rounded-xl overflow-hidden" style="height:min(60vh,360px);">
                <img id="cropImage" src="" alt="" style="max-width:100%;display:block;"/>

                {{-- Kontrol zoom (ramah sentuh) --}}
                <div class="absolute left-1/2 -translate-x-1/2 bottom-3 flex items-center gap-1.5 bg-white/90 backdrop-blur rounded-full shadow-lg ring-1 ring-black/5 px-1.5 py-1.5">
                    <button type="button" id="cropZoomOut" aria-label="Perkecil"
                            class="w-10 h-10 flex items-center justify-center rounded-full text-[#7c3aed] bg-[#f5f0ff] hover:bg-[#ede9fe] active:scale-95 transition-all">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                    </button>
                    <button type="button" id="cropZoomIn" aria-label="Perbesar"
                            class="w-10 h-10 flex items-center justify-center rounded-full text-[#7c3aed] bg-[#f5f0ff] hover:bg-[#ede9fe] active:scale-95 transition-all">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                    </button>
                    <button type="button" id="cropReset" aria-label="Kembalikan"
                            class="w-10 h-10 flex items-center justify-center rounded-full text-[#7c3aed] bg-[#f5f0ff] hover:bg-[#ede9fe] active:scale-95 transition-all">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356m-.005 4.992a8.25 8.25 0 10-2.09 8.53"/></svg>
                    </button>
                </div>
            </div>

            <p class="text-[11px] text-[#a18bb5] mt-2 text-center">
                Cubit layar untuk zoom, atau gunakan tombol <span class="font-bold">−</span> / <span class="font-bold">+</span>. Geser gambar untuk mengatur posisi.
            </p>
        </div>

        <div class="px-5 py-4 border-t border-[#f0e8ff] flex items-center justify-between gap-3">
            <span id="cropProgress" class="text-xs text-[#a18bb5]"></span>
            <div class="flex gap-2">
                <button type="button" id="cropSkip"
                        class="px-4 py-2 text-sm font-semibold rounded-xl bg-[#f5f0ff] text-[#7c3aed] hover:bg-[#ede9fe] transition-colors">
                    Lewati
                </button>
                <button type="button" id="cropConfirm"
                        class="px-4 py-2 text-sm font-bold rounded-xl bg-[#8b5cf6] text-white hover:bg-[#7c3aed] transition-colors">
                    Gunakan Foto
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js" crossorigin="anonymous"></script>
<script>
(function () {
    const TARGET = 1000;
    const modal      = document.getElementById('cropModal');
    const imgEl      = document.getElementById('cropImage');
    const btnConfirm = document.getElementById('cropConfirm');
    const btnSkip    = document.getElementById('cropSkip');
    const progressEl = document.getElementById('cropProgress');

    let cropper  = null;
    let resolveFn = null;
    let objectUrl = null;

    function open(file, index, total) {
        return new Promise(function (resolve) {
            resolveFn = resolve;

            if (progressEl) {
                progressEl.textContent = total > 1 ? ('Foto ' + (index + 1) + ' dari ' + total) : '';
            }

            if (objectUrl) { URL.revokeObjectURL(objectUrl); }
            objectUrl = URL.createObjectURL(file);
            imgEl.src = objectUrl;

            modal.classList.remove('hidden');
            modal.style.display = 'flex';

            imgEl.onload = function () {
                if (cropper) { cropper.destroy(); }
                cropper = new Cropper(imgEl, {
                    aspectRatio: 1,
                    viewMode: 1,
                    autoCropArea: 1,
                    background: false,
                    responsive: true,
                });
            };
        });
    }

    function close(result) {
        if (cropper) { cropper.destroy(); cropper = null; }
        modal.style.display = 'none';
        modal.classList.add('hidden');

        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        imgEl.removeAttribute('src');

        const fn = resolveFn;
        resolveFn = null;
        if (fn) { fn(result); }
    }

    btnConfirm.addEventListener('click', function () {
        if (!cropper) { close(null); return; }

        const canvas = cropper.getCroppedCanvas({
            width: TARGET,
            height: TARGET,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: 'transparent',
        });

        canvas.toBlob(function (blob) {
            if (!blob) { close(null); return; }
            const mimeType = blob.type === 'image/webp' ? 'image/webp' : 'image/png';
            const extension = mimeType === 'image/webp' ? 'webp' : 'png';
            const name = 'produk-' + Date.now() + '-' + Math.floor(Math.random() * 1000) + '.' + extension;
            close(new File([blob], name, { type: mimeType }));
        }, 'image/webp', 0.92);
    });

    btnSkip.addEventListener('click', function () { close(null); });

    // Kontrol zoom
    document.getElementById('cropZoomIn').addEventListener('click', function () {
        if (cropper) { cropper.zoom(0.1); }
    });
    document.getElementById('cropZoomOut').addEventListener('click', function () {
        if (cropper) { cropper.zoom(-0.1); }
    });
    document.getElementById('cropReset').addEventListener('click', function () {
        if (cropper) { cropper.reset(); }
    });

    window.GiftifyCropper = { crop: open, target: TARGET };
})();
</script>
