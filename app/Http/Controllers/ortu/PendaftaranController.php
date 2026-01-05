<?php

namespace App\Http\Controllers\Ortu;

use \Barryvdh\DomPDF\Facade\Pdf;
use \Notification;
use App\Http\Controllers\Controller;
use App\Models\DokumenPendaftaran;
use App\Models\GuruStaff;
use App\Models\Pendaftaran;
use App\Models\SiteSetting;
use App\Models\User;
use App\Notifications\NewRegistrationNotification;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())
            ->with('dokumen')
            ->orderBy('created_at', 'desc')
            ->get();

        // ✅ Hitung sisa kuota
        $pendingCount = Pendaftaran::where('user_id', Auth::id())
            ->whereIn('status', ['diajukan', 'diproses'])
            ->count();

        $hasReachedMax = $pendingCount >= 3;

        // ✅ REDIRECT JIKA SUDAH MENCAPAI BATAS MAKSIMAL
        if ($hasReachedMax) {
            return redirect()->route('ortu.dashboard')
                ->with('swal_title', 'Batas Maksimal Pendaftaran Tercapai!')
                ->with('swal_text', 'Anda sudah memiliki 3 pendaftaran yang sedang diproses. Harap tunggu hingga salah satu pendaftaran diterima atau ditolak untuk dapat membuat pendaftaran baru.')
                ->with('swal_icon', 'warning')
                ->with('swal_confirmButtonText', 'Mengerti');
        }

        return view('ortu.pendaftaran.pendaftaran', compact('pendaftaran', 'hasReachedMax', 'pendingCount'));
    }

    // Store Data
    public function store(Request $request)
    {

        // ✅ Cek kuota pendaftaran
        if ($this->hasReachedMaxPendaftaran(Auth::id())) {
            return redirect()->back()
                ->with('swal_title', 'Batas Maksimal Tercapai!')
                ->with('swal_text', 'Anda sudah memiliki 3 pendaftaran yang sedang diproses. Harap tunggu hingga salah satu pendaftaran diterima atau ditolak.')
                ->with('swal_icon', 'warning');
        }
        // Validasi
        $validator = Validator::make($request->all(), [
            // ... (validasi tetap sama) ...
            'program' => 'required|in:kb_a,kb_b,tk_a,tk_b',
            'jenis_pendaftaran' => 'required|in:baru,pindahan,naik_kelas',
            'nama_siswa' => 'required|string|max:100',
            'nik_siswa' => 'required|string|max:20|unique:pendaftaran,nik_siswa',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'usia_anak' => 'required|integer|min:2|max:7',
            'jenis_kelamin' => 'required|in:L,P',
            'anak_ke' => 'nullable|integer|min:1',
            'tinggi_badan' => 'nullable|integer',
            'berat_badan' => 'nullable|integer',
            'golongan_darah' => 'nullable|in:A,B,AB,O',
            'alamat' => 'required|string',
            'catatan_khusus' => 'nullable|string',
            'nama_ayah' => 'required|string|max:100',
            'ttl_ayah' => 'required|date',
            'pendidikan_ayah' => 'required|string|max:100',
            'pekerjaan_ayah' => 'required|string|max:100',
            'penghasilan_ayah' => 'nullable|numeric',
            'nama_ibu' => 'required|string|max:100',
            'ttl_ibu' => 'required|date',
            'pendidikan_ibu' => 'required|string|max:100',
            'pekerjaan_ibu' => 'required|string|max:100',
            'penghasilan_ibu' => 'nullable|numeric',
            'hp_ortu' => 'required|string|max:20',
            'no_hp_darurat' => 'nullable|string|max:20',
            'pas_foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'foto_ktp' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
            'kartu_keluarga' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
            'akta_kelahiran' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
            'kms' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'nik_siswa.unique' => 'NIK sudah terdaftar dalam sistem.',
            'pas_foto.required' => 'Pas foto wajib diupload.',
            'foto_ktp.required' => 'Foto KTP wajib diupload.',
            'kartu_keluarga.required' => 'Kartu Keluarga wajib diupload.',
            'akta_kelahiran.required' => 'Akta Kelahiran wajib diupload.',
            '*.max' => 'Ukuran file maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();

            // Format error messages dengan icon
            $formattedErrors = array_map(function($error) {
                return '<i class="fas fa-times-circle text-danger"></i> ' . $error;
            }, array_slice($errors, 0, 8));

            $errorList = implode('<br>', $formattedErrors);
            $moreErrors = count($errors) > 8 ? '<br><i class="fas fa-ellipsis-h"></i> <em>dan ' . (count($errors) - 8) . ' kesalahan lainnya</em>' : '';

            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('swal_error_validation', true)
                ->with('swal_error_list', $errorList . $moreErrors);
        }

        DB::beginTransaction();

        try {
            // Gabungkan Tempat, Tanggal Lahir
            $ttl = $request->tempat_lahir . ', ' . \Carbon\Carbon::parse($request->tanggal_lahir)->format('d F Y');

            // Simpan Data Pendaftaran
            $pendaftaran = Pendaftaran::create([
                'tahun_ajaran' => date('Y'),
                'user_id' => Auth::id(),
                'program' => $request->program,
                'jenis_pendaftaran' => $request->jenis_pendaftaran,
                'nama_siswa' => $request->nama_siswa,
                'nik_siswa' => $request->nik_siswa,
                'ttl_siswa' => $ttl,
                'usia_anak' => $request->usia_anak,
                'jenis_kelamin' => $request->jenis_kelamin,
                'anak_ke' => $request->anak_ke,
                'tinggi_badan' => $request->tinggi_badan,
                'berat_badan' => $request->berat_badan,
                'golongan_darah' => $request->golongan_darah,
                'alamat' => $request->alamat,
                'catatan_khusus' => $request->catatan_khusus,
                'nama_ayah' => $request->nama_ayah,
                'ttl_ayah' => $request->ttl_ayah,
                'pendidikan_ayah' => $request->pendidikan_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'penghasilan_ayah' => $request->penghasilan_ayah,
                'nama_ibu' => $request->nama_ibu,
                'ttl_ibu' => $request->ttl_ibu,
                'pendidikan_ibu' => $request->pendidikan_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'penghasilan_ibu' => $request->penghasilan_ibu,
                'hp_ortu' => $request->hp_ortu,
                'no_hp_darurat' => $request->no_hp_darurat,
                'status' => 'diajukan',
            ]);

            // Base path untuk private storage
            $basePath = "private/pendaftaran/{$pendaftaran->id}";

            // Upload dan Simpan Dokumen ke Private Storage
            $dokumenData = ['pendaftaran_id' => $pendaftaran->id];

            if ($request->hasFile('pas_foto')) {
                $dokumenData['pas_foto'] = $request->file('pas_foto')
                    ->store("{$basePath}/pas_foto", 'local');
            }

            if ($request->hasFile('foto_ktp')) {
                $dokumenData['foto_ktp'] = $request->file('foto_ktp')
                    ->store("{$basePath}/ktp", 'local');
            }

            if ($request->hasFile('kartu_keluarga')) {
                $dokumenData['kartu_keluarga'] = $request->file('kartu_keluarga')
                    ->store("{$basePath}/kk", 'local');
            }

            if ($request->hasFile('akta_kelahiran')) {
                $dokumenData['akta_kelahiran'] = $request->file('akta_kelahiran')
                    ->store("{$basePath}/akta", 'local');
            }

            if ($request->hasFile('kms')) {
                $dokumenData['kms'] = $request->file('kms')
                    ->store("{$basePath}/kms", 'local');
            }

            DokumenPendaftaran::create($dokumenData);

            // 🔥 KIRIM NOTIFIKASI KE KEPSEK VIA FCM
            try {
                $fcmService = new FcmService();
                $kepseks = User::where('role', 'kepsek')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($kepseks)) {
                    $fcmService->sendToMultipleUsers(
                        $kepseks,
                        'Pendaftaran Baru 📝',
                        "Pendaftaran baru dari web: {$pendaftaran->nama_siswa}",
                        [
                            'type' => 'new_pendaftaran',
                            'pendaftaran_id' => (string) $pendaftaran->id,
                            'source' => 'web',
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::error('FCM notification gagal (pendaftaran web): ' . $e->getMessage());
            }

            DB::commit();

            return redirect()->route('ortu.formulir.index')
                ->with('swal_title', 'Pendaftaran Berhasil!')
                ->with('swal_text', 'Nomor Pendaftaran: ' . $pendaftaran->no_pendaftaran . '. Silakan tunggu verifikasi dari pihak KB - TK Garuda Yaksa.')
                ->with('swal_icon', 'success');

        } catch (\Exception $e) {
            DB::rollBack();

            // Hapus file jika ada error
            if (isset($pendaftaran->id)) {
                Storage::disk('local')->deleteDirectory("private/pendaftaran/{$pendaftaran->id}");
            }

            Log::error('Pendaftaran Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return redirect()->back()
                ->withInput()
                ->with('swal_title', 'Terjadi Kesalahan!')
                ->with('swal_text', 'Gagal menyimpan data: ' . $e->getMessage())
                ->with('swal_icon', 'error');
        }
    }

    // Detail Pendaftaran
    public function show($id)
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())
            ->with('dokumen')
            ->findOrFail($id);

        return view('ortu.pendaftaran.show', compact('pendaftaran'));
    }

    // Status Pendaftaran
    public function status(Request $request) // Tambahkan $request
{
    $query = Pendaftaran::where('user_id', Auth::id())
        ->with('dokumen');

    // Tambahkan pencarian berdasarkan nama siswa
    if ($request->filled('search')) {
        $searchTerm = $request->input('search');
        $query->where('nama_siswa', 'like', "%{$searchTerm}%");
    }

    // Urutkan berdasarkan updated_at DESC (terbaru dulu)
    $pendaftaran = $query->orderBy('updated_at', 'desc')->get();

    // Kembalikan view dengan data dan term pencarian
    return view('ortu.pendaftaran.status', compact('pendaftaran'));
}

    // View Dokumen Private (untuk tampilkan di browser)
    public function viewDokumen($id, $jenis)
    {
        // Validasi jenis dokumen
        $allowedTypes = ['pas_foto', 'foto_ktp', 'kartu_keluarga', 'akta_kelahiran', 'kms'];
        if (!in_array($jenis, $allowedTypes)) {
            return redirect()->back()->with('error', 'Jenis Dokumen Tidak Valid.');
        }

        // Ambil pendaftaran milik user yang login
        $pendaftaran = Pendaftaran::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('dokumen')
            ->firstOrFail();

        // Cek apakah dokumen ada
        if (!$pendaftaran->dokumen || !$pendaftaran->dokumen->$jenis) {
            return redirect()->back()->with('error', 'Dokumen Tidak Ditemukan.');
        }

        $filePath = $pendaftaran->dokumen->$jenis;

        // Cek apakah file exist di storage
        if (!Storage::disk('local')->exists($filePath)) {
            return redirect()->back()->with('error', 'Dokumen Tidak Di Temukan.');
        }

        // Get file content
        $file = Storage::disk('local')->get($filePath);
        $mimeType = Storage::disk('local')->mimeType($filePath);

        // Return response untuk view di browser
        return response($file, 200)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . basename($filePath) . '"');
    }

    // Download Dokumen Private
    public function downloadDokumen($id, $jenis)
    {
        // Validasi jenis dokumen
        $allowedTypes = ['pas_foto', 'foto_ktp', 'kartu_keluarga', 'akta_kelahiran', 'kms'];
        if (!in_array($jenis, $allowedTypes)) {
            return redirect()->back()->with('error', 'Jenis Dokumen Tidak Valid.');
        }

        // Ambil pendaftaran milik user yang login
        $pendaftaran = Pendaftaran::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('dokumen')
            ->firstOrFail();

        // Cek apakah dokumen ada
        if (!$pendaftaran->dokumen || !$pendaftaran->dokumen->$jenis) {
            return redirect()->back()->with('error', 'Dokumen Tidak Di Temukan.');
        }

        $filePath = $pendaftaran->dokumen->$jenis;

        // Cek apakah file exist di storage
        if (!Storage::disk('local')->exists($filePath)) {
            return redirect()->back()->with('error', 'Dokumen Tidak Di Temukan.');
        }

        // Get original filename
        $originalName = basename($filePath);

        // Buat nama file yang lebih deskriptif
        $namaJenis = str_replace('_', ' ', ucwords($jenis));
        $downloadName = "{$namaJenis}_{$pendaftaran->nama_siswa}_{$originalName}";

        // Return download response
        return Storage::disk('local')->download($filePath, $downloadName);
    }


    // Tambahkan method ini di PendaftaranController.php

/**
 * Edit Pendaftaran - Show Form
 */
public function edit($id)
{
    $pendaftaran = Pendaftaran::where('user_id', Auth::id())
        ->with('dokumen')
        ->findOrFail($id);

    if ($pendaftaran->status !== 'diajukan') {
        return redirect()->route('ortu.status')
            ->with('swal_title', 'Tidak Dapat Diedit!')
            ->with('swal_text', 'Pendaftaran yang sudah diproses tidak dapat diedit.')
            ->with('swal_icon', 'warning');
    }

    $dokumen = $pendaftaran->dokumen;

    // --- Bagian Baru: Pisahkan ttl_siswa ---
    $tempat_lahir = null;
    $tanggal_lahir = null;

    if (!empty($pendaftaran->ttl_siswa)) {
        $ttl_parts = explode(',', $pendaftaran->ttl_siswa, 2);
        if (count($ttl_parts) >= 2) {
            $tempat_lahir = trim($ttl_parts[0]);
            $tanggal_lahir_raw = trim($ttl_parts[1]);

            try {
                $tanggal_lahir = \Carbon\Carbon::parse($tanggal_lahir_raw)->format('Y-m-d');
            } catch (\Exception $e) {
                $tanggal_lahir = null;
            }
        }
    }
    // ----------------------------------------

    // --- Bagian Baru: Konversi ttl_ayah dan ttl_ibu ke format Y-m-d ---
    $ttl_ayah_date = null;
    $ttl_ibu_date = null;

    if (!empty($pendaftaran->ttl_ayah)) {
        try {
            // Asumsi ttl_ayah disimpan dalam format "d F Y" atau format lain yang bisa di-parse
            $ttl_ayah_date = \Carbon\Carbon::parse($pendaftaran->ttl_ayah)->format('Y-m-d');
        } catch (\Exception $e) {
            $ttl_ayah_date = null;
        }
    }

    if (!empty($pendaftaran->ttl_ibu)) {
        try {
            // Asumsi ttl_ibu disimpan dalam format "d F Y" atau format lain yang bisa di-parse
            $ttl_ibu_date = \Carbon\Carbon::parse($pendaftaran->ttl_ibu)->format('Y-m-d');
        } catch (\Exception $e) {
            $ttl_ibu_date = null;
        }
    }
    // ----------------------------------------

    return view('ortu.pendaftaran.edit-pendaftaran', compact(
        'pendaftaran',
        'dokumen',
        'tempat_lahir',
        'tanggal_lahir',
        'ttl_ayah_date', // Gunakan ini di view
        'ttl_ibu_date'   // Gunakan ini di view
    ));
}

/**
 * Update Pendaftaran
 */
public function update(Request $request, $id)
{
    // Ambil pendaftaran milik user yang login
    $pendaftaran = Pendaftaran::where('user_id', Auth::id())
        ->with('dokumen')
        ->findOrFail($id);

    // Cek apakah masih bisa diedit
    if ($pendaftaran->status !== 'diajukan') {
        return redirect()->route('ortu.status')
            ->with('swal_title', 'Tidak Dapat Diedit!')
            ->with('swal_text', 'Pendaftaran yang sudah diproses tidak dapat diedit.')
            ->with('swal_icon', 'warning');
    }

    // Validasi
    $validator = Validator::make($request->all(), [
        // Program
        'program' => 'required|in:kb_a,kb_b,tk_a,tk_b',
        'jenis_pendaftaran' => 'required|in:baru,pindahan,naik_kelas',

        // Data Siswa
        'nama_siswa' => 'required|string|max:100',
        'nik_siswa' => 'required|string|max:20|unique:pendaftaran,nik_siswa,' . $id,
        'tempat_lahir' => 'required|string|max:50',
        'tanggal_lahir' => 'required|date',
        'usia_anak' => 'required|integer|min:2|max:7',
        'jenis_kelamin' => 'required|in:L,P',
        'anak_ke' => 'nullable|integer|min:1',
        'tinggi_badan' => 'nullable|integer',
        'berat_badan' => 'nullable|integer',
        'golongan_darah' => 'nullable|in:A,B,AB,O',
        'alamat' => 'required|string',
        'catatan_khusus' => 'nullable|string',

        // Data Orang Tua
        'nama_ayah' => 'required|string|max:100',
        'ttl_ayah' => 'required|date',
        'pendidikan_ayah' => 'required|string|max:100',
        'pekerjaan_ayah' => 'required|string|max:100',
        'penghasilan_ayah' => 'nullable|numeric',

        'nama_ibu' => 'required|string|max:100',
        'ttl_ibu' => 'required|date',
        'pendidikan_ibu' => 'required|string|max:100',
        'pekerjaan_ibu' => 'required|string|max:100',
        'penghasilan_ibu' => 'nullable|numeric',

        'hp_ortu' => 'required|string|max:20',
        'no_hp_darurat' => 'nullable|string|max:20',

        // Dokumen (nullable karena opsional saat edit)
        'pas_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'foto_ktp' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        'kartu_keluarga' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        'akta_kelahiran' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        'kms' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
    ], [
        'nik_siswa.unique' => 'NIK sudah terdaftar dalam sistem.',
        'pas_foto.required' => 'Pas foto wajib diupload.',
        'foto_ktp.required' => 'Foto KTP wajib diupload.',
        'kartu_keluarga.required' => 'Kartu Keluarga wajib diupload.',
        'akta_kelahiran.required' => 'Akta Kelahiran wajib diupload.',
        '*.max' => 'Ukuran file maksimal 2MB.',
        'program.required' => 'Program pendidikan wajib dipilih',
        'jenis_pendaftaran.required' => 'Jenis pendaftaran wajib dipilih',
        'nama_siswa.required' => 'Nama lengkap anak wajib diisi',
    ]);

    if ($validator->fails()) {
        $errors = $validator->errors()->all();

        // Format error messages dengan icon
        $formattedErrors = array_map(function($error) {
            return '<i class="fas fa-times-circle text-danger"></i> ' . $error;
        }, array_slice($errors, 0, 10));

        $errorList = implode('<br>', $formattedErrors);
        $moreErrors = count($errors) > 10 ? '<br><i class="fas fa-ellipsis-h"></i> <em>dan ' . (count($errors) - 10) . ' kesalahan lainnya</em>' : '';

        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('swal_error_validation', true)
            ->with('swal_error_list', $errorList . $moreErrors);
    }

    DB::beginTransaction();

    try {
        // Gabungkan Tempat, Tanggal Lahir
        $ttl = $request->tempat_lahir . ', ' . \Carbon\Carbon::parse($request->tanggal_lahir)->format('d F Y');

        // Update Data Pendaftaran
        $pendaftaran->update([
            'program' => $request->program,
            'jenis_pendaftaran' => $request->jenis_pendaftaran,
            'nama_siswa' => $request->nama_siswa,
            'nik_siswa' => $request->nik_siswa,
            'ttl_siswa' => $ttl,
            'usia_anak' => $request->usia_anak,
            'jenis_kelamin' => $request->jenis_kelamin,
            'anak_ke' => $request->anak_ke,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'golongan_darah' => $request->golongan_darah,
            'alamat' => $request->alamat,
            'catatan_khusus' => $request->catatan_khusus,
            'nama_ayah' => $request->nama_ayah,
            'ttl_ayah' => $request->ttl_ayah,
            'pendidikan_ayah' => $request->pendidikan_ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'penghasilan_ayah' => $request->penghasilan_ayah,
            'nama_ibu' => $request->nama_ibu,
            'ttl_ibu' => $request->ttl_ibu,
            'pendidikan_ibu' => $request->pendidikan_ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'penghasilan_ibu' => $request->penghasilan_ibu,
            'hp_ortu' => $request->hp_ortu,
            'no_hp_darurat' => $request->no_hp_darurat,
        ]);

        // Base path untuk private storage
        $basePath = "private/pendaftaran/{$pendaftaran->id}";

        // Ambil atau buat dokumen record
        $dokumen = $pendaftaran->dokumen ?? new DokumenPendaftaran(['pendaftaran_id' => $pendaftaran->id]);

        // Update Dokumen (hanya jika ada file baru)
        if ($request->hasFile('pas_foto')) {
            // Hapus file lama jika ada
            if ($dokumen->pas_foto && Storage::disk('local')->exists($dokumen->pas_foto)) {
                Storage::disk('local')->delete($dokumen->pas_foto);
            }
            // Upload file baru
            $dokumen->pas_foto = $request->file('pas_foto')
                ->store("{$basePath}/pas_foto", 'local');
        }

        if ($request->hasFile('foto_ktp')) {
            if ($dokumen->foto_ktp && Storage::disk('local')->exists($dokumen->foto_ktp)) {
                Storage::disk('local')->delete($dokumen->foto_ktp);
            }
            $dokumen->foto_ktp = $request->file('foto_ktp')
                ->store("{$basePath}/ktp", 'local');
        }

        if ($request->hasFile('kartu_keluarga')) {
            if ($dokumen->kartu_keluarga && Storage::disk('local')->exists($dokumen->kartu_keluarga)) {
                Storage::disk('local')->delete($dokumen->kartu_keluarga);
            }
            $dokumen->kartu_keluarga = $request->file('kartu_keluarga')
                ->store("{$basePath}/kk", 'local');
        }

        if ($request->hasFile('akta_kelahiran')) {
            if ($dokumen->akta_kelahiran && Storage::disk('local')->exists($dokumen->akta_kelahiran)) {
                Storage::disk('local')->delete($dokumen->akta_kelahiran);
            }
            $dokumen->akta_kelahiran = $request->file('akta_kelahiran')
                ->store("{$basePath}/akta", 'local');
        }

        if ($request->hasFile('kms')) {
            if ($dokumen->kms && Storage::disk('local')->exists($dokumen->kms)) {
                Storage::disk('local')->delete($dokumen->kms);
            }
            $dokumen->kms = $request->file('kms')
                ->store("{$basePath}/kms", 'local');
        }

        // Simpan dokumen
        $dokumen->save();

        DB::commit();

        return redirect()->route('ortu.status')
            ->with('swal_title', 'Berhasil Diperbarui!')
            ->with('swal_text', 'Data pendaftaran berhasil diperbarui.')
            ->with('swal_icon', 'success');

    } catch (\Exception $e) {
        DB::rollBack();

        // LOG ERROR untuk debugging
        Log::error('Update Pendaftaran Error: ' . $e->getMessage());
        Log::error('Stack Trace: ' . $e->getTraceAsString());

        return redirect()->back()
            ->withInput()
            ->with('swal_title', 'Terjadi Kesalahan!')
            ->with('swal_text', 'Gagal memperbarui data: ' . $e->getMessage())
            ->with('swal_icon', 'error');
    }
}

    public function destroy($id)
{
    $pendaftaran = Pendaftaran::where('user_id', Auth::id())->findOrFail($id);

    // Cek apakah bisa dihapus
    if ($pendaftaran->status != 'diajukan') {
        return redirect()->route('ortu.formulir.index')
            ->with('swal_title', 'Tidak Dapat Dihapus!')
            ->with('swal_text', 'Pendaftaran yang sudah diproses tidak dapat dihapus.')
            ->with('swal_icon', 'warning');
    }

    DB::beginTransaction();

    try {
        // Hapus direktori dokumen secara keseluruhan
        $basePath = "private/pendaftaran/{$pendaftaran->id}";
        if (Storage::disk('local')->exists($basePath)) {
            Storage::disk('local')->deleteDirectory($basePath);
        }

        // Hapus record dokumen dari database (PERMANENT)
        if ($pendaftaran->dokumen) {
            $pendaftaran->dokumen->forceDelete(); // Force delete, bukan delete()
        }

        // Hapus record pendaftaran (PERMANENT)
        $pendaftaran->forceDelete(); // Force delete, bukan delete()

        DB::commit();

        return redirect()->route('ortu.status')
            ->with('swal_title', 'Berhasil Dihapus!')
            ->with('swal_text', 'Data pendaftaran berhasil dihapus.')
            ->with('swal_icon', 'success');

    } catch (\Exception $e) {
        DB::rollBack();

        // Log error untuk debugging
        Log::error('Delete Pendaftaran Error: ' . $e->getMessage());
        Log::error('Stack Trace: ' . $e->getTraceAsString());

        return redirect()->back()
            ->with('swal_title', 'Terjadi Kesalahan!')
            ->with('swal_text', 'Gagal menghapus data: ' . $e->getMessage())
            ->with('swal_icon', 'error');
    }
}

/**
 * Download Surat Penerimaan (untuk status diterima)
 */
public function downloadSuratPenerimaan($id)
    {
        // Ambil pendaftaran milik user yang login
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())
            ->with('dokumen')
            ->findOrFail($id);

        // Cek apakah status sudah diterima
        if ($pendaftaran->status !== 'diterima') {
            return redirect()->route('ortu.status')
                ->with('swal_title', 'Tidak Dapat Diunduh!')
                ->with('swal_text', 'Surat penerimaan hanya tersedia untuk pendaftaran yang sudah diterima.')
                ->with('swal_icon', 'warning');
        }

        // Ambil site setting
        $siteSetting = SiteSetting::first(); // Ganti dengan SiteSetting::first() jika hanya satu record

        // Ambil data Kepala Sekolah dari tabel guru_staff
        // Query ini mencari berbagai variasi nama jabatan Kepala Sekolah
        $kepalaSekolah = GuruStaff::where(function($query) {
                $query->where('jabatan', 'Kepala Sekolah')
                      ->orWhere('jabatan', 'LIKE', '%Kepala Sekolah%')
                      ->orWhere('jabatan', 'LIKE', '%kepala sekolah%')
                      ->orWhere('jabatan', 'LIKE', '%KEPALA SEKOLAH%');
            })
            ->first();

        // Jika tidak ada kepala sekolah, gunakan data default
        if (!$kepalaSekolah) {
            $kepalaSekolah = (object) [
                'nama' => 'Nama Kepala Sekolah, S.Pd',
                'nip' => '123456789012345678'
            ];
        }

        // Load view untuk PDF, sertakan $siteSetting dan $kepalaSekolah
        $pdf = Pdf::loadView('ortu.pendaftaran.bukti_penerimaan', [
            'pendaftaran' => $pendaftaran,
            'siteSetting' => $siteSetting, // Tambahkan ini
            'kepalaSekolah' => $kepalaSekolah // Tambahkan ini
        ]);

        // Set paper size dan orientation
        $pdf->setPaper('A4', 'portrait');

        // Generate filename
        $filename = 'Surat_Penerimaan_' . $pendaftaran->no_pendaftaran . '_' . str_replace(' ', '_', $pendaftaran->nama_siswa) . '.pdf';

        // Download PDF
        return $pdf->download($filename);
    }

