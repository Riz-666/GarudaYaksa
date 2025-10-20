// Program Unggulan Guru - Main JS
// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    setupFormHandlers();
});

// ========== PREVIEW FILE ==========
function previewFile(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];

    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

// ========== SETUP FORM HANDLERS ==========
function setupFormHandlers() {
    const formTambah = document.getElementById('formTambahProgram');

    if (formTambah) {
        formTambah.addEventListener('submit', handleTambahProgram);
    }
}

// ========== HANDLE TAMBAH PROGRAM ==========
function handleTambahProgram(e) {
    e.preventDefault();

    const form = this;
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/guru/program-unggulan', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahProgram'));
        if (modal) modal.hide();

        form.reset();
        document.getElementById('preview-tambah-program').innerHTML = '';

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
            text: 'Terjadi kesalahan.',
            confirmButtonColor: '#b10d14'
        });
    });
}

// ========== VIEW PROGRAM DETAIL ==========
function viewProgram(id) {
    fetch(`/guru/program-unggulan/${id}`)
        .then(r => r.text())
        .then(html => {
            document.getElementById('detailProgramContent').innerHTML = html;
            const modal = new bootstrap.Modal(document.getElementById('modalDetailProgram'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail program.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== EDIT PROGRAM ==========
function editProgram(id) {
    fetch(`/guru/program-unggulan/${id}/edit`)
        .then(r => r.text())
        .then(html => {
            document.getElementById('editProgramContent').innerHTML = html;
            const modal = new bootstrap.Modal(document.getElementById('modalEditProgram'));
            modal.show();

            setTimeout(() => {
                const fileInputEdit = document.getElementById('fileInputEdit');
                if (fileInputEdit) {
                    fileInputEdit.addEventListener('change', e => previewFile(e, 'preview-edit'));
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

// ========== DELETE PROGRAM ==========
function deleteProgram(id, judul) {
    const escapedJudul = escapeHtml(judul);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Swal.fire({
        title: 'Hapus Program?',
        html: `Yakin hapus <strong>${escapedJudul}</strong>?<br><small>Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(`/guru/program-unggulan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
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
                    text: 'Terjadi kesalahan saat menghapus.',
                    confirmButtonColor: '#b10d14'
                });
            });
        }
    });
}

// ========== SUBMIT EDIT FORM ==========
function submitEditForm(id) {
    const form = document.getElementById('formEditProgram');
    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/guru/program-unggulan/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-HTTP-Method-Override': 'PUT',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.message) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalEditProgram'));
            if (modal) modal.hide();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonColor: '#b10d14'
            }).then(() => location.reload());
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan.',
                confirmButtonColor: '#b10d14'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan.',
            confirmButtonColor: '#b10d14'
        });
    });
}

// ========== PREVIEW MEDIA ==========
function previewMedia(id, tipe, filePath, judul) {
    const previewContent = document.getElementById('previewMediaContent');
    const previewTitle = document.getElementById('previewTitle');
    previewTitle.textContent = judul;
    previewContent.innerHTML = `
        <div class="preview-container">
            <img src="${filePath}" alt="${judul}" class="preview-image">
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('modalPreviewMedia'));
    modal.show();
}
