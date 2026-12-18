<x-admin-layout>
    <div class="p-6 space-y-4 flex flex-col h-full overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between shrink-0">
            <div>
                <h1 class="text-xl font-bold text-red-900 dark:text-white">Tambah Acara Baru</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400">Isi form dibawah ini untuk menambahkan acara baru</p>
            </div>

            <a href="{{ route('events.index') }}"
                class="flex items-center gap-2 px-3.5 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-semibold rounded-lg transition">
                <x-back-arrow-icon class="size-4" />
                Kembali
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
            <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-1">Nama Acara
                            <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Contoh: Upacara Bendera" required
                            class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white">
                        @error('name')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-1">Jadwal <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="schedule" value="{{ old('schedule') }}"
                            placeholder="Contoh: Setiap Senin, 07.00-08.00" required
                            class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white">
                        @error('schedule')
                            <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-1">Deskripsi <span
                            class="text-red-500">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Tulis deskripsi singkat tentang acara ini..."
                        class="w-full text-xs p-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Multi-Image File Input -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-200 mb-1">Galeri Dokumentasi
                        (Bisa lebih dari satu foto)</label>
                    <input type="file" name="photos[]" multiple accept="image/*"
                        class="text-xs text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 dark:file:bg-gray-700 dark:file:text-gray-200 dark:hover:file:bg-gray-500 cursor-pointer">
                    <p class="text-[10px] text-gray-400 mt-1">Format: JPG, PNG, JPEG. Maksimal 2MB per foto.</p>
                    @error('photos')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <button type="reset"
                        class="px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        Batal
                    </button>

                    <button type="submit" class="px-5 py-2 bg-red-900 text-white text-xs font-semibold rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form[enctype="multipart/form-data"]');
            if (!form) return;

            const MAX_TOTAL_TARGET = 3.5 * 1024 * 1024; // Target total aman (~3,5 MB)
            const MAX_SINGLE_TARGET = 1.5 * 1024 * 1024; // Target maks per gambar (~1,5 MB)
            const HARD_LIMIT = 4.0 * 1024 * 1024; // Batas berhenti sebelum menyentuh limit Vercel
            let isCompressed = false;

            const loadImage = (file) => new Promise((resolve, reject) => {
                const objectUrl = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => {
                    URL.revokeObjectURL(objectUrl);
                    resolve(img);
                };
                img.onerror = (err) => {
                    URL.revokeObjectURL(objectUrl);
                    reject(err);
                };
                img.src = objectUrl;
            });

            const compressImage = async (file, targetBytes) => {
                // Lewati file non-gambar, GIF, atau SVG
                if (!file.type.startsWith('image/') || file.type === 'image/gif' || file.type ===
                    'image/svg+xml') {
                    return file;
                }
                // Tidak perlu dikompres jika sudah di bawah target
                if (file.size <= targetBytes) {
                    return file;
                }

                const img = await loadImage(file);
                let maxDim = 1600;
                let quality = 0.8;
                let blob = null;

                for (let attempt = 0; attempt < 6; attempt++) {
                    let {
                        width,
                        height
                    } = img;
                    if (width > maxDim || height > maxDim) {
                        const ratio = Math.min(maxDim / width, maxDim / height);
                        width = Math.round(width * ratio);
                        height = Math.round(height * ratio);
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;

                    const ctx = canvas.getContext('2d');
                    // Isi latar putih agar PNG transparan tidak berubah jadi hitam saat jadi JPEG
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, width, height);
                    ctx.drawImage(img, 0, 0, width, height);

                    blob = await new Promise((resolve) =>
                        canvas.toBlob(resolve, 'image/jpeg', quality)
                    );

                    if (!blob || blob.size <= targetBytes) {
                        break;
                    }

                    if (quality > 0.5) {
                        quality = Number((quality - 0.1).toFixed(2));
                    } else {
                        maxDim = Math.round(maxDim * 0.75);
                    }
                }

                if (!blob || blob.size >= file.size) {
                    return file;
                }

                const baseName = file.name.replace(/\.[^/.]+$/, '');
                return new File([blob], `${baseName}.jpg`, {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });
            };

            form.addEventListener('submit', async (e) => {
                if (isCompressed) return;

                const fileInputs = Array.from(form.querySelectorAll('input[type="file"]'));
                const hasFiles = fileInputs.some((input) => input.files && input.files.length > 0);
                if (!hasFiles) return;

                e.preventDefault();

                const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                const originalText = submitBtn ?
                    (submitBtn.tagName === 'BUTTON' ? submitBtn.innerHTML : submitBtn.value) :
                    '';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    if (submitBtn.tagName === 'BUTTON') submitBtn.textContent = 'Mengompres file...';
                    else submitBtn.value = 'Mengompres file...';
                }

                try {
                    let totalImages = 0;
                    fileInputs.forEach((input) => {
                        Array.from(input.files).forEach((file) => {
                            if (file.type.startsWith('image/') && file.type !==
                                'image/gif' && file.type !== 'image/svg+xml') {
                                totalImages++;
                            }
                        });
                    });

                    // Bagi jatah ukuran otomatis kalau user upload lebih dari 1 foto sekaligus
                    const perImageTarget = totalImages > 0 ?
                        Math.min(MAX_SINGLE_TARGET, Math.floor(MAX_TOTAL_TARGET / totalImages)) :
                        MAX_SINGLE_TARGET;

                    let totalPayloadSize = 0;

                    for (const input of fileInputs) {
                        if (!input.files || input.files.length === 0) continue;

                        const dataTransfer = new DataTransfer();
                        for (const file of Array.from(input.files)) {
                            const processed = await compressImage(file, perImageTarget);
                            totalPayloadSize += processed.size;
                            dataTransfer.items.add(processed);
                        }
                        input.files = dataTransfer.files;
                    }

                    if (totalPayloadSize > HARD_LIMIT) {
                        alert(
                            'Total ukuran file masih di atas 4 MB setelah dikompres. Kurangi jumlah foto yang diunggah sekaligus.');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            if (submitBtn.tagName === 'BUTTON') submitBtn.innerHTML = originalText;
                            else submitBtn.value = originalText;
                        }
                        return;
                    }

                    isCompressed = true;
                    if (submitBtn) {
                        if (submitBtn.tagName === 'BUTTON') submitBtn.textContent = 'Mengunggah...';
                        else submitBtn.value = 'Mengunggah...';
                    }
                    HTMLFormElement.prototype.submit.call(form);
                } catch (err) {
                    console.error('Gagal mengompres gambar:', err);
                    alert(
                        'Gagal memproses gambar. Pastikan file berupa JPG, PNG, atau WebP yang valid.');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        if (submitBtn.tagName === 'BUTTON') submitBtn.innerHTML = originalText;
                        else submitBtn.value = originalText;
                    }
                }
            });
        });
    </script>
</x-admin-layout>
