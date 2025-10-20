(function() {
    'use strict';

    // Toast function (bisa dipakai di halaman lain juga)
    window.showToast = function(type, message) {
        const toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            console.error('Toast container tidak ditemukan');
            return;
        }

        const toastId = 'toast-' + Date.now();
        const bgColor = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-info');

        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center text-white ${bgColor} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHTML);

        const toastElement = document.getElementById(toastId);
        const bsToast = new bootstrap.Toast(toastElement, { delay: 5000 });
        bsToast.show();

        toastElement.addEventListener('hidden.bs.toast', function() {
            this.remove();
        });
    };

    // View detail acara (dipanggil dari calendar & list)
    window.viewDetailAcara = function(id) {
        fetch(`/ortu/kalender-acara/${id}`)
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

    // Inisialisasi FullCalendar
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl) return;

        const eventsUrl = calendarEl.dataset.eventsUrl || '/ortu/kalender-acara/events';

        const calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'id',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            events: {
                url: eventsUrl,
                failure: function() {
                    console.error('Gagal memuat acara dari server.');
                    showToast('error', 'Tidak dapat memuat acara dari server.');
                }
            },
            eventClick: function(info) {
                viewDetailAcara(info.event.id);
            },
            eventDidMount: function(info) {
                info.el.setAttribute('title', info.event.title);
            }
        });

        calendar.render();
    });
})();
