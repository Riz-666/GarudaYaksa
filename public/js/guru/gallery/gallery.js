// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    setupGalleryPreview();
    setupFormHandlers();
});

// ========== GALLERY PREVIEW - EVENT DELEGATION ==========
function setupGalleryPreview() {
    const galleryGrid = document.querySelector('.gallery-grid');

    if (galleryGrid) {
        galleryGrid.addEventListener('click', function(e) {
            const card = e.target.closest('.gallery-card.preview-trigger');

            if (card && !e.target.closest('.gallery-card-footer')) {
                const id = card.dataset.id;
                const tipe = card.dataset.tipe;
                const filePath = card.dataset.filepath;
                const judul = card.dataset.judul;

                previewMedia(id, tipe, filePath, judul);
            }
        });
    }
}

// ========== UPDATE FILE INPUT BASED ON TIPE ==========
function updateFileInput() {
    const tipe = document.getElementById('tipeMedia').value;
    const fileInput = document.getElementById('fileInput');
    const fileHint = document.getElementById('fileHint');

    if (tipe === 'foto') {
        fileInput.accept = 'image/*';
        fileHint.textContent = 'Format: JPG, PNG, JPEG. Maksimal 5MB. Rekomendasi: 1200x800px';
    } else if (tipe === 'video') {
        fileInput.accept = 'video/*';
        fileHint.textContent = 'Format: MP4, AVI, MOV. Maksimal 50MB';
    } else {
        fileInput.accept = 'image/*,video/*';
        fileHint.textContent = 'Pilih tipe terlebih dahulu';
    }

    fileInput.value = '';
    document.getElementById('preview-tambah').innerHTML = '';
}

// ========== PREVIEW FILE (FOTO ATAU VIDEO) ==========
function previewFile(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();

        if (file.type.startsWith('image/')) {
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            }
        } else if (file.type.startsWith('video/')) {
            reader.onload = function(e) {
                preview.innerHTML = `
                    <video controls>
                        <source src="${e.target.result}" type="${file.type}">
                        Browser Anda tidak mendukung video.
                    </video>
                `;
            }
        }

        reader.readAsDataURL(file);
    }
}

// ========== PREVIEW MEDIA IN LARGE MODAL ==========
function previewMedia(id, tipe, filePath, judul) {
    const previewContent = document.getElementById('previewMediaContent');
    const previewTitle = document.getElementById('previewTitle');
    previewTitle.textContent = judul;

    if (tipe === 'foto') {
        previewContent.innerHTML = `
            <div class="preview-container">
                <img src="${filePath}" alt="${judul}" class="preview-image">
            </div>
        `;
    } else {
        previewContent.innerHTML = `
            <div class="preview-container">
                <video controls class="preview-video">
                    <source src="${filePath}" type="video/mp4">
                    Browser Anda tidak mendukung video.
                </video>
            </div>
        `;
    }

    const modal = new bootstrap.Modal(document.getElementById('modalPreviewMedia'));
    modal.show();
}

// ========== SETUP FORM HANDLERS ==========
function setupFormHandlers() {
    const formTambah = document.getElementById('formTambahGallery');

    if (formTambah) {
        formTambah.addEventListener('submit', handleTambahGallery);
    }
}

// ========== HANDLE TAMBAH GALLERY ==========
function handleTambahGallery(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/guru/gallery', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.message) {
            form.reset();
            document.getElementById('preview-tambah').innerHTML = '';
            document.getElementById('fileHint').textContent = 'Pilih tipe terlebih dahulu';
            document.getElementById('fileInput').accept = 'image/*,video/*';

            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahGallery'));
            if (modal) modal.hide();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonColor: '#b10d14'
            }).then(() => location.reload());
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan saat menyimpan data.',
            confirmButtonColor: '#b10d14'
        });
    });
}

