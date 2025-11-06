// public/js/kepsek/pengguna/pengguna.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// ========== ESCAPE HTML (Helper untuk XSS Prevention) ==========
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

// ========== CEK JUMLAH KEPSEK ==========
async function checkKepsekCount() {
    try {
        const response = await fetch('/kepsek/check-kepsek-count', {
            headers: {
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        return data.count || 0;
    } catch (error) {
        console.error('Error checking kepsek count:', error);
        return 0;
    }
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
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        pageLength: 10,
        order: [[7, 'desc']], // Urutkan berdasarkan kolom Terdaftar (indeks 7) secara descending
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
                responsivePriority: 10001,
                targets: 0 // No - Prioritas terendah
            }
        ]
    });

    // ========== DISABLE ROLE KEPSEK JIKA SUDAH PENUH ==========
    $('#modalTambahUser').on('shown.bs.modal', async function() {
        const roleSelect = $(this).find('select[name="role"]');
        const count = await checkKepsekCount();

        // Disable option kepsek jika sudah ada 2
        const kepsekOption = roleSelect.find('option[value="kepsek"]');
        if (count >= 2) {
            kepsekOption.prop('disabled', true);
            kepsekOption.text('Kepala Sekolah (Maksimal 2 - Penuh)');
        } else {
            kepsekOption.prop('disabled', false);
            kepsekOption.text('Kepala Sekolah');
        }

        // Handler untuk show warning
        roleSelect.off('change').on('change', async function() {
            if ($(this).val() === 'kepsek') {
                const currentCount = await checkKepsekCount();
                if (currentCount >= 2) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Batas Maksimal Tercapai',
                        text: 'Maksimal hanya 2 Kepala Sekolah yang dapat didaftarkan.',
                        confirmButtonColor: '#b10d14'
                    });
                    $(this).val('');
                } else {
                    // Tampilkan warning info
                    Swal.fire({
                        icon: 'info',
                        title: 'Perhatian!',
                        html: 'Anda akan menambahkan role <strong>Kepala Sekolah</strong>.<br><small>Maksimal hanya 2 Kepala Sekolah yang dapat didaftarkan.</small>',
                        confirmButtonColor: '#b10d14',
                        confirmButtonText: 'Saya Mengerti'
                    });
                }
            }
        });
    });

    // ========== RESET FORM SAAT MODAL DITUTUP ==========
    $('#modalTambahUser').on('hidden.bs.modal', function() {
        resetTambahForm();
    });
});

// ========== RESET FORM TAMBAH ==========
function resetTambahForm() {
    const form = document.getElementById('formTambahUser');
    if (form) {
        form.reset();

        // Reset password strength indicators
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        if (strengthBar && strengthText) {
            strengthBar.className = 'password-strength-fill';
            strengthText.textContent = '';
        }

        // Reset password requirements
        ['req-length', 'req-uppercase', 'req-lowercase', 'req-number'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.classList.remove('valid');
                const icon = el.querySelector('i');
                if (icon) {
                    icon.classList.remove('fas', 'fa-check-circle');
                    icon.classList.add('far', 'fa-circle');
                }
            }
        });

        // Reset password match indicator
        const passwordMatch = document.getElementById('passwordMatch');
        if (passwordMatch) {
            passwordMatch.style.display = 'none';
        }

        // Remove is-invalid class
        const passwordConfirm = document.getElementById('password_confirmation');
        if (passwordConfirm) {
            passwordConfirm.classList.remove('is-invalid');
        }
    }
}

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

    fetch('/kepsek/pengguna', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok && response.status === 422) {
                // Handle validation errors
                return response.json().then(data => {
                    throw { validationErrors: data.errors };
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.message) {
                $('#modalTambahUser').modal('hide');

                // Reset form setelah berhasil
                resetTambahForm();

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => {
                    location.reload();
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);

            // Tampilkan error validasi jika ada
            if (error.validationErrors) {
                let errorMessage = '';
                Object.values(error.validationErrors).forEach(errors => {
                    errors.forEach(err => {
                        errorMessage += err + '<br>';
                    });
                });

                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: errorMessage,
                    confirmButtonColor: '#b10d14'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menambahkan pengguna.',
                    confirmButtonColor: '#b10d14'
                });
            }
        });
});

