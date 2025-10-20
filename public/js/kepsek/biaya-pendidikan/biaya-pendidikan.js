// public/js/kepsek/biaya-pendidikan/biaya-pendidikan.js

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

$(document).ready(function() {
    console.log('Biaya Pendidikan scripts loading...');

    $('#tabelBiaya').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        pageLength: 10,
        order: [[4, 'desc']], // Urutkan berdasarkan kolom ke-5 (indeks 4) secara descending (tanggal)
        columnDefs: [{
            orderable: false,
            targets: [0, 5] // Kolom No dan Aksi tidak bisa di-sort
        }]
    });
});

// Tambah Biaya
document.getElementById('formTambahBiaya')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }

    const formData = new FormData(this);

    fetch('/kepsek/biaya-pendidikan', { // Ganti dengan route yang sesuai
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
                $('#modalTambahBiaya').modal('hide');
                this.reset();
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
        .catch(err => {
            console.error('Fetch error:', err);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan jaringan atau server saat menyimpan data.',
                confirmButtonColor: '#b10d14'
            });
        });
});

// Edit Biaya
function editBiaya(id) {
    fetch(`/kepsek/biaya-pendidikan/${id}/edit`) // Ganti dengan route yang sesuai
        .then(r => r.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_program').value = data.program;
            document.getElementById('edit_jenis_biaya').value = data.jenis_biaya;
            document.getElementById('edit_nominal').value = data.nominal;
            $('#modalEditBiaya').modal('show');
        })
        .catch(error => {
            console.error('Error fetching edit data:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat data biaya untuk diedit.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Submit Edit
document.getElementById('formEditBiaya')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }

    const id = document.getElementById('edit_id').value;
    const formData = new FormData(this);

    fetch(`/kepsek/biaya-pendidikan/${id}`, { // Ganti dengan route yang sesuai
            method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
            headers: {
                'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                'X-HTTP-Method-Override': 'PUT', // Header alternatif jika POST dengan _method
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.message) {
                $('#modalEditBiaya').modal('hide');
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
        .catch(err => {
            console.error('Fetch error:', err);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan jaringan atau server saat menyimpan data.',
                confirmButtonColor: '#b10d14'
            });
        });
});

// Hapus Biaya (FIXED XSS)
function deleteBiaya(id, label) {
    // Escape HTML untuk mencegah XSS
    const escapedLabel = escapeHtml(label);

    console.log('deleteBiaya called', { id, label: escapedLabel });

    Swal.fire({
        title: 'Hapus Biaya?',
        html: `Yakin hapus <strong>${escapedLabel}</strong>?<br><small>Data akan dipindahkan ke tempat sampah.</small>`,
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

            fetch(`/kepsek/biaya-pendidikan/${id}`, { // Ganti dengan route yang sesuai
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

console.log('All biaya-pendidikan functions loaded successfully');
