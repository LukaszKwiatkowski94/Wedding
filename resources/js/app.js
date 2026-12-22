const menuToggle = document.querySelector('.menu-toggle');
const menuLinks = document.querySelector('#site-nav-links');

if (menuToggle && menuLinks) {
    menuToggle.addEventListener('click', () => {
        const isOpen = menuLinks.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', isOpen ? 'Zamknij menu' : 'Otwórz menu');
    });

    const closeMenu = ({ restoreFocus = false } = {}) => {
        menuLinks.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Otwórz menu');
        if (restoreFocus) menuToggle.focus();
    };

    menuLinks.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => closeMenu());
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuLinks.classList.contains('is-open')) {
            closeMenu({ restoreFocus: true });
        }
    });

    document.addEventListener('click', (event) => {
        if (menuLinks.classList.contains('is-open') && !menuToggle.contains(event.target) && !menuLinks.contains(event.target)) {
            closeMenu();
        }
    });
}

const cmsMenuToggle = document.querySelector('.cms-menu-toggle');
const cmsSidebar = document.querySelector('.cms-sidebar');
const cmsBackdrop = document.querySelector('.cms-backdrop');

if (cmsMenuToggle && cmsSidebar && cmsBackdrop) {
    const closeCmsMenu = ({ restoreFocus = false } = {}) => {
        cmsSidebar.classList.remove('is-open');
        cmsBackdrop.classList.remove('is-open');
        cmsMenuToggle.setAttribute('aria-expanded', 'false');
        if (restoreFocus) cmsMenuToggle.focus();
    };

    cmsMenuToggle.addEventListener('click', () => {
        const isOpen = cmsSidebar.classList.toggle('is-open');
        cmsBackdrop.classList.toggle('is-open', isOpen);
        cmsMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    cmsBackdrop.addEventListener('click', () => closeCmsMenu());

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && cmsSidebar.classList.contains('is-open')) {
            closeCmsMenu({ restoreFocus: true });
        }
    });
}

const photoInput = document.querySelector('#photo-files');
const photoPreviews = document.querySelector('#photo-previews');
const photoForm = photoInput?.closest('form');
const photoUploadStatus = document.querySelector('#photo-upload-status');

const videoExtensions = new Set(['mp4', 'mov', 'webm']);
const imageExtensions = new Set(['jpg', 'jpeg', 'png', 'webp']);

function photoFileKind(file) {
    const extension = file.name.split('.').pop()?.toLowerCase() ?? '';
    if (file.type.startsWith('video/') || videoExtensions.has(extension)) return 'video';
    if (file.type.startsWith('image/') || imageExtensions.has(extension)) return 'image';
    return null;
}

if (photoInput && photoPreviews) {
    photoInput.addEventListener('change', () => {
        photoPreviews.querySelectorAll('img, video').forEach((media) => {
            if (media.src.startsWith('blob:')) URL.revokeObjectURL(media.src);
        });
        photoPreviews.replaceChildren();

        for (const file of Array.from(photoInput.files).slice(0, 20)) {
            const kind = photoFileKind(file);
            if (!kind) continue;

            const preview = document.createElement('figure');
            const name = document.createElement('figcaption');
            const mediaUrl = URL.createObjectURL(file);

            if (kind === 'video') {
                const video = document.createElement('video');
                video.src = mediaUrl;
                video.controls = true;
                video.preload = 'metadata';
                preview.append(video, name);
            } else {
                const image = document.createElement('img');
                image.src = mediaUrl;
                image.onload = () => URL.revokeObjectURL(mediaUrl);
                image.alt = file.name;
                preview.append(image, name);
            }

            name.textContent = `${file.name} · ${(file.size / 1048576).toFixed(1)} MB`;
            photoPreviews.append(preview);
        }
    });

    window.addEventListener('pagehide', () => {
        photoPreviews.querySelectorAll('img, video').forEach((media) => {
            if (media.src.startsWith('blob:')) URL.revokeObjectURL(media.src);
        });
    });
}

if (photoForm && photoInput && photoUploadStatus) {
    photoForm.addEventListener('submit', (event) => {
        const files = Array.from(photoInput.files ?? []);
        const totalBytes = files.reduce((total, file) => total + file.size, 0);
        const hasUnsupportedFile = files.some((file) => !photoFileKind(file));
        const tooLargeFile = files.find((file) => {
            const kind = photoFileKind(file);
            const limit = kind === 'video' ? 250 : 10;
            return file.size > limit * 1024 * 1024;
        });

        let error = '';
        if (files.length > 20) error = 'Możesz przesłać maksymalnie 20 plików naraz.';
        else if (hasUnsupportedFile) error = 'Wybierz zdjęcia JPG, PNG, WebP albo filmy MP4, MOV lub WebM.';
        else if (tooLargeFile) error = `${tooLargeFile.name} przekracza limit ${photoFileKind(tooLargeFile) === 'video' ? '250 MB' : '10 MB'}.`;
        else if (totalBytes > 500 * 1024 * 1024) error = 'Łączny rozmiar plików nie może przekraczać 500 MB.';

        if (error) {
            event.preventDefault();
            photoUploadStatus.textContent = error;
            photoUploadStatus.classList.add('is-error');
            photoUploadStatus.hidden = false;
            photoInput.focus();
            return;
        }

    });
}

