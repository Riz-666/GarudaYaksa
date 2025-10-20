// public/js/kepsek/gallery/gallery.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Event delegation untuk preview media - SOLUSI YANG AMAN
document.addEventListener('DOMContentLoaded', function() {
    console.log('Gallery scripts loading...');

    const galleryGrid = document.querySelector('.gallery-grid');

    if (galleryGrid) {
        galleryGrid.addEventListener('click', function(e) {
            const card = e.target.closest('.gallery-card.preview-trigger');

            // Pastikan tidak mengklik tombol action
            if (card && !e.target.closest('.gallery-card-footer')) {
                const id = card.dataset.id;
                const tipe = card.dataset.tipe;
                const filePath = card.dataset.filepath;
                const judul = card.dataset.judul;

                previewMedia(id, tipe, filePath, judul);
            }
        });
    }
});

// Update file input based on tipe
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

// Preview File (Foto atau Video)
function previewFile(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];
    if (file) {
        if (file.size > 50 * 1024 * 1024) { // 50MB untuk video, 5MB untuk foto dihandle di hint
             Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar!',
                text: `Ukuran file ${file.type.startsWith('video/') ? 'video' : 'gambar'} maksimal ${file.type.startsWith('video/') ? '50MB' : '5MB'}`,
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
    } else {
        preview.innerHTML = '';
    }
}

// Preview Media in Large Modal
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
    $('#modalPreviewMedia').modal('show');
}

// --- Tambahkan fungsi toggleDeskripsiTambah di sini ---
function toggleDeskripsiTambah() {
    const kategoriSelect = document.querySelector('#modalTambahGallery select[name="kategori"]');
    const deskripsiContainer = document.getElementById('deskripsiContainerTambah');

    if (kategoriSelect && deskripsiContainer) {
        if (kategoriSelect.value === 'fasilitas') {
            deskripsiContainer.style.display = 'block'; // Tampilkan
        } else {
            deskripsiContainer.style.display = 'none'; // Sembunyikan
        }
    }
}

// --- /Tambahkan fungsi toggleDeskripsiTambah di sini ---