// ========== VIEW GALLERY DETAIL ==========
function viewGallery(id) {
    fetch(`/guru/gallery/${id}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailGalleryContent').innerHTML = html;
            const modal = new bootstrap.Modal(document.getElementById('modalDetailGallery'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail galeri.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== EDIT GALLERY ==========
function editGallery(id) {
    fetch(`/guru/gallery/${id}/edit`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('editGalleryContent').innerHTML = html;

            const editModal = new bootstrap.Modal(document.getElementById('modalEditGallery'));
            editModal.show();

            setTimeout(() => {
                setupEditFormHandlers(id);
            }, 100);
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat form edit.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== SETUP EDIT FORM HANDLERS ==========
function setupEditFormHandlers(id) {
    const tipeMediaEdit = document.getElementById('tipeMediaEdit');
    const fileInputEdit = document.getElementById('fileInputEdit');

    if (tipeMediaEdit) {
        tipeMediaEdit.addEventListener('change', updateFileInputEdit);
    }

    if (fileInputEdit) {
        fileInputEdit.addEventListener('change', function(event) {
            previewFile(event, 'preview-edit');
        });
    }
}

// ========== UPDATE FILE INPUT EDIT ==========
function updateFileInputEdit() {
    const tipe = document.getElementById('tipeMediaEdit').value;
    const fileInput = document.getElementById('fileInputEdit');
    const fileHint = document.getElementById('fileHintEdit');

    if (tipe === 'foto') {
        fileInput.accept = 'image/*';
        fileHint.textContent = 'Format: JPG, PNG, JPEG. Maksimal 5MB. Kosongkan jika tidak ingin mengganti.';
    } else if (tipe === 'video') {
        fileInput.accept = 'video/*';
        fileHint.textContent = 'Format: MP4, AVI, MOV. Maksimal 50MB. Kosongkan jika tidak ingin mengganti.';
    }
}

// ========== ESCAPE HTML - XSS PROTECTION ==========
function escapeHtml(text) {
    if (!text) return '';

    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };

    return text.replace(/[&<>"']/g, (char) => map[char]);
}

// ========== DELETE GALLERY ==========
function deleteGallery(id) {
    const button = event.target.closest('button');
    const judul = button?.dataset.judul || 'item';
    const escapedJudul = escapeHtml(judul);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Swal.fire({
        title: 'Hapus Data Galeri?',
        html: `Apakah Anda yakin ingin menghapus <strong>"${escapedJudul}"</strong>?<br><small class="text-muted">Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/guru/gallery/${id}/delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => location.reload());
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus data.',
                    confirmButtonColor: '#b10d14'
                });
            });
        }
    });
}

// ========== SUBMIT EDIT FORM ==========
function submitEditForm(id) {
    const form = document.getElementById('formEditGallery');
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const filteredFormData = new FormData();
    filteredFormData.append('_token', csrfToken);
    filteredFormData.append('_method', 'PUT');

    for (const [key, value] of formData.entries()) {
        if (key !== 'status') {
            filteredFormData.append(key, value);
        }
    }

    fetch(`/guru/gallery/${id}`, {
        method: 'POST',
        headers: {
            'X-HTTP-Method-Override': 'PUT',
            'Accept': 'application/json'
        },
        body: filteredFormData
    })
    .then(response => response.json())
    .then(data => {
        if (data.message) {
            const editModal = bootstrap.Modal.getInstance(document.getElementById('modalEditGallery'));
            if (editModal) editModal.hide();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonColor: '#b10d14'
            }).then(() => location.reload());
        } else {
            let errorMessage = 'Terjadi kesalahan saat menyimpan data.';
            if (data.errors) {
                errorMessage = Object.values(data.errors).flat().join('<br>');
            }

            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: errorMessage,
                confirmButtonColor: '#b10d14'
            });
        }
    })
    .catch(error => {
        console.error('Fetch Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan jaringan saat menyimpan data.',
            confirmButtonColor: '#b10d14'
        });
    });
}
