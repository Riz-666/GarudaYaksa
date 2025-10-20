/**
 * File Upload Module - Handle file uploads with preview
 */

const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB

export function setupFileUpload(inputName, previewId, boxId) {
    const input = document.querySelector(`#${boxId} input[type="file"]`);
    const preview = document.getElementById(previewId);
    const box = document.getElementById(boxId);
    const removeBtn = preview.querySelector('.btn-remove-file');

    if (!input || !preview || !box) return;

    input.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            handleFileUpload(file, input, preview, box);
        }
    });

    removeBtn.addEventListener('click', () => {
        input.value = '';
        preview.classList.remove('show');
        box.classList.remove('has-file');
    });
}

/**
 * Handle File Upload Logic
 */
function handleFileUpload(file, input, preview, box) {
    // Check file size
    if (file.size > MAX_FILE_SIZE) {
        Swal.fire({
            icon: 'error',
            title: 'File Terlalu Besar',
            text: 'Ukuran file maksimal 2MB',
            confirmButtonColor: '#b10d14'
        });
        input.value = '';
        return;
    }

    // Show preview
    const reader = new FileReader();
    reader.onload = (e) => {
        const img = preview.querySelector('img');
        if (file.type.includes('image')) {
            img.src = e.target.result;
            img.style.display = 'block';
        } else {
            img.style.display = 'none';
        }
        preview.querySelector('.file-name').textContent = file.name;
        preview.querySelector('.file-size').textContent = formatFileSize(file.size);
        preview.classList.add('show');
        box.classList.add('has-file');
    };
    reader.readAsDataURL(file);
}

/**
 * Format File Size
 */
export function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}
