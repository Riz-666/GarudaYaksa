// public/js/kepsek/site-setting/site-setting.js

document.addEventListener('DOMContentLoaded', function() {
    console.log('Site Setting scripts loading...');

    // Logo Upload Preview
    const logoArea = document.getElementById('logoUploadArea');
    const logoInput = document.getElementById('logoInput');

    if (logoArea && logoInput) {
        logoArea.addEventListener('click', function(e) {
            // Cegah trigger multiple times
            if (e.target.tagName !== 'INPUT') {
                logoInput.click();
            }
        });

        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            console.log('Logo file selected:', file); // DEBUG

            if (file) {
                if (file.size > 2 * 1024 * 1024) { // 2MB
                    logoInput.value = ''; // Reset input
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar!',
                        text: 'Ukuran file maksimal 2MB',
                        confirmButtonColor: '#b10d14'
                    });
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    // Update preview tanpa menghapus input
                    const existingPreview = document.getElementById('logoPreview');
                    if (existingPreview) {
                        existingPreview.src = e.target.result;
                    } else {
                        // Buat preview baru tapi JANGAN hapus input
                        const imgHtml = `
                            <img src="${e.target.result}" alt="Logo" class="preview-image" id="logoPreview">
                            <div class="upload-overlay">
                                <i class="fas fa-camera"></i>
                                <p>Ubah Logo</p>
                            </div>
                        `;
                        logoArea.insertAdjacentHTML('afterbegin', imgHtml);
                        // Sembunyikan placeholder
                        const placeholder = logoArea.querySelector('.upload-placeholder');
                        if (placeholder) placeholder.style.display = 'none';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Favicon Upload Preview
    const faviconArea = document.getElementById('faviconUploadArea');
    const faviconInput = document.getElementById('faviconInput');

    if (faviconArea && faviconInput) {
        faviconArea.addEventListener('click', function(e) {
            if (e.target.tagName !== 'INPUT') {
                faviconInput.click();
            }
        });

        faviconInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            console.log('Favicon file selected:', file); // DEBUG

            if (file) {
                if (file.size > 1 * 1024 * 1024) { // 1MB
                    faviconInput.value = '';
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar!',
                        text: 'Ukuran file maksimal 1MB',
                        confirmButtonColor: '#b10d14'
                    });
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const existingPreview = document.getElementById('faviconPreview');
                    if (existingPreview) {
                        existingPreview.src = e.target.result;
                    } else {
                        const imgHtml = `
                            <img src="${e.target.result}" alt="Favicon" class="preview-image" id="faviconPreview">
                            <div class="upload-overlay">
                                <i class="fas fa-camera"></i>
                                <p>Ubah Favicon</p>
                            </div>
                        `;
                        faviconArea.insertAdjacentHTML('afterbegin', imgHtml);
                        const placeholder = faviconArea.querySelector('.upload-placeholder');
                        if (placeholder) placeholder.style.display = 'none';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Form Submit with Validation
    const form = document.getElementById('formSiteSetting');
    if (form) {
        form.addEventListener('submit', function(e) {
            const namaSekolah = document.querySelector('input[name="nama_sekolah"]').value;

            if (!namaSekolah.trim()) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Lengkap!',
                    text: 'Nama sekolah harus diisi',
                    confirmButtonColor: '#b10d14'
                });
                return;
            }

            // Show loading
            Swal.fire({
                title: 'Menyimpan...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        });
    }

    // Akses data koordinat dari variabel global yang disisipkan di view
    // Pastikan variabel window.mapCoordinates disetel di view sebelum script ini dimuat
    if (window.mapCoordinates) {
        console.log('Map Coordinates loaded:', window.mapCoordinates);
        // Contoh penggunaan di JavaScript untuk Leaflet (Opsional, untuk debugging)
        // console.log(mapCoordinates);
    } else {
        console.warn('Map coordinates not found in window.mapCoordinates');
    }

    console.log('All site-setting functions loaded successfully');
});
