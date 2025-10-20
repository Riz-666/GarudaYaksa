// public/js/kepsek/testimoni/testimoni.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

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

// Approve Testimoni
function approveTestimoni(id) {
    Swal.fire({
        title: 'Setujui Testimoni?',
        text: 'Testimoni ini akan ditampilkan di halaman publik.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(`/kepsek/testimoni/${id}/approve`, { // Ganti dengan route yang sesuai
                    method: 'POST',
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
                            text: data.message || 'Terjadi kesalahan saat menyetujui testimoni.',
                            confirmButtonColor: '#b10d14'
                        });
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan jaringan atau server saat menyetujui testimoni.',
                        confirmButtonColor: '#b10d14'
                    });
                });
        }
    });
}

// Toggle Featured
function toggleFeatured(id, isFeatured) {
    const action = isFeatured ? 'jadikan unggulan' : 'hapus dari unggulan';
    const title = isFeatured ? 'Jadikan Unggulan?' : 'Hapus dari Unggulan?';

    Swal.fire({
        title: title,
        text: `Testimoni ini akan ${action}.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f7931b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-star"></i> Ya!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(`/kepsek/testimoni/${id}/toggle-featured`, { // Ganti dengan route yang sesuai
                    method: 'POST',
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
                            text: data.message || 'Terjadi kesalahan saat mengubah status unggulan.',
                            confirmButtonColor: '#b10d14'
                        });
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan jaringan atau server saat mengubah status unggulan.',
                        confirmButtonColor: '#b10d14'
                    });
                });
        }
    });
}

// View Detail
function viewDetail(id) {
    fetch(`/kepsek/testimoni/${id}`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailTestimoniContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetailTestimoni')).show();
        })
        .catch(error => {
            console.error('Error fetching testimoni detail:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak dapat memuat detail testimoni.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Delete Testimoni (FIXED XSS)
function deleteTestimoni(id, nama) {
    // Escape HTML untuk mencegah XSS
    const escapedNama = escapeHtml(nama);

    console.log('deleteTestimoni called', { id, nama: escapedNama });

    Swal.fire({
        title: 'Hapus Testimoni?',
        html: `Apakah Anda yakin ingin menghapus testimoni dari <strong>"${escapedNama}"</strong>?<br><small class="text-muted">Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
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

            fetch(`/kepsek/testimoni/${id}`, { // Ganti dengan route yang sesuai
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
                            text: data.message || 'Terjadi kesalahan saat menghapus testimoni.',
                            confirmButtonColor: '#b10d14'
                        });
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan jaringan atau server saat menghapus testimoni.',
                        confirmButtonColor: '#b10d14'
                    });
                });
        }
    });
}

console.log('All testimoni functions loaded successfully');
