// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    checkKepalaSekolahStatus();
    setupFormHandlers();
    setupNIPValidation();
    setupUrutanTampilValidation();
});

// ========== HELPER FUNCTION: ESCAPE HTML ==========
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

// ========== VALIDASI NIP (Maksimal 16 digit, hanya angka) ==========
function setupNIPValidation() {
    const nipInput = document.querySelector('#modalTambahStaff [name="nip"]');
    if (nipInput) {
        nipInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 16) {
                this.value = this.value.slice(0, 16);
            }
            const nipError = document.getElementById('nipError');
            if (nipError) {
                nipError.textContent = '';
                this.classList.remove('is-invalid');
            }
        });

        nipInput.addEventListener('keydown', function(e) {
            const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
            if (allowedKeys.includes(e.key)) return;
            if (!/[0-9]/.test(e.key)) e.preventDefault();
            if (this.value.length >= 16 && /[0-9]/.test(e.key)) e.preventDefault();
        });
    }
}

// ========== VALIDASI URUTAN TAMPIL (Cek duplikat) ==========
function setupUrutanTampilValidation() {
    const urutanInput = document.querySelector('#modalTambahStaff [name="urutan_tampil"]');
    if (urutanInput) {
        urutanInput.addEventListener('change', function() {
            validateUrutanTampil(this.value, null);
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
                if (existingUrutan === inputUrutan && currentId !== card.dataset.staffId) {
                    isDuplicate = true;
                }
            }
        }
    });

    const urutanError = document.getElementById('urutanTampilError');
    if (isDuplicate) {
        if (urutanInput) urutanInput.classList.add('is-invalid');
        if (urutanError) {
            urutanError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Nomor Urut Ini Sudah Ada';
            urutanError.style.color = '#b10d14';
        }
        return false;
    } else {
        if (urutanInput) urutanInput.classList.remove('is-invalid');
        if (urutanError) urutanError.textContent = '';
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
                kepalaSekolahOption.textContent = '❌ Kepala Sekolah (Sudah Ada)';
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

// ========== PREVIEW IMAGE ==========
function previewImage(event, previewId) {
    const preview = document.getElementById(previewId);
    const file = event.target.files[0];

    if (file) {
        if (file.size > 2048 * 1024) {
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
                        ✕
                    </button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }
}

function clearPreview(event, previewId) {
    event.preventDefault();
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';

    const inputName = previewId === 'preview-tambah' ? 'formTambahStaff' : 'formEditStaff';
    const form = document.getElementById(inputName);
    if (form) {
        const fotoInput = form.querySelector('[name="foto"]');
        if (fotoInput) fotoInput.value = '';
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

    if (!jabatan) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Jabatan!',
            text: 'Silakan pilih jabatan terlebih dahulu.',
            confirmButtonColor: '#b10d14'
        });
        return false;
    }

    if (!nip) {
        if (nipError) {
            nipError.innerHTML = '<i class="fas fa-exclamation-circle"></i> NIP tidak boleh kosong';
            nipError.style.color = '#b10d14';
            form.querySelector('[name="nip"]').classList.add('is-invalid');
        }
        return false;
    }

    if (!validateUrutanTampil(urutan, null)) {
        return false;
    }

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

    fetch('/guru/staff', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
                // Reset form sebelum reload
                form.reset();
                document.getElementById('preview-tambah').innerHTML = '';

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => location.reload());
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = originalText;

            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat menyimpan data.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== VIEW STAFF DETAIL ==========
function viewStaff(id) {
    fetch(`/guru/staff/${id}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailStaffContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetailStaff')).show();
        })
        .catch(error => {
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
    fetch(`/guru/staff/${id}/edit`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('editStaffContent').innerHTML = html;

            setTimeout(() => {
                setupEditFormHandlers(id);
            }, 100);

            new bootstrap.Modal(document.getElementById('modalEditStaff')).show();
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa memuat form edit.',
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== SETUP EDIT FORM HANDLERS ==========
function setupEditFormHandlers(id) {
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

    const fotoInputEdit = document.querySelector('#modalEditStaff [name="foto"]');
    if (fotoInputEdit) {
        fotoInputEdit.addEventListener('change', function(e) {
            previewImage(e, 'preview-edit');
        });
    }

    const jabatanSelectEdit = document.querySelector('#modalEditStaff [name="jabatan"]');
    if (jabatanSelectEdit) {
        checkKepalaSekolahInEdit(jabatanSelectEdit, id);
    }

    const formEdit = document.getElementById('formEditStaff');
    if (formEdit) {
        formEdit.onsubmit = null;
        formEdit.addEventListener('submit', function(e) {
            e.preventDefault();
            handleEditFormSubmit(id, this);
        }, false);
    }
}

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

    if (hasPrincipal && !currentIsPrincipal) {
        const kepalaSekolahOption = jabatanSelect.querySelector('option[value="Kepala Sekolah"]');
        if (kepalaSekolahOption) {
            kepalaSekolahOption.disabled = true;
            kepalaSekolahOption.textContent = '❌ Kepala Sekolah (Sudah Ada)';
        }
    }
}

// ========== HANDLE EDIT FORM SUBMIT ==========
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

    if (jabatan === 'Kepala Sekolah' && jabatanSelect?.disabled) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Bisa Update!',
            text: 'Kepala Sekolah sudah ada di sistem.',
            confirmButtonColor: '#b10d14'
        });
        return;
    }

    const buttons = form.querySelectorAll('button');
    buttons.forEach(btn => btn.disabled = true);

    const formData = new FormData(form);

    fetch(`/guru/staff/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
                }).then(() => location.reload());
            }
        })
        .catch(error => {
            console.error('Error:', error);
            buttons.forEach(btn => btn.disabled = false);

            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan: ' + error.message,
                confirmButtonColor: '#b10d14'
            });
        });
}

// ========== DELETE STAFF (WITH XSS PROTECTION) ==========
function deleteStaff(id) {
    const button = event.target.closest('button');
    let nama = button?.dataset.nama;

    if (!nama || nama.trim() === '') {
        const card = button.closest('.staff-card');
        const nameElement = card?.querySelector('.staff-name');
        nama = nameElement?.textContent || 'staff';
    }

    const escapedNama = escapeHtml(nama.trim());

    Swal.fire({
        title: 'Hapus Data Staff?',
        html: `Apakah Anda yakin ingin menghapus data <strong>"${escapedNama}"</strong>?<br><small class="text-muted">Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/guru/staff/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => location.reload());
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat menghapus data.',
                    confirmButtonColor: '#b10d14'
                });
            });
        }
    });
}
