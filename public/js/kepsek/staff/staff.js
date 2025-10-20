// public/js/kepsek/staff/staff.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// ========== JAVASCRIPT LENGKAP DENGAN VALIDASI NIP & URUTAN TAMPIL ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('Staff scripts loading...');
    checkKepalaSekolahStatus();
    setupFormHandlers();
    setupNIPValidation();
    setupUrutanTampilValidation();
});

// ========== VALIDASI NIP (Maksimal 16 digit, hanya angka) ==========
function setupNIPValidation() {
    const nipInput = document.querySelector('#modalTambahStaff [name="nip"]');
    if (nipInput) {
        nipInput.addEventListener('input', function(e) {
            // Hapus semua karakter non-angka
            this.value = this.value.replace(/[^0-9]/g, '');
            // Batasi maksimal 16 karakter
            if (this.value.length > 16) {
                this.value = this.value.slice(0, 16);
            }
            // Clear error jika ada
            const nipError = document.getElementById('nipError');
            if (nipError) {
                nipError.textContent = '';
                this.classList.remove('is-invalid');
            }
        });
        // Validasi keydown untuk mencegah input non-angka
        nipInput.addEventListener('keydown', function(e) {
            // Izinkan: backspace, delete, arrow keys, tab
            const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
            if (allowedKeys.includes(e.key)) {
                return;
            }
            // Jika bukan angka, cancel
            if (!/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
            // Jika sudah 16 digit dan tekan angka lagi
            if (this.value.length >= 16 && /[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });
    }
}

// ========== VALIDASI URUTAN TAMPIL (Cek duplikat) ==========
function setupUrutanTampilValidation() {
    const urutanInput = document.querySelector('#modalTambahStaff [name="urutan_tampil"]');
    if (urutanInput) {
        urutanInput.addEventListener('change', function() {
            validateUrutanTampil(this.value, null); // null = tambah baru
        });
    }
}

function validateUrutanTampil(value, currentId) {
    const urutanInput = document.querySelector('#modalTambahStaff [name="urutan_tampil"]');
    const staffCards = document.querySelectorAll('.staff-card');
    let isDuplicate = false;
    staffCards.forEach(card => {
        const urutanText = card.querySelector('.staff-urutan');
        if (urutanText) {
            const match = urutanText.textContent.match(/(\d+)/);
            if (match) {
                const existingUrutan = parseInt(match[0]);
                const inputUrutan = parseInt(value);
                // Jika duplicate dan bukan staff yang sama (saat edit)
                if (existingUrutan === inputUrutan && currentId !== card.dataset.staffId) {
                    isDuplicate = true;
                }
            }
        }
    });

    const urutanError = document.getElementById('urutanTampilError');
    if (isDuplicate) {
        if (urutanInput) {
            urutanInput.classList.add('is-invalid');
        }
        if (urutanError) {
            urutanError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Nomor Urut Ini Sudah Ada';
            urutanError.style.color = '#b10d14';
        }
        return false;
    } else {
        if (urutanInput) {
            urutanInput.classList.remove('is-invalid');
        }
        if (urutanError) {
            urutanError.textContent = '';
        }
        return true;
    }
}

// ========== CEK STATUS KEPALA SEKOLAH ==========
function checkKepalaSekolahStatus() {
    const staffList = document.querySelectorAll('.staff-card');
    let hasPrincipal = false;
    staffList.forEach(card => {
        const badge = card.querySelector('.badge-jabatan');
        if (badge && badge.textContent.includes('Kepala Sekolah')) {
            hasPrincipal = true;
        }
    });
    if (hasPrincipal) {
        disableKepalaSekolahOption();
    }
}

function disableKepalaSekolahOption() {
    const modalTambah = document.getElementById('modalTambahStaff');
    if (modalTambah) {
        const jabatanSelect = modalTambah.querySelector('[name="jabatan"]');
        if (jabatanSelect) {
            const kepalaSekolahOption = jabatanSelect.querySelector('option[value="Kepala Sekolah"]');
            if (kepalaSekolahOption) {
                kepalaSekolahOption.disabled = true;
                kepalaSekolahOption.textContent = 'â    Kepala Sekolah (Sudah Ada)';
                jabatanSelect.dataset.disabled = 'true';
            }
        }
    }
}

// ========== FORM HANDLERS ==========
function setupFormHandlers() {
    const formTambah = document.getElementById('formTambahStaff');
    if (formTambah) {
        formTambah.addEventListener('submit', handleTambahStaff);
    }
    const fotoInputTambah = document.querySelector('#modalTambahStaff [name="foto"]');
    if (fotoInputTambah) {
        fotoInputTambah.addEventListener('change', function(e) {
            previewImage(e, 'preview-tambah');
        });
    }
}

// ========== PREVIEW IMAGE (Fungsi Umum untuk Tambah dan Edit) ==========
function previewImage(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2048 * 1024) { // 2MB
            Swal.fire({
                icon: 'warning',
                title: 'File Terlalu Besar!',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#b10d14'
            });
            event.target.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div style="position: relative; display: inline-block; margin-top: 10px;">
                    <img src="${e.target.result}" alt="Preview" style="max-width: 200px; border-radius: 10px; border: 2px solid #e9ecef;">
                    <button type="button" onclick="clearPreview(event, '${previewId}')"
                        style="position: absolute; top: 5px; right: 5px; background: #b10d14; color: white;
                               border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; font-weight: bold;">
                        â
                    </button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

function clearPreview(event, previewId) {
    event.preventDefault();
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    // Cari form berdasarkan previewId untuk mengosongkan input file
    const formName = previewId.includes('tambah') ? 'formTambahStaff' : 'formEditStaff';
    const form = document.getElementById(formName);
    if (form) {
        const fotoInput = form.querySelector('[name="foto"]');
        if (fotoInput) {
            fotoInput.value = '';
        }
    }
}

// ========== HANDLE TAMBAH STAFF ==========
function handleTambahStaff(e) {
    e.preventDefault();
    const form = this;
    const jabatan = form.querySelector('[name="jabatan"]').value;
    const nip = form.querySelector('[name="nip"]').value;
    const urutan = form.querySelector('[name="urutan_tampil"]').value;
    const nipError = document.getElementById('nipError');
    const urutanError = document.getElementById('urutanTampilError');

    // Validasi Jabatan
    if (!jabatan) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Jabatan!',
            text: 'Silakan pilih jabatan terlebih dahulu.',
            confirmButtonColor: '#b10d14'
        });
        return false;
    }

    // Validasi NIP (tidak boleh kosong dan harus 16 digit untuk input manual)
    if (!nip) {
        if (nipError) {
            nipError.innerHTML = '<i class="fas fa-exclamation-circle"></i> NIP tidak boleh kosong';
            nipError.style.color = '#b10d14';
            form.querySelector('[name="nip"]').classList.add('is-invalid');
        }
        return false;
    }

    // Validasi Urutan Tampil (cek duplikat)
    if (!validateUrutanTampil(urutan, null)) {
        return false;
    }

    // Validasi Kepala Sekolah
    if (jabatan === 'Kepala Sekolah') {
        const selectElement = form.querySelector('[name="jabatan"]');
        if (selectElement.dataset.disabled === 'true') {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Bisa Menambah!',
                text: 'Kepala Sekolah sudah ada di sistem. Hanya boleh 1 Kepala Sekolah.',
                confirmButtonColor: '#b10d14'
            });
            return false;
        }
    }

    const btnSubmit = form.querySelector('[type="submit"]');
    btnSubmit.disabled = true;
    const originalText = btnSubmit.innerHTML;
    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

    const formData = new FormData(form);

    fetch('/kepsek/staff', { // Ganti dengan route yang sesuai
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(), // Gunakan fungsi getCsrfToken
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalText;
            if (data.error) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Bisa Menambah!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                });
            } else if (data.message) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => {
                    location.reload();
                });
            } else {
                // Handle error response lainnya
                console.error('Server response error:', data);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message || 'Terjadi kesalahan saat menyimpan data.',
                    confirmButtonColor: '#b10d14'
                });
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalText;
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan jaringan atau server saat menyimpan data.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== VIEW STAFF DETAIL ==========
function viewStaff(id) {
    fetch(`/kepsek/staff/${id}`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailStaffContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetailStaff')).show();
        })
        .catch(error => {
            console.error('Error fetching staff detail:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat detail staff.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== EDIT STAFF ==========
function editStaff(id) {
    fetch(`/kepsek/staff/${id}/edit`) // Ganti dengan route yang sesuai
        .then(response => response.text())
        .then(html => {
            document.getElementById('editStaffContent').innerHTML = html;
            setTimeout(() => {
                setupEditFormHandlers(id);
            }, 100);
            new bootstrap.Modal(document.getElementById('modalEditStaff')).show();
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

// ========== SETUP EDIT FORM HANDLERS (UPDATED) ==========
function setupEditFormHandlers(id) {
    // Setup NIP validation untuk edit form
    const nipInputEdit = document.querySelector('#modalEditStaff [name="nip"]');
    if (nipInputEdit) {
        nipInputEdit.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 16) {
                this.value = this.value.slice(0, 16);
            }
        });
        nipInputEdit.addEventListener('keydown', function(e) {
            const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
            if (allowedKeys.includes(e.key)) return;
            if (!/[0-9]/.test(e.key)) e.preventDefault();
            if (this.value.length >= 16 && /[0-9]/.test(e.key)) e.preventDefault();
        });
    }

    // Setup foto input untuk edit
    const fotoInputEdit = document.querySelector('#modalEditStaff [name="foto"]');
    if (fotoInputEdit) {
        fotoInputEdit.addEventListener('change', function(e) {
            previewImage(e, 'preview-edit');
        });
    }

    // Setup jabatan validation untuk edit
    const jabatanSelectEdit = document.querySelector('#modalEditStaff [name="jabatan"]');
    if (jabatanSelectEdit) {
        checkKepalaSekolahInEdit(jabatanSelectEdit, id);
    }

    // Setup form submit untuk edit - PENTING: Attach ke form langsung
    const formEdit = document.getElementById('formEditStaff');
    if (formEdit) {
        // Hapus event listener lama jika ada
        formEdit.onsubmit = null;
        // Attach event listener baru
        formEdit.addEventListener('submit', function(e) {
            e.preventDefault();
            handleEditFormSubmit(id, this);
        }, false);
    } else {
        console.warn('Form edit tidak ditemukan');
    }
}

// ========== HANDLE EDIT FORM SUBMIT (NEW) ==========
function handleEditFormSubmit(id, form) {
    if (!form) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Form tidak ditemukan.',
            confirmButtonColor: '#b10d14'
        });
        return;
    }

    const jabatan = form.querySelector('[name="jabatan"]')?.value;
    const jabatanSelect = form.querySelector('[name="jabatan"]');

    if (!jabatan) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Jabatan!',
            text: 'Silakan pilih jabatan terlebih dahulu.',
            confirmButtonColor: '#b10d14'
        });
        return;
    }

    // Cek Kepala Sekolah
    if (jabatan === 'Kepala Sekolah' && jabatanSelect?.disabled) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Bisa Update!',
            text: 'Kepala Sekolah sudah ada di sistem.',
            confirmButtonColor: '#b10d14'
        });
        return;
    }

    // Disable semua buttons di form
    const buttons = form.querySelectorAll('button');
    buttons.forEach(btn => btn.disabled = true);

    const formData = new FormData(form);
    // Tambahkan method override untuk PUT
    formData.append('_method', 'PUT');

    fetch(`/kepsek/staff/${id}`, { // Ganti dengan route yang sesuai
            method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(), // Gunakan fungsi getCsrfToken
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            buttons.forEach(btn => btn.disabled = false);
            if (data.error) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Bisa Update!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                });
            } else if (data.message) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => {
                    location.reload();
                });
            } else {
                // Handle error response lainnya
                console.error('Server response error:', data);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message || 'Terjadi kesalahan saat mengupdate data.',
                    confirmButtonColor: '#b10d14'
                });
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            buttons.forEach(btn => btn.disabled = false);
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan jaringan atau server: ' + error.message,
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== CHECK KEPALA SEKOLAH IN EDIT ==========
function checkKepalaSekolahInEdit(jabatanSelect, staffId) {
    const staffList = document.querySelectorAll('.staff-card');
    let hasPrincipal = false;
    let currentIsPrincipal = false;

    staffList.forEach(card => {
        const badge = card.querySelector('.badge-jabatan');
        if (badge && badge.textContent.includes('Kepala Sekolah')) {
            hasPrincipal = true;
        }
    });

    const currentJabatan = jabatanSelect.value;
    if (currentJabatan === 'Kepala Sekolah') {
        currentIsPrincipal = true;
    }

    // Jika sudah ada kepsek dan yang diedit bukan kepsek, maka option kepsek disabled
    if (hasPrincipal && !currentIsPrincipal) {
        const kepalaSekolahOption = jabatanSelect.querySelector('option[value="Kepala Sekolah"]');
        if (kepalaSekolahOption) {
            kepalaSekolahOption.disabled = true;
            kepalaSekolahOption.textContent = 'â    Kepala Sekolah (Sudah Ada)';
        }
    }
    // Jika yang diedit adalah kepsek, maka option kepsek tidak disabled
    else if (currentIsPrincipal) {
        const kepalaSekolahOption = jabatanSelect.querySelector('option[value="Kepala Sekolah"]');
        if (kepalaSekolahOption) {
            kepalaSekolahOption.disabled = false;
            kepalaSekolahOption.textContent = 'Kepala Sekolah';
        }
    }
}

// ========== DELETE STAFF (KEPSEK - FIXED XSS) ==========
function deleteStaff(id) {
    const button = event.target.closest('button');

    // Ambil nama dari data attribute, jika tidak ada ambil dari card sebagai fallback
    let nama = button?.dataset.nama;
    if (!nama || nama.trim() === '') {
        const card = button.closest('.staff-card');
        const nameElement = card?.querySelector('.staff-name');
        nama = nameElement?.textContent || 'staff';
    }

    const escapedNama = escapeHtml(nama.trim());

    Swal.fire({
        title: 'Hapus Data Staff?',
        html: `Apakah Anda yakin ingin menghapus data <strong>"${escapedNama}"</strong>?<br><small class="text-muted">Data akan dihapus permanen.</small>`,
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

            fetch(`/kepsek/staff/${id}`, { // Ganti dengan route yang sesuai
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
                    // Handle error response dari server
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

console.log('All staff functions loaded successfully');
