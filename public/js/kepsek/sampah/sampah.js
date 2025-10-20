$(document).ready(function() {
            let tables = {};

            // Inisialisasi tabel pertama
            initTable('pendaftaran');

            // Ganti tab → init/reload tabel
            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).data('bs-target').substring(1);
                if (!tables[target]) {
                    initTable(target);
                } else {
                    tables[target].ajax.reload(null, false);
                }
            });

            function initTable(type) {
                if (tables[type]) {
                    tables[type].destroy();
                }

                let deletedAtColumnIndex = type === 'staff' ? 5 : 6;

                tables[type] = $(`#table-${type}`).DataTable({
                    ajax: {
                        url: `/kepsek/sampah/${type}`,
                        dataSrc: ''
                    },
                    columns: getColumns(type),
                    responsive: true,
                    pageLength: 10,
                    order: [
                        [deletedAtColumnIndex, 'desc']
                    ],
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                    }
                });
            }

            function getColumns(type) {
                const actionColumn = {
                    data: null,
                    orderable: false,
                    className: 'text-center',
                    render: function(data, t, row) {
                        return `
                    <div class="action-buttons">
                        <button class="btn-action view restore-btn" data-type="${type}" data-id="${row.id}" title="Restore">
                            <i class="fas fa-undo"></i>
                        </button>
                        <button class="btn-action delete delete-btn" data-type="${type}" data-id="${row.id}" title="Hapus Permanen">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                    }
                };

                // Tambahkan helper function di awal script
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

                switch (type) {
                    case 'pendaftaran':
                        return [{
                                data: null,
                                render: (d, t, r, m) => m.row + 1 + m.settings._iDisplayStart
                            },
                            {
                                data: 'no_pendaftaran',
                                render: d => `<span class="badge bg-info">${d}</span>`
                            },
                            {
                                data: 'nama_siswa'
                            },
                            {
                                data: 'program_name'
                            },
                            {
                                data: 'tahun_ajaran'
                            },
                            {
                                data: 'status',
                                render: d => {
                                    let cls = 'bg-secondary';
                                    if (d === 'disetujui') cls = 'bg-success';
                                    else if (d === 'ditolak') cls = 'bg-danger';
                                    else if (['pending', 'diproses'].includes(d)) cls = 'bg-warning';
                                    return `<span class="badge ${cls}">${d}</span>`;
                                }
                            },
                            {
                                data: 'deleted_at'
                            },
                            actionColumn
                        ];
                    case 'users':
                        return [{
                                data: null,
                                render: (d, t, r, m) => m.row + 1 + m.settings._iDisplayStart
                            },
                            {
                                data: 'nama',
                                render: (d) => escapeHtml(d)
                            },
                            {
                                data: 'email',
                                render: (d) => escapeHtml(d)
                            },
                            {
                                data: 'role',
                                render: d => `<span class="badge bg-primary">${escapeHtml(d)}</span>`
                            },
                            {
                                data: 'no_hp',
                                render: (d) => escapeHtml(d || '')
                            },
                            {
                                data: 'deleted_at'
                            },
                            actionColumn
                        ];
                    case 'staff':
                        return [{
                                data: null,
                                render: (data, tableType, row, meta) => meta.row + 1 + meta.settings
                                    ._iDisplayStart
                            },
                            {
                                data: 'foto',
                                orderable: false,
                                render: function(data) {
                                    // data adalah object dengan struktur: { is_html: boolean, content: string }
                                    // ATAU bisa jadi string path (untuk backward compatibility)

                                    if (!data) {
                                        return '<div style="width:40px;height:40px;background:#ccc;border-radius:50%;"></div>';
                                    }

                                    // Jika backend mengirim object dengan flag is_html
                                    if (typeof data === 'object' && data.is_html !== undefined) {
                                        if (data.is_html) {
                                            // Ini adalah HTML (placeholder/avatar), render langsung
                                            return data.content;
                                        } else {
                                            // Ini adalah path file, render sebagai img
                                            const safePath = escapeHtml(data.content);
                                            return `<img src="${safePath}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;" alt="Foto">`;
                                        }
                                    }

                                    // Backward compatibility: jika data adalah string
                                    if (typeof data === 'string') {
                                        // Cek apakah sudah dimulai dengan <
                                        if (data.trim().startsWith('<')) {
                                            // Mungkin HTML placeholder dari backend yang sudah aman
                                            // Tapi tetap validate minimal
                                            if (data.includes('onerror') || data.includes('onclick') || data
                                                .includes('onload')) {
                                                // Ada event handler → XSS attempt, escape!
                                                return escapeHtml(data);
                                            }
                                            // Render as HTML (assumed safe from backend)
                                            return data;
                                        } else {
                                            // Path file, render sebagai img
                                            const safePath = escapeHtml(data);
                                            return `<img src="${safePath}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;" alt="Foto">`;
                                        }
                                    }

                                    // Fallback
                                    return '<div style="width:40px;height:40px;background:#ccc;border-radius:50%;"></div>';
                                }
                            },
                            {
                                data: 'nama',
                                render: (data) => escapeHtml(data)
                            },
                            {
                                data: 'jabatan',
                                render: (data) => escapeHtml(data)
                            },
                            {
                                data: 'kualifikasi',
                                render: (data) => escapeHtml(data || '')
                            },
                            {
                                data: 'deleted_at'
                            },
                            actionColumn
                        ];
                    case 'kalender':
                        return [{
                                data: null,
                                render: (d, t, r, m) => m.row + 1 + m.settings._iDisplayStart
                            },
                            {
                                data: 'judul_acara',
                                render: (d, t, r) =>
                                    `<span class="badge" style="background-color:${escapeHtml(r.warna_label)}">${escapeHtml(d)}</span>`
                            },
                            {
                                data: 'lokasi',
                                render: (d) => escapeHtml(d)
                            },
                            {
                                data: 'tanggal_mulai'
                            },
                            {
                                data: 'tanggal_selesai'
                            },
                            {
                                data: 'deleted_at'
                            },
                            actionColumn
                        ];
                }
            }

            // === EVENT DELEGATION ===
            $(document).on('click', '.restore-btn', function() {
                const type = $(this).data('type');
                const id = $(this).data('id');
                restoreData(type, id);
            });

            $(document).on('click', '.delete-btn', function() {
                const type = $(this).data('type');
                const id = $(this).data('id');
                permanentDelete(type, id);
            });

            // === FUNGSI UTAMA ===
            function restoreData(type, id) {
                const validTypes = ['pendaftaran', 'users', 'staff', 'kalender'];
                if (!validTypes.includes(type)) {
                    Swal.fire('Error', 'Tipe data tidak valid: ' + type, 'error');
                    return;
                }

                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Apakah Anda yakin ingin mengembalikan data ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Kembalikan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/kepsek/sampah/${type}/${id}/restore`,
                            method: 'POST',
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message ||
                                        'Data berhasil dikembalikan',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                if (tables[type]) tables[type].ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                const msg = xhr.responseJSON?.message ||
                                    'Gagal mengembalikan data';
                                Swal.fire('Gagal!', msg, 'error');
                            }
                        });
                    }
                });
            }

            function permanentDelete(type, id) {
                const validTypes = ['pendaftaran', 'users', 'staff', 'kalender'];
                if (!validTypes.includes(type)) {
                    Swal.fire('Error', 'Tipe data tidak valid: ' + type, 'error');
                    return;
                }

                Swal.fire({
                    title: 'Peringatan!',
                    text: "Data yang dihapus permanen tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Permanen!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/kepsek/sampah/${type}/${id}/force-delete`,
                            method: 'DELETE',
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message ||
                                        'Data berhasil dihapus permanen',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                if (tables[type]) tables[type].ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                const msg = xhr.responseJSON?.message || 'Gagal menghapus data';
                                Swal.fire('Gagal!', msg, 'error');
                            }
                        });
                    }
                });
            }

            window.emptyTrash = function(type) {
                const validTypes = ['pendaftaran', 'users', 'staff', 'kalender'];
                if (!validTypes.includes(type)) {
                    Swal.fire('Error', 'Tipe tidak valid: ' + type, 'error');
                    return;
                }

                Swal.fire({
                    title: 'Kosongkan Sampah?',
                    text: `Yakin ingin mengosongkan semua data terhapus di kategori "${type}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Kosongkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/kepsek/sampah/${type}/empty`,
                            method: 'DELETE',
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message ||
                                        'Sampah berhasil dikosongkan',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                if (tables[type]) tables[type].ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                const msg = xhr.responseJSON?.message ||
                                    'Gagal mengosongkan sampah';
                                Swal.fire('Gagal!', msg, 'error');
                            }
                        });
                    }
                });
            };

            window.emptyAllTrash = function() {
                Swal.fire({
                    title: 'Kosongkan SEMUA Sampah?',
                    text: 'Tindakan ini tidak bisa dibatalkan!',
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus Semua!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/kepsek/sampah/empty-all',
                            method: 'DELETE',
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message ||
                                        'Semua sampah berhasil dikosongkan',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                Object.keys(tables).forEach(k => {
                                    if (tables[k]) tables[k].ajax.reload(null,
                                        false);
                                });
                            },
                            error: function(xhr) {
                                const msg = xhr.responseJSON?.message ||
                                    'Gagal mengosongkan semua sampah';
                                Swal.fire('Gagal!', msg, 'error');
                            }
                        });
                    }
                });
            };
        });
