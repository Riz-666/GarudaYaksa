/**
 * Input Filter Module - Handle form input restrictions
 * Numeric only, Letters only, etc.
 */

export function setupInputFilters() {
    // ===== HANYA ANGKA (Nomor) =====
    setupNumericOnly('nik_siswa'); // Will be overridden by setupNumericWithMax
    setupNumericOnly('tinggi_badan');
    setupNumericOnly('berat_badan');
    setupNumericOnly('hp_ortu');
    setupNumericOnly('no_hp_darurat');
    setupNumericOnly('penghasilan_ayah');
    setupNumericOnly('penghasilan_ibu');

    // ===== HANYA HURUF & SPASI =====
    setupLettersOnly('nama_siswa');
    setupLettersOnly('tempat_lahir');
    setupLettersOnly('nama_ayah');
    setupLettersOnly('nama_ibu');

    // ===== SPESIAL CASES =====
    setupNumericWithMax('nik_siswa', 16); // NIK: 16 digit
    setupUsiaAnak(); // Usia Anak: 2-7, 1 digit
    setupAnakKe(); // Anak Ke: 1-99, 2 digit max
}

/**
 * Hanya Angka (Nomor)
 */
function setupNumericOnly(fieldName) {
    const input = document.querySelector(`[name="${fieldName}"]`);
    if (!input) return;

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

/**
 * Hanya Huruf & Spasi
 */
function setupLettersOnly(fieldName) {
    const input = document.querySelector(`[name="${fieldName}"]`);
    if (!input) return;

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

/**
 * Hanya Angka Dengan Batas Panjang
 */
function setupNumericWithMax(fieldName, maxLength) {
    const input = document.querySelector(`[name="${fieldName}"]`);
    if (!input) return;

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

/**
 * Usia Anak (2-7 Tahun, 1 Digit)
 */
function setupUsiaAnak() {
    const input = document.querySelector('[name="usia_anak"]');
    if (!input) return;

    input.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 1) {
            this.value = this.value.slice(0, 1);
        }
        if (this.value && (parseInt(this.value) < 2 || parseInt(this.value) > 7)) {
            this.value = '';
        }
    });
}

/**
 * Anak Ke (Max 2 Digit = 1-99)
 */
function setupAnakKe() {
    const input = document.querySelector('[name="anak_ke"]');
    if (!input) return;

    input.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 2) {
            this.value = this.value.slice(0, 2);
        }
        if (this.value && parseInt(this.value) < 1) {
            this.value = '';
        }
    });
}
