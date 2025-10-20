// public/js/kepsek/pendaftaran/pendaftaran.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

console.log('Pendaftaran scripts loading...');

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

// ========== VIEW DETAIL ==========
function viewDetail(id) {
    console.log('viewDetail called with id:', id);

    $('#modalDetail').modal('show');

    const url = `/kepsek/pendaftaran/detail/${id}`;
    console.log('Fetching URL:', url);

    document.getElementById('detailContent').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Memuat data...</p>
        </div>
    `;

    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'text/html',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(html => {
        console.log('HTML received successfully');
        document.getElementById('detailContent').innerHTML = html;
    })
    .catch(error => {
        console.error('Error in viewDetail:', error);
        document.getElementById('detailContent').innerHTML = `
            <div class="alert alert-danger m-3">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Gagal memuat detail!</strong><br>
                <small>${error.message}</small>
            </div>
        `;
    });
}

// ========== UPDATE STATUS ==========
function updateStatus(id, status) {
    console.log('updateStatus called', { id, status });

    const statusText = status === 'diproses' ? 'memproses' : 'menerima';

    Swal.fire({
        title: `Konfirmasi ${statusText.charAt(0).toUpperCase() + statusText.slice(1)}`,
        text: `Apakah Anda yakin ingin ${statusText} pendaftaran ini?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = `/kepsek/pendaftaran/update-status/${id}`;
            console.log('Update URL:', url);

            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => {
                console.log('Update response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Update response data:', data);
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
                        text: data.message || 'Terjadi kesalahan saat mengupdate status.',
                        confirmButtonColor: '#b10d14'
                    });
                }
            })
            .catch(error => {
                console.error('Error in updateStatus:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan jaringan atau server saat mengupdate status.',
                    confirmButtonColor: '#b10d14'
                });
            });
        }
    });
}

// ========== DELETE PENDAFTARAN (FIXED XSS) ==========
function deletePendaftaran(id) {
    const button = event.target.closest('button');

    // Ambil nama dari data attribute, jika tidak ada ambil dari card-title
    let nama = button?.dataset.nama;

    if (!nama || nama.trim() === '') {
        const card = button.closest('.pendaftaran-card');
        const titleElement = card?.querySelector('.card-title');
        nama = titleElement?.textContent || 'pendaftaran';
    }

    const escapedNama = escapeHtml(nama.trim());

    console.log('deletePendaftaran called', { id, nama: escapedNama });

    Swal.fire({
        title: 'Hapus Pendaftaran?',
        html: `Apakah Anda yakin ingin menghapus pendaftaran <strong>"${escapedNama}"</strong>?<br><small class="text-muted">Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = `/kepsek/pendaftaran/hapus/${id}`;
            console.log('Delete URL:', url);

            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Delete response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Delete response data:', data);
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
                        text: data.message || 'Terjadi kesalahan saat menghapus pendaftaran.',
                        confirmButtonColor: '#b10d14'
                    });
                }
            })
            .catch(error => {
                console.error('Error in deletePendaftaran:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan jaringan atau server saat menghapus pendaftaran.',
                    confirmButtonColor: '#b10d14'
                });
            });
        }
    });
}

// ========== EDIT STATUS ==========
function editStatus(id) {
    console.log('editStatus called with id:', id);

    const url = `/kepsek/pendaftaran/status/${id}`;
    console.log('Get status URL:', url);

    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('Get status response:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Status data received:', data);
        document.getElementById('edit_pendaftaran_id').value = id;
        document.getElementById('edit_status').value = data.status;
        $('#modalEditStatus').modal('show');
    })
    .catch(error => {
        console.error('Error in editStatus:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Tidak dapat memuat data pendaftaran.',
            confirmButtonColor: '#b10d14'
        });
    });
}

// ========== DOM READY ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Ready - Initializing...');

    // Initialize Popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Form Edit Status Submit
    const formEdit = document.getElementById('formEditStatus');
    if (formEdit) {
        formEdit.addEventListener('submit', function(e) {
            e.preventDefault();

            const id = document.getElementById('edit_pendaftaran_id').value;
            const status = document.getElementById('edit_status').value;

            console.log('Form submit', { id, status });

            const url = `/kepsek/pendaftaran/update-status/${id}`;

            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                console.log('Edit form response:', data);
                if (data.message) {
                    $('#modalEditStatus').modal('hide');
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
                        text: data.message || 'Terjadi kesalahan saat mengupdate status.',
                        confirmButtonColor: '#b10d14'
                    });
                }
            })
            .catch(error => {
                console.error('Error in form submit:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan jaringan atau server saat mengupdate status.',
                    confirmButtonColor: '#b10d14'
                });
            });
        });
    }

    console.log('All pendaftaran functions loaded successfully');
});
