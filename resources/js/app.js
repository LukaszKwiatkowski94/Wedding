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

