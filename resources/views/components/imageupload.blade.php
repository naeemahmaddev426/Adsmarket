@props(['adImages' => []])

<div class="post-ad-photo-section">
    <h4 class="choose">UPLOAD UP TO 20 PHOTOS</h4>

    <div class="post-ad-photo-dropzone" id="postAdImageDropzone">
        <input
            type="file"
            id="postAdImageInput"
            name="image_path[]"
            accept=".jpg,.jpeg,.png,.gif,.svg,.jfif,.webp"
            multiple
            class="post-ad-file-input"
            aria-describedby="postAdImageStatus"
        >
        <label for="postAdImageInput" class="post-ad-photo-trigger">
            <span class="post-ad-photo-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
            <span class="post-ad-photo-copy">
                <strong>Drop photos here or browse</strong>
                <small>JPG, PNG, WEBP, GIF or SVG &middot; Up to 20 photos</small>
            </span>
            <span class="post-ad-photo-browse"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Choose photos</span>
        </label>
    </div>

    <div class="post-ad-image-previews" id="postAdImagePreviews" aria-live="polite">
        @foreach($adImages as $adImage)
            <div class="image-wrapper" data-index="{{ $loop->index + 1 }}">
                <img
                    src="{{ Storage::url($adImage->image_path) }}"
                    alt="{{ $adImage->original_name }}"
                    style="width: 100px; height: 100px; object-fit: cover;"
                >
                <span class="delete-icon" data-id="{{ $adImage->id }}" role="button" tabindex="0" aria-label="Remove {{ $adImage->original_name }}">&times;</span>
                @if($loop->first)
                    <div class="cover-banner">Cover image</div>
                @endif
            </div>
        @endforeach
    </div>

    <p class="post-ad-image-status" id="postAdImageStatus" aria-live="polite">
        No photos selected yet. Your first photo will be the cover image.
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('postAdImageInput');
    const dropzone = document.getElementById('postAdImageDropzone');
    const previewList = document.getElementById('postAdImagePreviews');
    const status = document.getElementById('postAdImageStatus');
    const maxPhotos = 20;

    if (!input || !dropzone || !previewList || !status) {
        return;
    }

    let selectedFiles = Array.from(input.files);
    let previewUrls = [];

    function renderPreviews() {
        previewUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });
        previewUrls = [];
        previewList.querySelectorAll('.post-ad-image-card').forEach(function (card) {
            card.remove();
        });

        const fileTransfer = new DataTransfer();
        selectedFiles.forEach(function (file, index) {
            fileTransfer.items.add(file);

            const card = document.createElement('div');
            card.className = 'post-ad-image-card';

            const imageFrame = document.createElement('div');
            imageFrame.className = 'post-ad-image-frame';

            const image = document.createElement('img');
            const previewUrl = URL.createObjectURL(file);
            previewUrls.push(previewUrl);
            image.src = previewUrl;
            image.alt = file.name;
            imageFrame.appendChild(image);

            if (index === 0) {
                const cover = document.createElement('span');
                cover.className = 'post-ad-image-cover';
                cover.textContent = 'Cover';
                imageFrame.appendChild(cover);
            }

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'post-ad-image-remove';
            removeButton.setAttribute('aria-label', 'Remove ' + file.name);
            removeButton.title = 'Remove photo';
            removeButton.innerHTML = '<i class="bi bi-x-lg" aria-hidden="true"></i>';
            removeButton.addEventListener('click', function () {
                selectedFiles.splice(index, 1);
                renderPreviews();
            });
            imageFrame.appendChild(removeButton);

            const fileName = document.createElement('span');
            fileName.className = 'post-ad-image-name';
            fileName.textContent = file.name;

            card.appendChild(imageFrame);
            card.appendChild(fileName);
            previewList.appendChild(card);
        });

        input.files = fileTransfer.files;
        if (selectedFiles.length === 0) {
            status.textContent = 'No photos selected yet. Your first photo will be the cover image.';
        } else {
            status.textContent = selectedFiles.length + ' of ' + maxPhotos + ' photos selected. Your first photo will be the cover image.';
        }
        status.classList.remove('is-error');
    }

    function addFiles(files) {
        const incomingFiles = Array.from(files);
        const imageFiles = incomingFiles.filter(function (file) {
            return !file.type || file.type.startsWith('image/');
        });
        const rejectedCount = incomingFiles.length - imageFiles.length;
        const combinedFiles = selectedFiles.concat(imageFiles);
        const exceedsLimit = combinedFiles.length > maxPhotos;

        selectedFiles = combinedFiles.slice(0, maxPhotos);
        renderPreviews();

        if (rejectedCount > 0) {
            status.textContent = 'Only image files can be selected.';
            status.classList.add('is-error');
        } else if (exceedsLimit) {
            status.textContent = 'You can upload up to ' + maxPhotos + ' photos. Extra files were not added.';
            status.classList.add('is-error');
        }
    }

    input.addEventListener('change', function () {
        addFiles(input.files);
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');
        });
    });

    dropzone.addEventListener('drop', function (event) {
        addFiles(event.dataTransfer.files);
    });

    window.addEventListener('beforeunload', function () {
        previewUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });
    });
});
</script>
