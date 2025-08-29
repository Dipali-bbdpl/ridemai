"use strict";

document.addEventListener('DOMContentLoaded', function () {
    function previewFirstImageInBox(input) {
        const uploadFileWrapper = input.closest('.upload-file');
        const previewContainer = uploadFileWrapper.querySelector('.upload-file__img2');

        // STEP 1: Store the <h6> title into a data attribute on first load
        if (!uploadFileWrapper.dataset.titleStored) {
            const originalTitle = uploadFileWrapper.querySelector('.upload-box h6')?.textContent?.trim() || '';
            uploadFileWrapper.setAttribute('data-title', originalTitle);
            uploadFileWrapper.setAttribute('data-title-stored', 'true');
        }

        // STEP 2: Always get title from data-title
        const existingTitle = uploadFileWrapper.getAttribute('data-title') || '';

        if (input.files && input.files.length > 0) {
            const file = input.files[0];
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                previewContainer.innerHTML = ''; // Clear old icon + text

                const wrapper = document.createElement('div');
                wrapper.style.display = 'flex';
                wrapper.style.flexDirection = 'column';
                wrapper.style.alignItems = 'center';

               const img = document.createElement('img');
img.src = e.target.result;
img.alt = 'Preview';
img.style.width = '180px';       // ✅ Uniform width
img.style.height = '180px';      // ✅ Uniform height
img.style.objectFit = 'cover';   // ✅ Makes it look cleanly cropped
img.style.borderRadius = '12px';
img.classList.add('shadow-sm');


                const title = document.createElement('p');
                title.textContent = existingTitle;
                title.className = 'text-muted text-center mt-2 fs-12 text-capitalize';

                wrapper.appendChild(img);
                wrapper.appendChild(title);
                previewContainer.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        }
    }

    document.querySelectorAll('.upload-file__input2').forEach(input => {
        input.addEventListener('change', function () {
            previewFirstImageInBox(this);
        });
    });
});