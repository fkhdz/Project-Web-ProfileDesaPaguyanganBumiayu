'use strict';

const navButton = document.querySelector('.nav-toggle');
const navigation = document.getElementById('navigasi');
if (navButton && navigation) {
    const setMenu = (open) => {
        navButton.setAttribute('aria-expanded', String(open));
        navigation.hidden = !open;
    };

    navButton.hidden = false;
    setMenu(false);
    navButton.addEventListener('click', () => setMenu(navButton.getAttribute('aria-expanded') !== 'true'));
    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navButton.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            navButton.focus();
        }
    });
}

const share = document.querySelector('[data-share]');
if (share) {
    const message = document.querySelector('[data-share-message]');
    share.hidden = false;
    share.addEventListener('click', async () => {
        try {
            if (navigator.share) {
                await navigator.share({ title: document.title, url: location.href });
                return;
            }
            if (navigator.clipboard) {
                await navigator.clipboard.writeText(location.href);
                message.textContent = 'Tautan wisata disalin.';
                return;
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
        }
        message.textContent = 'Salin tautan dari bilah alamat atau dari teks ini: ' + location.href;
    });
}

const photoInput = document.getElementById('photo');
if (photoInput) {
    const preview = document.querySelector('[data-photo-preview]');
    const errorMessage = document.querySelector('[data-photo-error]');
    const previewImage = preview.querySelector('img');
    let objectUrl;

    photoInput.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        previewImage.removeAttribute('src');
        preview.hidden = true;
        errorMessage.hidden = true;
        photoInput.setCustomValidity('');
        const photo = photoInput.files[0];
        if (!photo) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(photo.type) || photo.size > 2 * 1024 * 1024) {
            const error = 'Gunakan foto JPEG, PNG, atau WebP berukuran maksimal 2 MB.';
            photoInput.setCustomValidity(error);
            errorMessage.textContent = error;
            errorMessage.hidden = false;
            return;
        }
        objectUrl = URL.createObjectURL(photo);
        previewImage.src = objectUrl;
        preview.hidden = false;
    });
}

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
