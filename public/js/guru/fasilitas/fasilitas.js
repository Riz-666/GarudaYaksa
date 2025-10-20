// Fasilitas Guru - Main JS
// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    setupFormHandlers();
    setupModalReset();
});

// ========== PREVIEW FILE (FOTO) ==========
function previewFile(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();
        if (file.type.startsWith('image/')) {
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            }
        }
        reader.readAsDataURL(file);
    }
}

// ========== PREVIEW FASILITAS IN LARGE MODAL ==========
function previewFasilitas(id, filePath, nama) {
    const previewContent = document.getElementById('previewFasilitasContent');
    const previewTitle = document.getElementById('previewFasilitasTitle');
    previewTitle.textContent = nama;

    if (filePath) {
        previewContent.innerHTML = `
            <div class="preview-container">
                <img src="${filePath}" alt="${nama}" class="preview-image">
            </div>
        `;
    } else {
        previewContent.innerHTML = `<div class="no-image-placeholder-large">Gambar Tidak Tersedia</div>`;
    }

    const modal = new bootstrap.Modal(document.getElementById('modalPreviewFasilitas'));
    modal.show();
}

// ========== SETUP FORM HANDLERS ==========
function setupFormHandlers() {
    const formTambah = document.getElementById('formTambahFasilitas');

    if (formTambah) {
        formTambah.addEventListener('submit', handleTambahFasilitas);
    }
}

// ========== HANDLE TAMBAH FASILITAS ==========
function handleTambahFasilitas(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/guru/fasilitas', {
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
            document.getElementById('preview-tambah-fasilitas').innerHTML = '';

            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahFasilitas'));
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

// ========== VIEW FASILITAS DETAIL ==========
function viewFasilitas(id) {
    fetch(`/guru/fasilitas/${id}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailFasilitasContent').innerHTML = html;
            const modal = new bootstrap.Modal(document.getElementById('modalDetailFasilitas'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail fasilitas.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== EDIT FASILITAS ==========
function editFasilitas(id) {
    fetch(`/guru/fasilitas/${id}/edit`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('editFasilitasContent').innerHTML = html;
            const editModal = new bootstrap.Modal(document.getElementById('modalEditFasilitas'));
            editModal.show();

            setTimeout(() => {
                const fotoInputEdit = document.getElementById('fotoInputEdit');
                if (fotoInputEdit) {
                    fotoInputEdit.addEventListener('change', function(event) {
                        previewFile(event, 'preview-edit-fasilitas');
                    });
                }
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

// ========== DELETE FASILITAS ==========
function deleteFasilitas(id, nama) {
    const escapedNama = escapeHtml(nama);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Swal.fire({
        title: 'Hapus Data Fasilitas?',
        html: `Apakah Anda yakin ingin menghapus <strong>"${escapedNama}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/guru/fasilitas/${id}`, {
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
    const form = document.getElementById('formEditFasilitas');
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/guru/fasilitas/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-HTTP-Method-Override': 'PUT',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.message) {
            const editModal = bootstrap.Modal.getInstance(document.getElementById('modalEditFasilitas'));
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

// ========== SETUP MODAL RESET ==========
function setupModalReset() {
    const modalTambah = document.getElementById('modalTambahFasilitas');

    if (modalTambah) {
        modalTambah.addEventListener('hidden.bs.modal', function() {
            const preview = document.getElementById('preview-tambah-fasilitas');
            if (preview) {
                preview.innerHTML = '';
            }
        });
    }
}