/**
 * View/Preview Surat Penerimaan di Browser
 */
public function viewSuratPenerimaan($id)
{
    // Ambil pendaftaran milik user yang login
    $pendaftaran = Pendaftaran::where('user_id', Auth::id())
        ->with('dokumen')
        ->findOrFail($id);

    // Cek apakah status sudah diterima
    if ($pendaftaran->status !== 'diterima') {
        return redirect()->route('ortu.status')
            ->with('swal_title', 'Tidak Dapat Dilihat!')
            ->with('swal_text', 'Surat penerimaan hanya tersedia untuk pendaftaran yang sudah diterima.')
            ->with('swal_icon', 'warning');
    }

    // Ambil site setting
    $siteSetting = SiteSetting::first();

    // Ambil data Kepala Sekolah dari tabel guru_staff
    // Query ini mencari berbagai variasi nama jabatan Kepala Sekolah
    $kepalaSekolah = GuruStaff::where(function($query) {
            $query->where('jabatan', 'Kepala Sekolah')
                  ->orWhere('jabatan', 'LIKE', '%Kepala Sekolah%')
                  ->orWhere('jabatan', 'LIKE', '%kepala sekolah%')
                  ->orWhere('jabatan', 'LIKE', '%KEPALA SEKOLAH%');
        })
        ->first();

    // Jika tidak ada kepala sekolah, gunakan data default
    if (!$kepalaSekolah) {
        $kepalaSekolah = (object) [
            'nama' => 'Nama Kepala Sekolah, S.Pd',
            'nip' => '123456789012345678'
        ];
    }

    // Load view untuk PDF
    $pdf = Pdf::loadView('ortu.pendaftaran.bukti_penerimaan', [
        'pendaftaran' => $pendaftaran,
        'siteSetting' => $siteSetting,
        'kepalaSekolah' => $kepalaSekolah
    ]);

    // Set paper size dan orientation
    $pdf->setPaper('A4', 'portrait');

    // Stream PDF (tampilkan di browser)
    return $pdf->stream('Surat_Penerimaan_' . $pendaftaran->no_pendaftaran . '.pdf');
}

private function hasReachedMaxPendaftaran($userId)
{
    $count = Pendaftaran::where('user_id', $userId)
        ->whereIn('status', ['diajukan', 'diproses'])
        ->count();

    return $count >= 3;
}
}