// View User Detail
function viewUser(id) {
    fetch(`/kepsek/pengguna/${id}`, {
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
    fetch(`/kepsek/pengguna/${id}/edit`, {
            headers: {
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById('editUserContent').innerHTML = html;
            $('#modalEditUser').modal('show');

            // Reinitialize edit password strength checker after content is loaded
            setTimeout(() => {
                initEditPasswordChecker();
                initEditRoleValidation(id);
            }, 100);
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

// Initialize Edit Role Validation
async function initEditRoleValidation(userId) {
    const editRoleSelect = document.querySelector('#modalEditUser select[name="role"]');

    if (editRoleSelect) {
        const originalRole = editRoleSelect.value;
        const count = await checkKepsekCount();

        // Disable option kepsek jika sudah penuh DAN user bukan kepsek
        const kepsekOption = editRoleSelect.querySelector('option[value="kepsek"]');
        if (count >= 2 && originalRole !== 'kepsek') {
            kepsekOption.disabled = true;
            kepsekOption.textContent = 'Kepala Sekolah (Maksimal 2 - Penuh)';
        } else {
            kepsekOption.disabled = false;
            kepsekOption.textContent = 'Kepala Sekolah';
        }

        editRoleSelect.addEventListener('change', async function() {
            const newRole = this.value;

            // Cek hanya jika role diubah MENJADI kepsek (dari non-kepsek)
            if (newRole === 'kepsek' && originalRole !== 'kepsek') {
                const currentCount = await checkKepsekCount();

                if (currentCount >= 2) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Batas Maksimal Tercapai',
                        text: 'Maksimal hanya 2 Kepala Sekolah yang dapat didaftarkan.',
                        confirmButtonColor: '#b10d14'
                    });
                    this.value = originalRole; // Kembalikan ke role asli
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Perhatian!',
                        html: 'Anda akan mengubah role menjadi <strong>Kepala Sekolah</strong>.<br><small>Maksimal hanya 2 Kepala Sekolah yang dapat didaftarkan.</small>',
                        confirmButtonColor: '#b10d14',
                        confirmButtonText: 'Saya Mengerti'
                    });
                }
            }
        });
    }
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

            fetch(`/kepsek/pengguna/${userId}`, {
                    method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok && response.status === 422) {
                        return response.json().then(data => {
                            throw { validationErrors: data.errors };
                        });
                    }
                    if (!response.ok && response.status === 403) {
                        return response.json().then(data => {
                            throw { forbidden: data.message };
                        });
                    }
                    return response.json();
                })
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
                    }
                })
                .catch(error => {
                    console.error('Error:', error);

                    if (error.forbidden) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Akses Ditolak!',
                            text: error.forbidden,
                            confirmButtonColor: '#b10d14'
                        });
                    } else if (error.validationErrors) {
                        let errorMessage = '';
                        Object.values(error.validationErrors).forEach(errors => {
                            errors.forEach(err => {
                                errorMessage += err + '<br>';
                            });
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Validasi Gagal!',
                            html: errorMessage,
                            confirmButtonColor: '#b10d14'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat mengupdate pengguna.',
                            confirmButtonColor: '#b10d14'
                        });
                    }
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

            fetch(`/kepsek/pengguna/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok && response.status === 403) {
                    return response.json().then(data => {
                        throw { forbidden: data.message };
                    });
                }
                return response.json();
            })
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

                if (error.forbidden) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses Ditolak!',
                        text: error.forbidden,
                        confirmButtonColor: '#b10d14'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan jaringan atau server saat menghapus pengguna.',
                        confirmButtonColor: '#b10d14'
                    });
                }
            });
        }
    });
}
