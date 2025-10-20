<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\GuruStaff;
use App\Models\Fasilitas; // Tambahkan ini

class ProfileController extends Controller
{
    public function index()
    {
        $siteSetting = SiteSetting::first();

        // Ambil Kepala Sekolah
        $kepalaSekolah = GuruStaff::where('jabatan', 'Kepala Sekolah')
            ->orWhere('jabatan', 'LIKE', '%Kepala%')
            ->first();

        // Ambil Struktur Organisasi (urutkan berdasarkan urutan_tampil)
        $strukturOrganisasi = GuruStaff::orderBy('urutan_tampil', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil Fasilitas dari database
        $fasilitas = Fasilitas::orderBy('created_at', 'desc')->get();

        return view('profile', compact('siteSetting', 'kepalaSekolah', 'strukturOrganisasi', 'fasilitas'));
    }
}
