<div class="detail-user-card">
    <div class="detail-header">
        <div class="detail-avatar">
            {{ strtoupper(substr($user->nama, 0, 2)) }}
        </div>
        <div class="detail-name">{{ $user->nama }}</div>
        <div class="detail-email">{{ $user->email }}</div>
    </div>

    <div class="detail-body">
        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-user-tag"></i> Role
            </div>
            <div class="detail-value">
                @if($user->role == 'kepsek')
                    <span class="badge-detail kepsek"><i class="fas fa-user-tie"></i> Kepala Sekolah</span>
                @elseif($user->role == 'guru')
                    <span class="badge-detail guru"><i class="fas fa-chalkboard-teacher"></i> Guru</span>
                @else
                    <span class="badge-detail ortu"><i class="fas fa-user-friends"></i> Orang Tua</span>
                @endif
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-id-card"></i> NIK
            </div>
            <div class="detail-value">{{ $user->nik ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-phone"></i> No. HP
            </div>
            <div class="detail-value">{{ $user->no_hp ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-map-marker-alt"></i> Alamat
            </div>
            <div class="detail-value">{{ $user->alamat ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-check-circle"></i> Status Profil
            </div>
            <div class="detail-value">
                @if($user->isProfileComplete())
                    <span class="badge-detail complete"><i class="fas fa-check-circle"></i> Lengkap</span>
                @else
                    <span class="badge-detail incomplete"><i class="fas fa-exclamation-circle"></i> Belum Lengkap</span>
                @endif
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-calendar-alt"></i> Terdaftar
            </div>
            <div class="detail-value">{{ $user->created_at->format('d F Y, H:i') }} WIB</div>
        </div>

        @if($user->email_verified_at)
        <div class="detail-row">
            <div class="detail-label">
                <i class="fas fa-envelope-check"></i> Verifikasi Email
            </div>
            <div class="detail-value">
                <span class="text-success"><i class="fas fa-check-circle"></i> Terverifikasi pada {{ $user->email_verified_at->format('d F Y') }}</span>
            </div>
        </div>
        @endif
    </div>
</div>
