const MAX_UPLOAD_BYTES = 3 * 1024 * 1024;
const MAX_IMAGE_DIMENSION = 1600;

function loadImage(file) {
    return new Promise((resolve, reject) => {
        const image = new Image();
        const objectUrl = URL.createObjectURL(file);

        image.onload = () => {
            URL.revokeObjectURL(objectUrl);
            resolve(image);
        };
        image.onerror = () => {
            URL.revokeObjectURL(objectUrl);
            reject(new Error(`Foto "${file.name}" tidak dapat dibaca oleh browser.`));
        };

        image.src = objectUrl;
    });
}

function canvasToJpeg(canvas, quality) {
    return new Promise((resolve, reject) => {
        canvas.toBlob((blob) => {
            if (blob) {
                resolve(blob);
            } else {
                reject(new Error('Browser gagal memproses salah satu foto.'));
            }
        }, 'image/jpeg', quality);
    });
}

async function compressImage(file, maxBytes) {
    const image = await loadImage(file);
    if (
        file.size <= maxBytes &&
        image.width <= MAX_IMAGE_DIMENSION &&
        image.height <= MAX_IMAGE_DIMENSION
    ) {
        return file;
    }

    const scale = Math.min(1, MAX_IMAGE_DIMENSION / Math.max(image.width, image.height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1, Math.round(image.width * scale));
    canvas.height = Math.max(1, Math.round(image.height * scale));

    const context = canvas.getContext('2d');
    if (!context) {
        throw new Error('Browser tidak mendukung pemrosesan foto.');
    }

    context.fillStyle = '#fff';
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.drawImage(image, 0, 0, canvas.width, canvas.height);

    let quality = 0.82;
    let blob = await canvasToJpeg(canvas, quality);

    while (blob.size > maxBytes && quality > 0.42) {
        quality -= 0.1;
        blob = await canvasToJpeg(canvas, quality);
    }

    while (blob.size > maxBytes && Math.max(canvas.width, canvas.height) > 320) {
        canvas.width = Math.max(1, Math.round(canvas.width * 0.8));
        canvas.height = Math.max(1, Math.round(canvas.height * 0.8));
        context.fillStyle = '#fff';
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.drawImage(image, 0, 0, canvas.width, canvas.height);
        quality = 0.72;
        blob = await canvasToJpeg(canvas, quality);
    }

    if (blob.size > maxBytes) {
        throw new Error(`Foto "${file.name}" masih terlalu besar setelah dikompres. Coba pilih lebih sedikit foto.`);
    }

    const filename = `${file.name.replace(/\.[^.]+$/, '')}.jpg`;
    return new File([blob], filename, { type: 'image/jpeg', lastModified: file.lastModified });
}

document.querySelectorAll('form[data-compress-image-upload]').forEach((form) => {
    const photosInput = form.querySelector('input[name="photos[]"]');
    const status = form.querySelector('[data-image-compression-status]');

    if (!photosInput || !status) {
        return;
    }

    let prepared = false;
    let processing = false;

    form.addEventListener('submit', async (event) => {
        if (prepared || photosInput.files.length === 0) {
            return;
        }

        event.preventDefault();
        if (processing) {
            return;
        }

        processing = true;
        const submitButton = event.submitter;
        const originalButtonText = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Memproses foto...';
        }
        status.hidden = false;
        status.classList.remove('text-red-600');
        status.textContent = 'Mengompres foto agar proses unggah tidak melebihi batas server...';

        try {
            const photos = Array.from(photosInput.files);
            const logo = form.querySelector('input[name="logo"]')?.files[0];
            const availableBytes = MAX_UPLOAD_BYTES - (logo?.size ?? 0);
            const maxBytesPerPhoto = Math.floor(availableBytes / photos.length);
            const compressedPhotos = [];

            for (const [index, photo] of photos.entries()) {
                status.textContent = `Mengompres foto ${index + 1} dari ${photos.length}...`;
                compressedPhotos.push(await compressImage(photo, maxBytesPerPhoto));
            }

            const totalBytes = compressedPhotos.reduce((total, photo) => total + photo.size, logo?.size ?? 0);
            if (totalBytes > MAX_UPLOAD_BYTES) {
                throw new Error('Ukuran total foto masih melebihi batas. Coba pilih lebih sedikit foto.');
            }

            const dataTransfer = new DataTransfer();
            compressedPhotos.forEach((photo) => dataTransfer.items.add(photo));
            photosInput.files = dataTransfer.files;
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
            prepared = true;
            status.textContent = 'Foto siap diunggah.';
            form.requestSubmit(submitButton ?? undefined);
        } catch (error) {
            status.classList.add('text-red-600');
            status.textContent = error instanceof Error ? error.message : 'Foto gagal dikompres. Coba pilih foto lain.';
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
            processing = false;
        }
    });
});
