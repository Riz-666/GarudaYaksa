// public/js/kepsek/pengguna/pengguna.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// ========== ESCAPE HTML (Helper untuk XSS Prevention) ==========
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

let table;

$(document).ready(function() {
    // Initialize DataTable
    table = $('#tabelPengguna').DataTable({
        responsive: {
            details: {
                type: 'column',
                target: 'tr'
            }
        },
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' // Hapus spasi di akhir
        },
        pageLength: 10,
        order: [[8, 'desc']], // Urutkan berdasarkan kolom ke-9 (indeks 8) secara descending
        columnDefs: [
            {
                orderable: false,
                targets: [0, 8] // Kolom No dan Aksi tidak bisa di-sort
            },
            {
                responsivePriority: 1,
                targets: 1 // Nama - Prioritas tertinggi
            },
            {
                responsivePriority: 2,
                targets: 3 // Role - Prioritas kedua
            },
            {
                responsivePriority: 3,
                targets: 8 // Aksi - Prioritas ketiga
            },
            {
                responsivePriority: 10001, // Gunakan angka tinggi untuk 'hide' terakhir
                targets: 0 // No - Prioritas terendah
            }
        ]
    });
});

// Fungsi untuk merefresh tabel (bisa digunakan jika diperlukan)
function refreshTable() {
    location.reload();
}

// Toggle Password Visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');

    if (field && icon) {
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
}

// Password Strength Checker untuk Form Tambah
document.addEventListener('DOMContentLoaded', function() {
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('password_confirmation');

    // Cek Strength Password Baru
    if (passwordField) {
        passwordField.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            let strength = 0;

            // Check length
            const reqLength = document.getElementById('req-length');
            if (password.length >= 8) {
                strength += 25;
                reqLength.classList.add('valid');
                reqLength.querySelector('i').classList.remove('far', 'fa-circle');
                reqLength.querySelector('i').classList.add('fas', 'fa-check-circle');
            } else {
                reqLength.classList.remove('valid');
                reqLength.querySelector('i').classList.remove('fas', 'fa-check-circle');
                reqLength.querySelector('i').classList.add('far', 'fa-circle');
            }

            // Check uppercase
            const reqUppercase = document.getElementById('req-uppercase');
            if (/[A-Z]/.test(password)) {
                strength += 25;
                reqUppercase.classList.add('valid');
                reqUppercase.querySelector('i').classList.remove('far', 'fa-circle');
                reqUppercase.querySelector('i').classList.add('fas', 'fa-check-circle');
            } else {
                reqUppercase.classList.remove('valid');
                reqUppercase.querySelector('i').classList.remove('fas', 'fa-check-circle');
                reqUppercase.querySelector('i').classList.add('far', 'fa-circle');
            }

            // Check lowercase
            const reqLowercase = document.getElementById('req-lowercase');
            if (/[a-z]/.test(password)) {
                strength += 25;
                reqLowercase.classList.add('valid');
                reqLowercase.querySelector('i').classList.remove('far', 'fa-circle');
                reqLowercase.querySelector('i').classList.add('fas', 'fa-check-circle');
            } else {
                reqLowercase.classList.remove('valid');
                reqLowercase.querySelector('i').classList.remove('fas', 'fa-check-circle');
                reqLowercase.querySelector('i').classList.add('far', 'fa-circle');
            }

            // Check number
            const reqNumber = document.getElementById('req-number');
            if (/[0-9]/.test(password)) {
                strength += 25;
                reqNumber.classList.add('valid');
                reqNumber.querySelector('i').classList.remove('far', 'fa-circle');
                reqNumber.querySelector('i').classList.add('fas', 'fa-check-circle');
            } else {
                reqNumber.classList.remove('valid');
                reqNumber.querySelector('i').classList.remove('fas', 'fa-check-circle');
                reqNumber.querySelector('i').classList.add('far', 'fa-circle');
            }

            // Update strength bar
            if (strengthBar && strengthText) {
                strengthBar.className = 'password-strength-fill';
                strengthText.className = 'password-strength-text';

                if (strength <= 25) {
                    strengthBar.classList.add('weak');
                    strengthText.classList.add('weak');
                    strengthText.textContent = 'Password Lemah';
                } else if (strength <= 75) {
                    strengthBar.classList.add('medium');
                    strengthText.classList.add('medium');
                    strengthText.textContent = 'Password Sedang';
                } else {
                    strengthBar.classList.add('strong');
                    strengthText.classList.add('strong');
                    strengthText.textContent = 'Password Kuat';
                }
            }
        });
    }

    // Cek Konfirmasi Password Tambah
    if (confirmField) {
        confirmField.addEventListener('input', function() {
            const password = document.getElementById('password');
            const confirmation = this.value;
            const matchText = document.getElementById('passwordMatch');

            if (password && matchText) {
                if (confirmation && password.value !== confirmation) {
                    matchText.style.display = 'block';
                    this.classList.add('is-invalid');
                } else {
                    matchText.style.display = 'none';
                    this.classList.remove('is-invalid');
                }
            }
        });
    }
});

