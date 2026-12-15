document.addEventListener('DOMContentLoaded', () => {
    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.querySelector('[data-image-preview]');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files && imageInput.files[0];
            if (!file) return;

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.remove('d-none');
        });
    }
});
