// public/js/ortu/pendaftaran/pendaftaran.js
// Wizard Navigation
let currentStep = 1;
const totalSteps = 5;

const stepItems = document.querySelectorAll('.step-item');
const formSteps = document.querySelectorAll('.form-step');
const btnPrev = document.getElementById('btnPrev');
const btnNext = document.getElementById('btnNext');
const btnSubmit = document.getElementById('btnSubmit');

function updateSteps() {
    stepItems.forEach((item, index) => {
        const stepNum = index + 1;
        if (stepNum < currentStep) {
            item.classList.add('completed');
            item.classList.remove('active');
        } else if (stepNum === currentStep) {
            item.classList.add('active');
            item.classList.remove('completed');
        } else {
            item.classList.remove('active', 'completed');
        }
    });
    formSteps.forEach((step, index) => {
        if (index + 1 === currentStep) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
    btnPrev.style.display = currentStep === 1 ? 'none' : 'inline-flex';
    btnNext.style.display = currentStep === totalSteps ? 'none' : 'inline-flex';
    btnSubmit.style.display = currentStep === totalSteps ? 'inline-flex' : 'none';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

btnNext.addEventListener('click', () => {
    if (validateStep(currentStep)) {
        if (currentStep === totalSteps - 1) {
            updateSummary();
        }
        currentStep++;
        updateSteps();
    }
});

btnPrev.addEventListener('click', () => {
    currentStep--;
    updateSteps();
});

function validateStep(step) {
    const currentFormStep = document.querySelector(`.form-step[data-step="${step}"]`);
    const requiredInputs = currentFormStep.querySelectorAll('[required]');
    let isValid = true;
    let errorMessages = [];

    requiredInputs.forEach(input => {
        const fieldLabel = input.closest('.form-group')?.querySelector('.form-label')?.textContent.replace('*', '').trim() || 'Field';

        // Cek radio button
        if (input.type === 'radio') {
            const radioName = input.name;
            const isChecked = currentFormStep.querySelector(`input[name="${radioName}"]:checked`);
            if (!isChecked && !errorMessages.some(msg => msg.includes(fieldLabel))) {
                isValid = false;
                errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> ${fieldLabel} belum dipilih`);
            }
        }
        // Cek file input
        else if (input.type === 'file') {
            if (!input.files || input.files.length === 0) {
                isValid = false;
                errorMessages.push(`<i class="fas fa-times-circle text-danger"></i> ${fieldLabel} belum diupload`);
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

        // Batasi maksimal 8 pesan yang ditampilkan
        const displayErrors = uniqueErrors.slice(0, 8);
        const moreErrors = uniqueErrors.length > 8 ? `<br><i class="fas fa-ellipsis-h"></i> <em>dan ${uniqueErrors.length - 8} kesalahan lainnya</em>` : '';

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
            width: '600px',
            customClass: {
                popup: 'swal-validation-popup',
                htmlContainer: 'swal-validation-content'
            }
        });
    }

    return isValid;
}

document.querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('input', () => {
        input.classList.remove('is-invalid');
    });
});

// Program Card Selection
document.querySelectorAll('.program-card').forEach(card => {
    card.addEventListener('click', () => {
        document.querySelectorAll('.program-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
    });
});

// File Upload Handlers
function setupFileUpload(inputId, previewId, boxId) {
    const input = document.querySelector(`#${boxId} input[type="file"]`);
    const preview = document.getElementById(previewId);
    const box = document.getElementById(boxId);
    const removeBtn = preview.querySelector('.btn-remove-file');

    input.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) { // 2MB max
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar',
                    text: 'Ukuran file maksimal 2MB',
                    confirmButtonColor: '#b10d14'
                });
                input.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = preview.querySelector('img');
                if (file.type.includes('image')) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                } else {
                    img.style.display = 'none';
                }
                preview.querySelector('.file-name').textContent = file.name;
                preview.querySelector('.file-size').textContent = formatFileSize(file.size);
                preview.classList.add('show');
                box.classList.add('has-file');
            };
            reader.readAsDataURL(file);
        }
    });

    removeBtn.addEventListener('click', () => {
        input.value = '';
        preview.classList.remove('show');
        box.classList.remove('has-file');
    });
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

setupFileUpload('pas_foto', 'previewPasFoto', 'uploadPasFoto');
setupFileUpload('foto_ktp', 'previewKtp', 'uploadKtp');
setupFileUpload('kartu_keluarga', 'previewKk', 'uploadKk');
setupFileUpload('akta_kelahiran', 'previewAkta', 'uploadAkta');
setupFileUpload('kms', 'previewKms', 'uploadKms');

// Update Summary
function updateSummary() {
    const program = document.querySelector('input[name="program"]:checked');
    const programText = program ? program.parentElement.querySelector('h5').textContent : '-';
    document.getElementById('summaryProgram').textContent = programText;

    const jenisPendaftaran = document.querySelector('input[name="jenis_pendaftaran"]:checked');
    const jenisText = jenisPendaftaran ? jenisPendaftaran.nextElementSibling.textContent : '-';
    document.getElementById('summaryJenisPendaftaran').textContent = jenisText;

    document.getElementById('summaryNamaSiswa').textContent = document.querySelector('[name="nama_siswa"]').value || '-';
    document.getElementById('summaryNikSiswa').textContent = document.querySelector('[name="nik_siswa"]').value || '-';

    const tempatLahir = document.querySelector('[name="tempat_lahir"]').value || '';
    const tanggalLahir = document.querySelector('[name="tanggal_lahir"]').value || '';
    const ttl = tempatLahir && tanggalLahir ? `${tempatLahir}, ${formatDate(tanggalLahir)}` : '-';
    document.getElementById('summaryTtlSiswa').textContent = ttl;

    document.getElementById('summaryUsiaSiswa').textContent = document.querySelector('[name="usia_anak"]').value || '-';
    const jenisKelamin = document.querySelector('input[name="jenis_kelamin"]:checked');
    document.getElementById('summaryJenisKelamin').textContent = jenisKelamin ? (jenisKelamin.value === 'L' ? 'Laki-laki' : 'Perempuan') : '-';
    document.getElementById('summaryAlamat').textContent = document.querySelector('[name="alamat"]').value || '-';

    document.getElementById('summaryNamaAyah').textContent = document.querySelector('[name="nama_ayah"]').value || '-';
    document.getElementById('summaryPekerjaanAyah').textContent = document.querySelector('[name="pekerjaan_ayah"]').value || '-';
    document.getElementById('summaryNamaIbu').textContent = document.querySelector('[name="nama_ibu"]').value || '-';
    document.getElementById('summaryPekerjaanIbu').textContent = document.querySelector('[name="pekerjaan_ibu"]').value || '-';
    document.getElementById('summaryHpOrtu').textContent = document.querySelector('[name="hp_ortu"]').value || '-';

    const dokumenContainer = document.getElementById('summaryDokumen');
    dokumenContainer.innerHTML = '';

    const dokumenList = [
        { name: 'Pas Foto', input: 'pas_foto' },
        { name: 'Foto KTP', input: 'foto_ktp' },
        { name: 'Kartu Keluarga', input: 'kartu_keluarga' },
        { name: 'Akta Kelahiran', input: 'akta_kelahiran' },
        { name: 'KMS', input: 'kms' }
    ];

    dokumenList.forEach(dok => {
        const input = document.querySelector(`[name="${dok.input}"]`);
        if (input && input.files.length > 0) {
            const col = document.createElement('div');
            col.className = 'col-md-6 mb-2';
            col.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <span>${dok.name}: <strong>${input.files[0].name}</strong></span>
                </div>
            `;
            dokumenContainer.appendChild(col);
        }
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
}

// Form Submit
document.getElementById('registrationForm').addEventListener('submit', (e) => {
    if (!document.getElementById('agreementCheck').checked) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Persetujuan Diperlukan',
            text: 'Anda harus menyetujui pernyataan sebelum mengirim formulir',
            confirmButtonColor: '#b10d14'
        });
    }
});

// Input Validation
document.addEventListener('DOMContentLoaded', function() {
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
            }, false);
        }
    }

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
            }, false);
        }
    }

    setupNumericWithMax('nik_siswa', 16);
    setupLettersOnly('nama_siswa');
    setupLettersOnly('tempat_lahir');
    setupLettersOnly('nama_ayah');
    setupLettersOnly('nama_ibu');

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

    // Tahun Ajaran
    const tahunSekarang = new Date().getFullYear();
    const tahunDepan = tahunSekarang + 1;
    const elTahun = document.getElementById('tahun-ajaran');
    if (elTahun) {
        elTahun.innerText = `Tahun Ajaran ${tahunSekarang}/${tahunDepan}`;
    }
});
