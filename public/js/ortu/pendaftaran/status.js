// Status Pendaftaran Page - External JS
document.addEventListener('DOMContentLoaded', function() {
    initDownloadButtons();
});

/**
 * Download Surat Penerimaan - Trigger Swal Confirmation
 */
function downloadSuratPenerimaan(id) {
    Swal.fire({
        title: 'Download Surat Penerimaan',
        text: 'Surat penerimaan akan diunduh dalam format PDF',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Download',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#b10d14',
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect ke route download
            window.location.href = `/ortu/formulir/${id}/download-surat`;
        }
    });
}

/**
 * Initialize Download Button Event Listeners
 */
function initDownloadButtons() {
    document.querySelectorAll('.btn-download').forEach(button => {
        button.addEventListener('click', function(e) {
            console.log('Downloading surat penerimaan...');
        });
    });
}
