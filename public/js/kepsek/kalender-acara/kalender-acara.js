// public/js/kepsek/kalender-acara/kalender-acara.js

// Ambil CSRF token dari meta tag
const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Fungsi untuk menampilkan toast
function showToast(type, message) {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        console.error('Toast container tidak ditemukan');
        return;
    }

    const toastId = 'toast-' + Date.now();
    const bgColor = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-info');

    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgColor} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    const toastElement = document.getElementById(toastId);
    const bsToast = new bootstrap.Toast(toastElement, {
        delay: 5000
    });
    bsToast.show();

    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

// Toggle lokasi field
function toggleLokasiField(type) {
    const select = document.getElementById(`jenisLokasi${type.charAt(0).toUpperCase() + type.slice(1)}`);
    const manualInput = document.getElementById(`lokasi${type.charAt(0).toUpperCase() + type.slice(1)}Manual`);
    const linkInput = document.getElementById(`lokasi${type.charAt(0).toUpperCase() + type.slice(1)}Link`);

    if (!select || !manualInput || !linkInput) {
        console.error(`Elemen toggle untuk ${type} tidak ditemukan`);
        return;
    }

    if (select.value === 'manual') {
        manualInput.classList.remove('d-none');
        linkInput.classList.add('d-none');
        manualInput.name = 'lokasi';
        manualInput.disabled = false;
        linkInput.name = '';
        linkInput.disabled = true;
    } else {
        manualInput.classList.add('d-none');
        linkInput.classList.remove('d-none');
        manualInput.name = '';
        manualInput.disabled = true;
        linkInput.name = 'lokasi';
        linkInput.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Kalender Acara scripts loading...');

    toggleLokasiField('tambah');

    // Ambil URL dari data attribute atau hidden input di view
    // Misalnya, tambahkan ini di view blade kamu di body atau head:
    // <script> window.EVENTS_URL = "{{ route('kepsek.kalender-acara.events') }}"; window.BASE_URL = "/kepsek/kalender-acara"; </script>
    // Atau simpan di elemen HTML:
    const eventsUrlElement = document.querySelector('[data-events-url]');
    const baseUrlElement = document.querySelector('[data-base-url]');

    const eventsUrl = eventsUrlElement ? eventsUrlElement.dataset.eventsUrl : window.EVENTS_URL;
    const baseUrl = baseUrlElement ? baseUrlElement.dataset.baseUrl : window.BASE_URL;

    if (!eventsUrl || !baseUrl) {
        console.error('Events URL atau Base URL tidak ditemukan. Pastikan disetel di view.');
        return;
    }

    console.log('📍 Events URL:', eventsUrl);
    console.log('📍 Base URL:', baseUrl);

    // Inisialisasi FullCalendar
    var calendarEl = document.getElementById('calendar');
    if (!calendarEl) {
        console.error('Calendar element #calendar tidak ditemukan.');
        return;
    }

    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'id',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: {
            url: eventsUrl, // Dari inline script atau elemen
            failure: function(error) {
                console.error('❌ FULLCALENDAR ERROR:', error);
                console.error('Response:', error.response);
                console.error('XHR:', error.xhr);

                let errorMsg = 'Gagal memuat acara dari server.';
                if (error.xhr && error.xhr.responseJSON && error.xhr.responseJSON.error) {
                    errorMsg += ' Detail: ' + error.xhr.responseJSON.error;
                }

                showToast('error', errorMsg);
            },
            extraParams: function() {
                return {
                    search: document.getElementById('searchInput').value,
                    filter_start: document.getElementById('startDate').value,
                    filter_end: document.getElementById('endDate').value
                };
            }
        },
        eventClick: function(info) {
            if (!info.event.id) {
                console.warn('Event tanpa ID (kemungkinan libur nasional)');
                return;
            }

            fetch(`${baseUrl}/${info.event.id}`)
                .then(response => {
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    return response.text();
                })
                .then(html => {
                    document.getElementById('detailAcaraContent').innerHTML = html;
                    new bootstrap.Modal(document.getElementById('modalDetailAcara')).show();
                })
                .catch(error => {
                    console.error('❌ Error fetching detail:', error);
                    showToast('error', 'Gagal memuat detail acara.');
                });
        },
        eventDidMount: function(info) {
            info.el.setAttribute('title', info.event.title);
        }
    });

    calendar.render();

    // Search & Filter
    const searchInput = document.getElementById('searchInput');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');

    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                console.log('🔍 Search:', searchInput.value);
                calendar.refetchEvents();
            }, 500);
        });
    }

    if (startDate) {
        startDate.addEventListener('change', function() {
            console.log('📅 Filter start:', startDate.value);
            calendar.refetchEvents();
        });
    }

    if (endDate) {
        endDate.addEventListener('change', function() {
            console.log('📅 Filter end:', endDate.value);
            calendar.refetchEvents();
        });
    }

    function reloadCalendar() {
        console.log('🔄 Reloading calendar...');
        calendar.refetchEvents();
    }

    // Form Submit Tambah Acara
    const formTambahAcara = document.getElementById('formTambahAcara');
    if (formTambahAcara) {
        formTambahAcara.addEventListener('submit', function(e) {
            e.preventDefault();
            const token = getCsrfToken();
            if (!token) {
                console.error('CSRF token tidak ditemukan.');
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;

            console.log('📤 Submitting new event...');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

            fetch(baseUrl, { // Gunakan base URL untuk store
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    console.log('📥 Response status:', response.status);
                    return response.json().then(data => ({
                        status: response.status,
                        data
                    }));
                })
                .then(({
                    status,
                    data
                }) => {
                    console.log('📦 Response data:', data);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;

                    if (status === 200 && data.message) {
                        formTambahAcara.reset();
                        // Reset preview lokasi jika ada
                        const lokasiTambahLink = document.getElementById('lokasiTambahLink');
                        if (lokasiTambahLink) lokasiTambahLink.value = '';
                        bootstrap.Modal.getInstance(document.getElementById('modalTambahAcara'))
                            .hide();
                        showToast('success', data.message);
                        reloadCalendar();
                        setTimeout(() => location.reload(), 1500);
                    } else if (data.errors) {
                        console.error('❌ Validation errors:', data.errors);
                        let errorMessage = Object.values(data.errors).flat().join('\n');
                        showToast('error', errorMessage);
                    } else if (data.error) {
                        console.error('❌ Server error:', data.error);
                        showToast('error', data.error);
                    } else {
                        // Handle error umum
                        console.error('❌ Server response error:', data);
                        showToast('error', data.message || 'Terjadi kesalahan saat menyimpan data.');
                    }
                })
                .catch(error => {
                    console.error('❌ Fetch error:', error);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                    showToast('error', 'Terjadi kesalahan jaringan: ' + error.message);
                });
        });
    }

    // Edit Acara (Global function)
    window.editAcara = function(id) {
        console.log('✏️ Editing acara:', id);
        const token = getCsrfToken();
        if (!token) {
            console.error('CSRF token tidak ditemukan.');
            return;
        }

        fetch(`${baseUrl}/${id}/edit`)
            .then(response => {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.text();
            })
            .then(html => {
                document.getElementById('editAcaraContent').innerHTML = html;
                const editModal = new bootstrap.Modal(document.getElementById('modalEditAcara'));
                editModal.show();

                setTimeout(() => toggleLokasiField('edit'), 100);

                const editForm = document.getElementById('formEditAcara');
                if (editForm) {
                    editForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const formData = new FormData(this);
                        formData.append('_method', 'PUT'); // Tambahkan method override
                        const submitBtn = this.querySelector('button[type="submit"]');
                        const originalBtnText = submitBtn.innerHTML;

                        console.log('📤 Updating event:', id);
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

                        fetch(`${baseUrl}/${id}`, { // Gunakan base URL untuk update
                                method: 'POST', // Fetch tetap POST, tapi kita tambahkan _method
                                headers: {
                                    'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                                    'Accept': 'application/json'
                                },
                                body: formData
                            })
                            .then(response => {
                                console.log('📥 Response status:', response.status);
                                return response.json().then(data => ({
                                    status: response.status,
                                    data
                                }));
                            })
                            .then(({
                                status,
                                data
                            }) => {
                                console.log('📦 Response data:', data);
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalBtnText;

                                if (status === 200 && data.message) {
                                    bootstrap.Modal.getInstance(document.getElementById(
                                        'modalEditAcara')).hide();
                                    showToast('success', data.message);
                                    reloadCalendar();
                                    setTimeout(() => location.reload(), 1500);
                                } else if (data.errors) {
                                    console.error('❌ Validation errors:', data.errors);
                                    let errorMessage = Object.values(data.errors).flat()
                                        .join('\n');
                                    showToast('error', errorMessage);
                                } else if (data.error) {
                                    console.error('❌ Server error:', data.error);
                                    showToast('error', data.error);
                                } else {
                                    // Handle error umum
                                    console.error('❌ Server response error:', data);
                                    showToast('error', data.message || 'Terjadi kesalahan saat mengupdate data.');
                                }
                            })
                            .catch(error => {
                                console.error('❌ Fetch error:', error);
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalBtnText;
                                showToast('error', 'Terjadi kesalahan jaringan: ' +
                                    error.message);
                            });
                    });
                }
            })
            .catch(error => {
                console.error('❌ Error loading edit form:', error);
                showToast('error', 'Gagal memuat form edit: ' + error.message);
            });
    };

    // Fungsi untuk view detail (dipindahkan dari partial)
    window.viewDetailAcara = function(id) {
        fetch(`${baseUrl}/${id}`) // Gunakan base URL
            .then(response => {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.text();
            })
            .then(html => {
                document.getElementById('detailAcaraContent').innerHTML = html;
                new bootstrap.Modal(document.getElementById('modalDetailAcara')).show();
            })
            .catch(error => {
                console.error('❌ Error loading detail:', error);
                showToast('error', 'Gagal memuat detail acara.');
            });
    };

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

    // ========== DELETE ACARA (FIXED XSS) ==========
    window.deleteAcara = function(id, judul) {
        // Escape HTML untuk mencegah XSS
        const escapedJudul = escapeHtml(judul);

        console.log('🗑️ Deleting acara:', id);
        const token = getCsrfToken();
        if (!token) {
            console.error('CSRF token tidak ditemukan.');
            return;
        }

        Swal.fire({
            title: 'Hapus Acara?',
            html: `Apakah Anda yakin ingin menghapus <strong>"${escapedJudul}"</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b10d14',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${baseUrl}/${id}`, { // Gunakan base URL
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': token, // Gunakan fungsi getCsrfToken
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        console.log('📥 Delete response status:', response.status);
                        return response.json().then(data => ({
                            status: response.status,
                            data
                        }));
                    })
                    .then(({
                        status,
                        data
                    }) => {
                        console.log('📦 Delete response data:', data);
                        if (status === 200 && data.message) {
                            showToast('success', data.message);
                            reloadCalendar();
                            setTimeout(() => location.reload(), 1500);
                        } else if (data.error) {
                            console.error('❌ Server error:', data.error);
                            showToast('error', data.error);
                        } else {
                            // Handle error umum
                            console.error('❌ Server response error:', data);
                            showToast('error', data.message || 'Terjadi kesalahan saat menghapus data.');
                        }
                    })
                    .catch(error => {
                        console.error('❌ Delete error:', error);
                        showToast('error', 'Terjadi kesalahan saat menghapus: ' + error
                            .message);
                    });
            }
        });
    };

    console.log('All kalender-acara functions loaded successfully');
});