const publicForms = document.querySelectorAll('.song-form, .photo-form');

function responseMessage(payload, status) {
    if (status === 419) return 'Sesja formularza wygasła. Odśwież stronę i spróbuj ponownie.';
    if (status === 429) return 'Wysłano zbyt wiele prób. Poczekaj chwilę i spróbuj ponownie.';
    if (status === 503) return payload?.message ?? 'Strona wesela nie jest jeszcze skonfigurowana.';
    if (status >= 500) return payload?.message ?? 'Wystąpił nieoczekiwany błąd serwera. Spróbuj ponownie.';
    return payload?.message ?? 'Nie udało się wysłać formularza. Spróbuj ponownie.';
}

function clearFieldErrors(form) {
    form.querySelectorAll('.field-error').forEach((error) => error.remove());
    form.querySelectorAll('[aria-invalid="true"]').forEach((field) => {
        field.removeAttribute('aria-invalid');
        field.removeAttribute('aria-describedby');
    });

    const summary = form.querySelector('.song-error-summary');
    if (summary) summary.hidden = true;
}

function showFieldErrors(form, errors) {
    clearFieldErrors(form);

    const summary = form.querySelector('.song-error-summary');
    if (summary) summary.hidden = false;

    Object.entries(errors ?? {}).forEach(([name, messages]) => {
        const field = form.elements.namedItem(name);
        if (!field) return;

        const error = document.createElement('span');
        error.className = 'field-error';
        error.id = `${field.id}-error`;
        error.textContent = Array.isArray(messages) ? messages[0] : String(messages);
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', error.id);
        field.insertAdjacentElement('afterend', error);
    });
}

function showNotice(form, message) {
    let notice = form.parentElement.querySelector(':scope > .song-notice, :scope > .photo-notice');

    if (!notice) {
        notice = document.createElement('p');
        notice.className = form.classList.contains('photo-form') ? 'photo-notice' : 'song-notice';
        notice.setAttribute('role', 'status');
        form.parentElement.insertBefore(notice, form);
    }

    notice.textContent = message;
    notice.hidden = false;
}

publicForms.forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (form.classList.contains('photo-form') && photoUploadStatus?.classList.contains('is-error')) return;

        clearFieldErrors(form);

        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Wysyłanie…';
        }

        if (form.classList.contains('photo-form') && photoUploadStatus) {
            photoUploadStatus.textContent = 'Wysyłanie zdjęć i filmów. Przy dużych plikach może to chwilę potrwać — nie zamykaj tej strony.';
            photoUploadStatus.classList.remove('is-error');
            photoUploadStatus.hidden = false;
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const payload = await response.json().catch(() => null);

            if (!response.ok) {
                if (response.status === 422 && payload?.errors) {
                    if (form.classList.contains('photo-form') && photoUploadStatus) {
                        const message = payload.errors.photos?.[0]
                            ?? payload.errors['photos.0']?.[0]
                            ?? payload.errors['photos.*']?.[0]
                            ?? payload.message
                            ?? 'Sprawdź zaznaczone pliki i spróbuj ponownie.';
                        photoUploadStatus.textContent = message;
                        photoUploadStatus.classList.add('is-error');
                        photoUploadStatus.hidden = false;
                    } else {
                        showFieldErrors(form, payload.errors);
                    }
                } else {
                    const message = responseMessage(payload, response.status);
                    if (form.classList.contains('photo-form') && photoUploadStatus) {
                        photoUploadStatus.textContent = message;
                        photoUploadStatus.classList.add('is-error');
                        photoUploadStatus.hidden = false;
                    } else {
                        let status = form.parentElement.querySelector(':scope > .song-notice');
                        if (!status) {
                            status = document.createElement('p');
                            status.className = 'song-notice';
                            status.setAttribute('role', 'alert');
                            form.parentElement.insertBefore(status, form);
                        }
                        status.textContent = message;
                        status.hidden = false;
                    }
                }
                return;
            }

            showNotice(form, payload?.message ?? 'Dziękujemy! Formularz został wysłany.');
            form.reset();

            if (form.classList.contains('photo-form')) {
                photoPreviews?.replaceChildren();
                photoInput?.dispatchEvent(new Event('change'));
                if (photoUploadStatus) {
                    photoUploadStatus.textContent = payload?.message ?? 'Przesłano pliki.';
                    photoUploadStatus.classList.remove('is-error');
                    photoUploadStatus.hidden = false;
                }
            }
        } catch (_error) {
            const message = 'Nie udało się połączyć z serwerem. Sprawdź połączenie i spróbuj ponownie.';
            if (form.classList.contains('photo-form') && photoUploadStatus) {
                photoUploadStatus.textContent = message;
                photoUploadStatus.classList.add('is-error');
                photoUploadStatus.hidden = false;
            } else {
                showNotice(form, message);
            }
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
        }
    });
});

