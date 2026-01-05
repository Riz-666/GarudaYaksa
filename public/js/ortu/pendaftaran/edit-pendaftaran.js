// public/js/ortu/pendaftaran/edit-pendaftaran.js

document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editForm');

    // ========================================
    // FORM VALIDATION
    // ========================================
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            if (!validateEditForm()) {
                e.preventDefault();
            }
        });
    }

    function validateEditForm() {
        const requiredInputs = editForm.querySelectorAll('[required]');
        let isValid = true;
        let errorMessages = [];

        requiredInputs.forEach(input => {
            const fieldLabel = input.closest('.form-group')?.querySelector('.form-label')?.textContent.replace('*', '').trim() || 'Field';

            // Cek radio button
            if (input.type === 'radio') {
                const radioName = input.name;
                const isChecked = editForm.querySelector(`input[name="${radioName}"]:checked`);
                if (!isChecked && !errorMessages.some(msg => msg.includes(fieldLabel))) {
                    isValid = false;
                    errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> ${fieldLabel} belum dipilih`);
                }
            }
            // Cek select
            else if (input.tagName === 'SELECT') {
                if (!input.value || input.value === '') {
                    isValid = false;
                    errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> ${fieldLabel} belum dipilih`);
                }
            }
            // Cek input text, number, date, dll
            else {
                if (!input.value || input.value.trim() === '') {
                    isValid = false;
                    errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> ${fieldLabel} belum diisi`);
                }
                // Validasi khusus untuk NIK
                else if (input.name === 'nik_siswa' && input.value.length !== 16) {
                    isValid = false;
                    errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> NIK harus 16 digit (sekarang: ${input.value.length} digit)`);
                }
                // Validasi khusus untuk nomor HP
                else if ((input.name === 'hp_ortu' || input.name === 'no_hp_darurat') && input.value && input.value.length < 10) {
                    isValid = false;
                    errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> ${fieldLabel} minimal 10 digit`);
                }
            }
        });

        if (!isValid) {
            // Hilangkan duplikat pesan error
            const uniqueErrors = [...new Set(errorMessages)];

            // Batasi maksimal 10 pesan yang ditampilkan
            const displayErrors = uniqueErrors.slice(0, 10);
            const moreErrors = uniqueErrors.length > 10 ? `<br><i class="fas fa-ellipsis-h"></i> <em>dan ${uniqueErrors.length - 10} kesalahan lainnya</em>` : '';

            const errorList = displayErrors.join('<br>');

            Swal.fire({
                icon: 'warning',
                title: '<strong>Data Belum Lengkap</strong>',
                html: `
                    <div style="text-align: left; max-height: 400px; overflow-y: auto; padding: 10px;">
                        <p style="margin-bottom: 15px; color: #666;">Mohon lengkapi field berikut:</p>
                        <div style="line-height: 1.8;">
                            ${errorList}
                            ${moreErrors}
                        </div>
                    </div>
                `,
                confirmButtonColor: '#b10d14',
                confirmButtonText: '<i class="fas fa-check"></i> Mengerti',
                width: '600px'
            });
        }

        return isValid;
    }

    // ========================================
    // INPUT VALIDATION & RESTRICTIONS
    // ========================================

    // Helper: Numeric Only
    function setupNumericOnly(fieldName) {
        const input = document.querySelector(`[name="${fieldName}"]`);
        if (input) {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const numericOnly = pastedText.replace(/[^0-9]/g, '');
                this.value = numericOnly;
            });
        }
    }

    // Helper: Letters Only
    function setupLettersOnly(fieldName) {
        const input = document.querySelector(`[name="${fieldName}"]`);
        if (input) {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const lettersOnly = pastedText.replace(/[^a-zA-Z\s]/g, '');
                this.value = lettersOnly;
            });
        }
    }

    // Helper: Numeric with Max Length
    function setupNumericWithMax(fieldName, maxLength) {
        const input = document.querySelector(`[name="${fieldName}"]`);
        if (input) {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length > maxLength) {
                    this.value = this.value.slice(0, maxLength);
                }
            });
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const numericOnly = pastedText.replace(/[^0-9]/g, '');
                this.value = numericOnly.slice(0, maxLength);
            });
        }
    }

    // Apply Input Restrictions
    setupNumericWithMax('nik_siswa', 16);
    setupLettersOnly('nama_siswa');
    setupLettersOnly('tempat_lahir');
    setupLettersOnly('nama_ayah');
    setupLettersOnly('nama_ibu');

    // Usia Anak (1 digit, 2-7 tahun)
    const usiaInput = document.querySelector('[name="usia_anak"]');
    if (usiaInput) {
        usiaInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 1) {
                this.value = this.value.slice(0, 1);
            }
            if (this.value && (parseInt(this.value) < 2 || parseInt(this.value) > 7)) {
                this.value = '';
            }
        });
    }

    // Anak Ke (2 digit, min 1)
    const anakKeInput = document.querySelector('[name="anak_ke"]');
    if (anakKeInput) {
        anakKeInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 2) {
                this.value = this.value.slice(0, 2);
            }
            if (this.value && parseInt(this.value) < 1) {
                this.value = '';
            }
        });
    }

    setupNumericOnly('tinggi_badan');
    setupNumericOnly('berat_badan');
    setupNumericOnly('hp_ortu');
    setupNumericOnly('no_hp_darurat');
    setupNumericOnly('penghasilan_ayah');
    setupNumericOnly('penghasilan_ibu');

    // ========================================
    // FILE UPLOAD PREVIEW
    // ========================================
    const fileInputs = ['pasFoto', 'fotoKtp', 'kartuKeluarga', 'aktaKelahiran', 'kms'];

    fileInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validasi ukuran file (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'File Terlalu Besar',
                            text: `File ${file.name} melebihi batas maksimal 2MB`,
                            confirmButtonColor: '#b10d14'
                        });
                        input.value = '';
                        return;
                    }

                    // Show file name di label
                    const label = input.nextElementSibling;
                    if (label && label.classList.contains('btn-upload-new')) {
                        const originalText = '<i class="fas fa-upload"></i> Upload File Baru';
                        label.innerHTML = `<i class="fas fa-check-circle"></i> File dipilih: ${file.name}`;
                        label.style.backgroundColor = '#28a745';
                        label.style.borderColor = '#28a745';
                    }
                }
            });
        }
    });

    // ========================================
    // CONFIRM BEFORE LEAVING
    // ========================================
    let formChanged = false;

    // Detect form changes
    const formInputs = editForm.querySelectorAll('input, select, textarea');
    formInputs.forEach(input => {
        input.addEventListener('change', () => {
            formChanged = true;
        });
    });

    // Warn before leaving if form changed
    window.addEventListener('beforeunload', function(e) {
        if (formChanged) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Don't warn when submitting
    editForm.addEventListener('submit', function() {
        formChanged = false;
    });
});

// Helper function untuk format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}
