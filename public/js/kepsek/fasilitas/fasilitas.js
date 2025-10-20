// public/js/kepsek/fasilitas/fasilitas.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Preview File (Foto)
function previewFile(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) { // 5MB
            Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar!',
                text: 'Ukuran file maksimal 5MB',
                confirmButtonColor: '#b10d14'
            });
            event.target.value = '';
            preview.innerHTML = '';
            return;
        }
        const reader = new FileReader();
        if (file.type.startsWith('image/')) {
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            }
        }
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

// Preview Fasilitas in Large Modal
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
    $('#modalPreviewFasilitas').modal('show');
}

// Form Submit Tambah Fasilitas
document.getElementById('formTambahFasilitas')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }

    const formData = new FormData(this);

    fetch('/kepsek/fasilitas', { // Ganti dengan route yang sesuai
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                document.getElementById('formTambahFasilitas').reset();
                document.getElementById('preview-tambah-fasilitas').innerHTML = '';
                $('#modalTambahFasilitas').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => location.reload());
            } else {
                // Handle error dari server (validasi dll)
                console.error('Server response error:', data);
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
            console.error('Fetch error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan jaringan atau server saat menyimpan data.',
                confirmButtonColor: '#b10d14'
            });
        });
});

// View Fasilitas Detail
function viewFasilitas(id) {
    fetch(`/kepsek/fasilitas/${id}`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailFasilitasContent').innerHTML = html;
            $('#modalDetailFasilitas').modal('show');
        })
        .catch(error => {
            console.error('Error fetching fasilitas detail:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail fasilitas.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Edit Fasilitas
function editFasilitas(id) {
    fetch(`/kepsek/fasilitas/${id}/edit`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('editFasilitasContent').innerHTML = html;
            const editModal = new bootstrap.Modal(document.getElementById('modalEditFasilitas'));
            editModal.show();
            // Panggil fungsi preview jika elemen ada
            const fotoInputEdit = document.getElementById('fotoInputEdit');
            if (fotoInputEdit) {
                // Hapus event listener lama jika ada
                fotoInputEdit.removeEventListener('change', function(event) {
                    previewFile(event, 'preview-edit-fasilitas');
                });
                // Tambahkan event listener baru
                fotoInputEdit.addEventListener('change', function(event) {
                    previewFile(event, 'preview-edit-fasilitas');
                });
            }
        })
        .catch(error => {
            console.error('Error fetching edit form:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat form edit.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== HELPER FUNCTION: ESCAPE HTML ==========
function escapeHtml(text) {
    if (!text) return '';

    const map = {
        '&': '&amp;',
        '<': '<',
        '>': '>',
        '"': '&quot;',
        "'": '&#039;'
    };

    return text.replace(/[&<>"']/g, (char) => map[char]);
}

// ========== DELETE FASILITAS (FIXED XSS) ==========
function deleteFasilitas(id, nama) {
    // Escape HTML untuk mencegah XSS
    const escapedNama = escapeHtml(nama);

    console.log('deleteFasilitas called', { id, nama: escapedNama });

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
            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(`/kepsek/fasilitas/${id}`, { // Ganti dengan route yang sesuai
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.message) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            confirmButtonColor: '#b10d14'
                        }).then(() => location.reload());
                    } else {
                        // Handle error dari server
                        console.error('Server response error:', data);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan saat menghapus data.',
                            confirmButtonColor: '#b10d14'
                        });
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan jaringan atau server saat menghapus data.',
                        confirmButtonColor: '#b10d14'
                    });
                });
        }
    });
}

// Submit Edit Form
function submitEditForm(id) {
    const form = document.getElementById('formEditFasilitas');
    if (!form) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Form edit tidak ditemukan.',
            confirmButtonColor: '#b10d14'
        });
        return;
    }

    const formData = new FormData(form);

    fetch(`/kepsek/fasilitas/${id}`, { // Ganti dengan route yang sesuai
            method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
            headers: {
                'X-HTTP-Method-Override': 'PUT',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
             if (!response.ok) throw new Error('HTTP ' + response.status);
             return response.json();
        })
        .then(data => {
            if (data.message) {
                $('#modalEditFasilitas').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => location.reload());
            } else {
                // Handle error dari server (validasi dll)
                console.error('Server response error:', data);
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
                text: 'Terjadi kesalahan jaringan atau server saat menyimpan data.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Reset preview saat modal tambah ditutup
document.addEventListener('DOMContentLoaded', function() {
    console.log('Fasilitas scripts loading...');

    const modalTambahFasilitas = document.getElementById('modalTambahFasilitas');
    if (modalTambahFasilitas) {
        modalTambahFasilitas.addEventListener('hidden.bs.modal', function() {
            document.getElementById('preview-tambah-fasilitas').innerHTML = '';
        });
    }

    console.log('All fasilitas functions loaded successfully');
});