// Form Submit Tambah User (Menggunakan Fetch API)
document.getElementById('formTambahUser')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const token = getCsrfToken();
    if (!token) {
        console.error('CSRF token tidak ditemukan.');
        return;
    }

    const formData = new FormData(this);

    fetch('/kepsek/pengguna', { // Ganti dengan route yang sesuai
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                $('#modalTambahUser').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => {
                    location.reload();
                });
            } else {
                // Handle error response dari server (validasi dll)
                console.error('Error dari server:', data);
                 Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message || 'Terjadi kesalahan saat menambahkan pengguna.',
                    confirmButtonColor: '#b10d14'
                });
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan jaringan atau server saat menambahkan pengguna.',
                confirmButtonColor: '#b10d14'
            });
        });
});

// View User Detail
function viewUser(id) {
    fetch(`/kepsek/pengguna/${id}`, { // Ganti dengan route yang sesuai
            headers: {
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailUserContent').innerHTML = html;
            $('#modalDetailUser').modal('show');
        })
        .catch(error => {
            console.error('Error fetching user detail:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak dapat memuat detail pengguna.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Edit User
function editUser(id) {
    fetch(`/kepsek/pengguna/${id}/edit`, { // Ganti dengan route yang sesuai
            headers: {
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById('editUserContent').innerHTML = html;
            $('#modalEditUser').modal('show');

            // Reinitialize edit password strength checker after content is loaded
            setTimeout(initEditPasswordChecker, 100);
        })
        .catch(error => {
            console.error('Error fetching edit form:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak dapat memuat form edit.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// Initialize Edit Password Checker
function initEditPasswordChecker() {
    const editPassword = document.getElementById('edit_password');
    const editConfirm = document.getElementById('edit_password_confirmation');

    // Cek Strength Password Edit
    if (editPassword) {
        editPassword.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('editStrengthBar');
            const strengthText = document.getElementById('editStrengthText');

            if (!password) { // Jika kosong, hapus indikator strength
                if (strengthBar && strengthText) {
                    strengthBar.className = 'password-strength-fill';
                    strengthText.textContent = '';
                }
                return;
            }

            let strength = 0;

            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;

            if (strengthBar && strengthText) {
                strengthBar.className = 'password-strength-fill';
                strengthText.className = 'password-strength-text';

                if (strength <= 25) {
                    strengthBar.classList.add('weak');
                    strengthText.classList.add('weak');
                    strengthText.textContent = 'Password Lemah';
                } else if (strength <= 75) {
                    strengthBar.classList.add('medium');
                    strengthText.classList.add('medium');
                    strengthText.textContent = 'Password Sedang';
                } else {
                    strengthBar.classList.add('strong');
                    strengthText.classList.add('strong');
                    strengthText.textContent = 'Password Kuat';
                }
            }
        });
    }

    // Cek Konfirmasi Password Edit
    if (editConfirm) {
        editConfirm.addEventListener('input', function() {
            const password = document.getElementById('edit_password');
            const confirmation = this.value;
            const matchText = document.getElementById('editPasswordMatch');

            if (password && matchText) {
                if (confirmation && password.value !== confirmation) {
                    matchText.style.display = 'block';
                    this.classList.add('is-invalid');
                } else {
                    matchText.style.display = 'none';
                    this.classList.remove('is-invalid');
                }
            }
        });
    }

    // Form submit for edit
    const editForm = document.getElementById('formEditUser');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            const userId = this.querySelector('input[name="user_id"]').value;
            const formData = new FormData(this);

            // Pastikan method PUT dikirimkan
            formData.append('_method', 'PUT');

            fetch(`/kepsek/pengguna/${userId}`, { // Ganti dengan route yang sesuai
                    method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.message) {
                        $('#modalEditUser').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            confirmButtonColor: '#b10d14'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        // Handle error response dari server (validasi dll)
                        console.error('Error dari server:', data);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan saat mengupdate pengguna.',
                            confirmButtonColor: '#b10d14'
                        });
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan jaringan atau server saat mengupdate pengguna.',
                        confirmButtonColor: '#b10d14'
                    });
                });
        });
    }
}

// ========== DELETE USER (KEPSEK - FIXED XSS) ==========
function deleteUser(id) {
    const button = event.target.closest('button');

    // Ambil nama dari data attribute, jika tidak ada ambil dari user-name
    let nama = button?.dataset.nama;

    if (!nama || nama.trim() === '') {
        const row = button.closest('tr');
        const nameElement = row?.querySelector('.user-name');
        nama = nameElement?.textContent || 'pengguna';
    }

    const escapedNama = escapeHtml(nama.trim());

    Swal.fire({
        title: 'Hapus Pengguna?',
        html: `Apakah Anda yakin ingin menghapus <strong>"${escapedNama}"</strong>?<br><small class="text-muted">Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="fas fa-times"></i> Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            fetch(`/kepsek/pengguna/${id}`, { // Ganti dengan route yang sesuai
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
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
                    }).then(() => {
                        location.reload(); // Refresh halaman untuk memperbarui tabel
                    });
                } else {
                    // Handle error response dari server
                    console.error('Error dari server:', data);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message || 'Terjadi kesalahan saat menghapus pengguna.',
                        confirmButtonColor: '#b10d14'
                    });
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan jaringan atau server saat menghapus pengguna.',
                    confirmButtonColor: '#b10d14'
                });
            });
        }
    });
}
