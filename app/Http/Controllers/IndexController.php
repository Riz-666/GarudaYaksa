<?php

// app/Http/Controllers/IndexController.php

namespace App\Http\Controllers;

use App\Models\Galeri; // Pastikan model Gallery ada
use App\Models\SiteSetting; // Asumsi kamu punya model SiteSetting
use App\Models\Testimoni;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $siteSetting = SiteSetting::first();
        $galleries = Galeri::where('status', 'disetujui')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Tambahkan ini
        $testimonials = Testimoni::featured()
            ->with(['user', 'pendaftaran'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('index', compact('siteSetting', 'galleries', 'testimonials'));
    }
}
