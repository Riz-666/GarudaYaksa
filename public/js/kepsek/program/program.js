// public/js/kepsek/program-unggulan/program-unggulan.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

function previewFile(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];
    if (file && file.type.startsWith('image/')) {
        if (file.size > 2 * 1024 * 1024) { // 2MB
            Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar!',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#b10d14'
            });
            event.target.value = '';
            preview.innerHTML = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

document.getElementById('formTambahProgram')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }

    const formData = new FormData(this);

    fetch('/kepsek/program-unggulan', { // Ganti dengan route yang sesuai
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.message) {
                $('#modalTambahProgram').modal('hide');
                document.getElementById('formTambahProgram').reset();
                document.getElementById('preview-tambah-program').innerHTML = '';
                Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#b10d14'
                    })
                    .then(() => location.reload());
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

function viewProgram(id) {
    fetch(`/kepsek/program-unggulan/${id}`) // Ganti dengan route yang sesuai
        .then(r => r.text())
        .then(html => {
            document.getElementById('detailProgramContent').innerHTML = html;
            $('#modalDetailProgram').modal('show');
        })
        .catch(error => {
            console.error('Error fetching program detail:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail program.',
                confirmButtonColor: '#b10d14'
            });
        });
}

function editProgram(id) {
    fetch(`/kepsek/program-unggulan/${id}/edit`) // Ganti dengan route yang sesuai
        .then(r => r.text())
        .then(html => {
            document.getElementById('editProgramContent').innerHTML = html;
            $('#modalEditProgram').modal('show');
            document.getElementById('fileInputEdit')?.addEventListener('change', e => previewFile(e,
                'preview-edit'));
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

// ========== DELETE PROGRAM (FIXED XSS) ==========
function deleteProgram(id, judul) {
    // Escape HTML untuk mencegah XSS
    const escapedJudul = escapeHtml(judul);

    console.log('deleteProgram called', { id, judul: escapedJudul });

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
            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(`/kepsek/program-unggulan/${id}`, { // Ganti dengan route yang sesuai
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.message) {
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#b10d14'
                            })
                            .then(() => location.reload());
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

function submitEditForm(id) {
    const form = document.getElementById('formEditProgram');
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

    fetch(`/kepsek/program-unggulan/${id}`, { // Ganti dengan route yang sesuai
            method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
            headers: {
                'X-HTTP-Method-Override': 'PUT',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.message) {
                $('#modalEditProgram').modal('hide');
                Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#b10d14'
                    })
                    .then(() => location.reload());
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
}

function previewMedia(id, tipe, filePath, judul) {
    const previewContent = document.getElementById('previewMediaContent');
    const previewTitle = document.getElementById('previewTitle');
    previewTitle.textContent = judul;
    previewContent.innerHTML = `
        <div class="preview-container">
            <img src="${filePath}" alt="${judul}" class="preview-image">
        </div>`;
    $('#modalPreviewMedia').modal('show');
}

console.log('All program-unggulan functions loaded successfully');
