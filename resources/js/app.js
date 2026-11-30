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

const photoInput = document.querySelector('#photo-files');
const photoPreviews = document.querySelector('#photo-previews');

if (photoInput && photoPreviews) {
    photoInput.addEventListener('change', () => {
        photoPreviews.replaceChildren();

        for (const file of Array.from(photoInput.files).slice(0, 20)) {
            if (! file.type.startsWith('image/')) continue;

            const preview = document.createElement('figure');
            const image = document.createElement('img');
            const name = document.createElement('figcaption');

            image.src = URL.createObjectURL(file);
            image.onload = () => URL.revokeObjectURL(image.src);
            image.alt = file.name;
            name.textContent = file.name;
            preview.append(image, name);
            photoPreviews.append(preview);
        }
    });
}

