// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    initDataTable();
    setupTambahHandler();
    setupEditHandler();
});

// ========== DATATABLE SETUP ==========
function initDataTable() {
    $('#tabelBiaya').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        pageLength: 10,
        order: [[4, 'desc']],
        columnDefs: [{ orderable: false, targets: [0, 5] }]
    });
}

// ========== TAMBAH DATA ==========
function setupTambahHandler() {
    const formTambah = document.getElementById('formTambahBiaya');
    if (!formTambah) return;

    formTambah.addEventListener('submit', async function(e) {
        e.preventDefault();
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const formData = new FormData(formTambah);

        try {
            const res = await fetch(window.BiayaConfig.routes.store, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();

            if (data.message) {
                $('#modalTambahBiaya').modal('hide');
                formTambah.reset();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    confirmButtonColor: '#b10d14'
                }).then(() => location.reload());
            }
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan.',
                confirmButtonColor: '#b10d14'
            });
        }
    });
}

// ========== EDIT DATA ==========
function setupEditHandler() {
    window.editBiaya = async function(id) {
        const res = await fetch(`${window.BiayaConfig.routes.base}/${id}/edit`);
        const data = await res.json();

        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_program').value = data.program;
        document.getElementById('edit_jenis_biaya').value = data.jenis_biaya;
        document.getElementById('edit_nominal').value = data.nominal;
        $('#modalEditBiaya').modal('show');
    };

    const formEdit = document.getElementById('formEditBiaya');
    if (formEdit) {
        formEdit.addEventListener('submit', async function(e) {
            e.preventDefault();
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const id = document.getElementById('edit_id').value;
            const formData = new FormData(formEdit);

            try {
                const res = await fetch(`${window.BiayaConfig.routes.base}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'X-HTTP-Method-Override': 'PUT',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (data.message) {
                    $('#modalEditBiaya').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#b10d14'
                    }).then(() => location.reload());
                }
            } catch {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan.',
                    confirmButtonColor: '#b10d14'
                });
            }
        });
    }
}

// ========== DELETE DATA ==========
window.deleteBiaya = function(id, label) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    Swal.fire({
        title: 'Hapus Biaya?',
        html: `Yakin hapus <strong>${label}</strong>?<br><small>Data akan dipindahkan ke tempat sampah.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b10d14',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            const res = await fetch(`${window.BiayaConfig.routes.base}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
            });
            const data = await res.json();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonColor: '#b10d14'
            }).then(() => location.reload());
        }
    });
};
