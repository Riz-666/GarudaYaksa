<div class="staff-detail-content">
    <div class="staff-detail-header">
        <div class="staff-detail-photo">
            @if($guruStaff->foto)
                <img src="{{ asset('storage/' . $guruStaff->foto) }}" alt="{{ $guruStaff->nama }}">
            @else
                <div class="staff-photo-placeholder">
                    {{ strtoupper(substr($guruStaff->nama, 0, 2)) }}
                </div>
            @endif
        </div>
        <div class="staff-detail-info">
            <h3>{{ $guruStaff->nama }}</h3>
            <p><u>NIP. {{ $guruStaff->nip }}</u></p>
            <div class="staff-detail-jabatan">
                @if(str_contains(strtolower($guruStaff->jabatan), 'kepala'))
                    <span class="badge badge-kepsek">
                        <i class="fas fa-user-tie"></i> {{ $guruStaff->jabatan }}
                    </span>
                @elseif(str_contains(strtolower($guruStaff->jabatan), 'guru'))
                    <span class="badge badge-guru">
                        <i class="fas fa-chalkboard-teacher"></i> {{ $guruStaff->jabatan }}
                    </span>
                @else
                    <span class="badge badge-staff">
                        <i class="fas fa-users-cog"></i> {{ $guruStaff->jabatan }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="staff-detail-body">
        @if($guruStaff->kualifikasi)
        <div class="detail-item">
            <label><i class="fas fa-graduation-cap"></i> Kualifikasi Pendidikan</label>
            <p>{{ $guruStaff->kualifikasi }}</p>
        </div>
        @endif

        @if($guruStaff->deskripsi)
        <div class="detail-item">
            <label><i class="fas fa-align-left"></i> Deskripsi</label>
            <p>{{ $guruStaff->deskripsi }}</p>
        </div>
        @endif

        <div class="detail-item">
            <label><i class="fas fa-sort-numeric-up"></i> Urutan Tampil</label>
            <p>{{ $guruStaff->urutan_tampil }}</p>
        </div>

        <div class="detail-item">
            <label><i class="fas fa-calendar"></i> Ditambahkan</label>
            <p>{{ $guruStaff->created_at->format('d M Y H:i') }}</p>
        </div>

        @if($guruStaff->updated_at != $guruStaff->created_at)
        <div class="detail-item">
            <label><i class="fas fa-sync-alt"></i> Terakhir Diubah</label>
            <p>{{ $guruStaff->updated_at->format('d M Y H:i') }}</p>
        </div>
        @endif
    </div>
</div>
