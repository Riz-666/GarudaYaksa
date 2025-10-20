@extends('ortu.ortu-layouts.ortu-app')
<title>@yield('title', 'Berikan Testimoni | '. $siteSetting->nama_sekolah)</title>
@section('css')
    <link rel="stylesheet" href="{{ asset('css/ortu/testimoni/testimoni.css') }}">
@endsection
@section('page-title', 'Berikan Testimoni')
@section('ortu-body')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2 class="mb-1">Berikan Testimoni</h2>
                        <p class="text-muted mb-0">Bagikan pengalaman Anda bersama {{ $siteSetting->nama_sekolah }}</p>
                    </div>
                    <a href="{{ route('ortu.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Form Column -->
            <div class="col-lg-8">
                <!-- Info Banner -->
                <div class="info-banner">
                    <div class="info-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="info-content">
                        <h5>Mengapa Testimoni Penting?</h5>
                        <p class="mb-0">Testimoni Anda akan membantu orang tua lain dalam memilih pendidikan terbaik untuk
                            buah hati mereka. Ceritakan pengalaman positif Anda!</p>
                    </div>
                </div>

                <!-- Testimoni Form Card -->
                <div class="testimoni-card">
                    <div class="testimoni-card-header">
                        <i class="fas fa-comment-dots"></i>
                        <h5>Form Testimoni</h5>
                    </div>
                    <div class="testimoni-card-body">
                        <form id="testimoniForm" action="{{ route('ortu.testimoni.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="form-label required">Nama Orang Tua</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->nama }}" disabled>
                                <input type="hidden" name="nama_ortu" value="{{ Auth::user()->nama }}"> <!-- Kirim nama sebagai hidden input -->
                                <small class="form-text">Nama ini diambil dari akun Anda.</small>
                            </div>

                            <!-- Pilih Pendaftaran -->
                            <div class="form-group">
                                <label class="form-label required">Pilih Data Siswa</label>
                                <select name="pendaftaran_id" id="pendaftaranSelect"
                                    class="form-select @error('pendaftaran_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($pendaftaranList as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('pendaftaran_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_siswa }} - {{ $item->program_name }}
                                            ({{ $item->no_pendaftaran }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('pendaftaran_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text">Pilih siswa yang ingin Anda berikan testimoni</small>
                            </div>

                            <!-- Testimoni -->
                            <div class="form-group">
                                <label class="form-label required">Testimoni Anda</label>
                                <textarea name="isi" id="testimoniText" class="form-control @error('isi') is-invalid @enderror" rows="8"
                                    placeholder="Ceritakan pengalaman Anda dengan {{ $siteSetting->nama_sekolah }}..." required minlength="50" maxlength="1000">{{ old('isi') }}</textarea>
                                <div class="char-counter">
                                    <span id="charCount">0</span> / 1000 karakter (Min: 50)
                                </div>
                                @error('isi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text">
                                    <i class="fas fa-lightbulb"></i>
                                    Tips: Ceritakan tentang kualitas pengajaran, fasilitas, guru, atau perkembangan anak
                                    Anda
                                </small>
                            </div>

                            <!-- Privacy Notice -->
                            <div class="privacy-notice">
                                <i class="fas fa-shield-alt"></i>
                                <div>
                                    <strong>Catatan Privasi:</strong>
                                    <p class="mb-0">Testimoni Anda akan ditinjau oleh admin sebelum dipublikasikan. Kami
                                        akan menjaga privasi data pribadi Anda.</p>
                                </div>
                            </div>

                            <!-- Agreement Checkbox -->
                            <div class="form-check agreement-check">
                                <input class="form-check-input" type="checkbox" id="agreementCheck" required>
                                <label class="form-check-label" for="agreementCheck">
                                    Saya menyetujui bahwa testimoni ini benar dan dapat dipublikasikan oleh KB - TK Garuda
                                    Yaksa untuk keperluan promosi dan informasi.
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-actions">
                                <button type="reset" class="btn-reset">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button type="submit" class="btn-submit" id="btnSubmit">
                                    <i class="fas fa-paper-plane"></i> Kirim Testimoni
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Tips Card -->
                <div class="tips-card">
                    <div class="tips-header">
                        <i class="fas fa-lightbulb"></i>
                        <h5>Tips Menulis Testimoni</h5>
                    </div>
                    <div class="tips-body">
                        <div class="tip-item">
                            <div class="tip-number">1</div>
                            <div class="tip-content">
                                <h6>Jujur & Spesifik</h6>
                                <p>Ceritakan pengalaman nyata dan spesifik yang Anda alami</p>
                            </div>
                        </div>
                        <div class="tip-item">
                            <div class="tip-number">2</div>
                            <div class="tip-content">
                                <h6>Fokus pada Manfaat</h6>
                                <p>Jelaskan manfaat atau perubahan positif yang Anda rasakan</p>
                            </div>
                        </div>
                        <div class="tip-item">
                            <div class="tip-number">3</div>
                            <div class="tip-content">
                                <h6>Gunakan Bahasa Sopan</h6>
                                <p>Sampaikan dengan bahasa yang baik dan mudah dipahami</p>
                            </div>
                        </div>
                        <div class="tip-item">
                            <div class="tip-number">4</div>
                            <div class="tip-content">
                                <h6>Lengkap & Detail</h6>
                                <p>Berikan informasi yang cukup detail (minimal 50 karakter)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Example Card -->
                <div class="example-card">
                    <div class="example-header">
                        <i class="fas fa-quote-left"></i>
                        <h5>Contoh Testimoni</h5>
                    </div>
                    <div class="example-body">
                        <p class="example-text">
                            "Saya sangat puas dengan pelayanan dan kualitas pengajaran di {{ $siteSetting->nama_sekolah }}.
                            Anak saya menunjukkan perkembangan yang pesat, baik dari segi akademik maupun sosial.
                            Guru-gurunya sangat ramah dan profesional. Terima kasih!"
                        </p>
                        <div class="example-author">
                            <strong>- Ibu Siti, Orang Tua TK A</strong>
                        </div>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="stats-card">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">{{ $totalTestimoni ?? 0 }}</div>
                            <div class="stat-label">Total Testimoni</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character Counter
        const testimoniText = document.getElementById('testimoniText');
        const charCount = document.getElementById('charCount');

        testimoniText.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;

            if (length < 50) {
                charCount.style.color = '#dc3545';
            } else if (length >= 50 && length < 1000) {
                charCount.style.color = '#28a745';
            } else {
                charCount.style.color = '#ffc107';
            }
        });

        // Update char count on load
        charCount.textContent = testimoniText.value.length;


        ratingInputs.forEach(input => {
            input.addEventListener('change', function() {
                ratingText.textContent = ratingTexts[this.value];
                ratingText.style.color = this.value >= 4 ? '#28a745' : (this.value == 3 ? '#ffc107' :
                    '#dc3545');
            });
        });

        // Form Validation
        const form = document.getElementById('testimoniForm');
        const btnSubmit = document.getElementById('btnSubmit');

        form.addEventListener('submit', function(e) {
            const pendaftaran = document.getElementById('pendaftaranSelect').value;
            const rating = document.querySelector('input[name="rating"]:checked');
            const isi = testimoniText.value.trim();
            const agreement = document.getElementById('agreementCheck').checked;

            if (!pendaftaran) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Siswa Belum Dipilih',
                    text: 'Silakan pilih data siswa terlebih dahulu',
                    confirmButtonColor: '#b10d14'
                });
                return false;
            }

            if (!rating) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Rating Belum Dipilih',
                    text: 'Silakan berikan rating kepuasan Anda',
                    confirmButtonColor: '#b10d14'
                });
                return false;
            }

            if (isi.length < 50) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Testimoni Terlalu Singkat',
                    text: 'Testimoni minimal 50 karakter. Saat ini: ' + isi.length + ' karakter',
                    confirmButtonColor: '#b10d14'
                });
                return false;
            }

            if (!agreement) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Persetujuan Diperlukan',
                    text: 'Anda harus menyetujui persyaratan sebelum mengirim testimoni',
                    confirmButtonColor: '#b10d14'
                });
                return false;
            }

            // Disable button
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        });

        // Preview on select change
        document.getElementById('pendaftaranSelect').addEventListener('change', function() {
            if (this.value) {
                const selectedText = this.options[this.selectedIndex].text;
                console.log('Testimoni untuk: ' + selectedText);
            }
        });
    </script>
@endsection