// Form Submit Tambah Gallery
document.getElementById('formTambahGallery')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }

    const formData = new FormData(this);

    fetch('/kepsek/gallery', { // Ganti dengan route yang sesuai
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
                // Tambahkan ini untuk mereset form dan preview
                document.getElementById('formTambahGallery').reset();
                document.getElementById('preview-tambah').innerHTML = ''; // Kosongkan preview
                document.getElementById('fileHint').textContent =
                    'Pilih tipe terlebih dahulu'; // Reset hint file
                document.getElementById('fileInput').accept =
                    'image/*,video/*'; // Reset accept attribute
                // --- Tambahkan ini untuk menyembunyikan deskripsi setelah submit ---
                const deskripsiContainer = document.getElementById('deskripsiContainerTambah');
                if (deskripsiContainer) {
                    deskripsiContainer.style.display = 'none';
                }
                // --- /Tambahkan ini untuk menyembunyikan deskripsi setelah submit ---
                $('#modalTambahGallery').modal('hide');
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

// View Gallery Detail
function viewGallery(id) {
    fetch(`/kepsek/gallery/${id}`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailGalleryContent').innerHTML = html;
            $('#modalDetailGallery').modal('show');
        })
        .catch(error => {
            console.error('Error fetching gallery detail:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail galeri.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Edit Gallery
function editGallery(id) {
    fetch(`/kepsek/gallery/${id}/edit`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('editGalleryContent').innerHTML = html;
            const editModal = new bootstrap.Modal(document.getElementById('modalEditGallery'));
            editModal.show();
            // --- Pindahkan logika event listener ke sini ---
            const statusSelect = document.getElementById('statusSelect');
            const catatanContainer = document.getElementById('catatanContainer');

            // Fungsi untuk toggle catatan container
            function toggleCatatanContainer() {
                const selectedStatus = statusSelect.value;
                if (selectedStatus === 'revisi' || selectedStatus === 'ditolak') {
                    catatanContainer.style.display = 'block';
                    // Isi nilai default jika kosong
                    const catatanTextarea = catatanContainer.querySelector('textarea[name="deskripsi"]');
                    if (catatanTextarea && !catatanTextarea.value.trim()) {
                        const initialDeskripsi = catatanContainer.getAttribute('data-initial-deskripsi');
                        catatanTextarea.value = catatanTextarea.value || initialDeskripsi;
                    }
                } else {
                    catatanContainer.style.display = 'none';
                }
            }
            // Pastikan elemen ditemukan sebelum menambahkan event listener
            if (statusSelect && catatanContainer) {
                statusSelect.removeEventListener('change', toggleCatatanContainer); // Hapus listener lama jika ada
                statusSelect.addEventListener('change', toggleCatatanContainer);
                // Inisialisasi awal setelah konten dimuat
                toggleCatatanContainer();
            }
            // Juga panggil updateFileInputEdit jika elemen ada
            const tipeMediaEdit = document.getElementById('tipeMediaEdit');
            const fileInputEdit = document.getElementById('fileInputEdit');
            if (tipeMediaEdit) {
                tipeMediaEdit.removeEventListener('change', updateFileInputEdit); // Hapus lama
                tipeMediaEdit.addEventListener('change', updateFileInputEdit);
            }
            if (fileInputEdit) {
                fileInputEdit.removeEventListener('change', function(event) {
                    previewFile(event, 'preview-edit');
                }); // Hapus lama
                fileInputEdit.addEventListener('change', function(event) {
                    previewFile(event, 'preview-edit');
                });
            }
            // -------------------------------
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

// Update file input edit based on tipe
function updateFileInputEdit() {
    const tipe = document.getElementById('tipeMediaEdit').value;
    const fileInput = document.getElementById('fileInputEdit');
    const fileHint = document.getElementById('fileHintEdit');
    if (tipe === 'foto') {
        fileInput.accept = 'image/*';
        fileHint.textContent = 'Format: JPG, PNG, JPEG. Maksimal 5MB.';
    } else if (tipe === 'video') {
        fileInput.accept = 'video/*';
        fileHint.textContent = 'Format: MP4, AVI, MOV. Maksimal 50MB.';
    } else {
        fileInput.accept = 'image/*,video/*';
        fileHint.textContent = 'Pilih tipe terlebih dahulu';
    }
    // Jangan reset value fileInputEdit di sini jika tidak ingin mengosongkan input saat ganti tipe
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

// Delete Gallery (KEPSEK)
function deleteGallery(id) {
    const button = event.target.closest('button');
    // Ambil judul dari button, jika tidak ada ambil dari card title sebagai fallback
    let judul = button?.dataset.judul;

    if (!judul || judul.trim() === '') {
        const card = button.closest('.gallery-card');
        const titleElement = card?.querySelector('.gallery-title');
        judul = titleElement?.textContent || 'item';
    }

    const escapedJudul = escapeHtml(judul.trim());

    console.log('deleteGallery called', { id, judul: escapedJudul });

    Swal.fire({
        title: 'Hapus Data Galeri?',
        html: `Apakah Anda yakin ingin menghapus <strong>"${escapedJudul}"</strong>?<br><small class="text-muted">Data akan dihapus permanen.</small>`,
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

            fetch(`/kepsek/gallery/${id}/delete`, { // Ganti dengan route yang sesuai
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

// Submit Edit Form - Diperbarui untuk menyaring data
function submitEditForm(id) {
    console.log('submitEditForm called with id:', id);

    const form = document.getElementById('formEditGallery');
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

    // Buat FormData baru untuk menyaring data
    const filteredFormData = new FormData();
    // Selalu sertakan CSRF token dan method override
    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }
    filteredFormData.append('_token', token);
    filteredFormData.append('_method', 'PUT');

    // Cek apakah user adalah kepsek dan bukan pemilik galeri ini
    const isKepsekBukanPemilik = form.getAttribute('data-kepsek-bukan-pemilik') === 'true';

    if (isKepsekBukanPemilik) {
        // Hanya kirim status dan deskripsi (catatan)
        filteredFormData.append('status', formData.get('status'));
        filteredFormData.append('deskripsi', formData.get('deskripsi'));
    } else {
        // Kirim semua field jika pemilik atau kepsek pemilik
        for (const [key, value] of formData.entries()) {
            filteredFormData.append(key, value);
        }
    }

    fetch(`/kepsek/gallery/${id}`, { // Ganti dengan route yang sesuai
            method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
            headers: {
                'X-HTTP-Method-Override': 'PUT', // Header alternatif jika POST dengan _method
                'Accept': 'application/json'
            },
            body: filteredFormData
        })
        .then(response => {
             if (!response.ok) throw new Error('HTTP ' + response.status);
             return response.json();
        })
        .then(data => {
            if (data.message) {
                $('#modalEditGallery').modal('hide');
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

console.log('All gallery functions loaded successfully');
