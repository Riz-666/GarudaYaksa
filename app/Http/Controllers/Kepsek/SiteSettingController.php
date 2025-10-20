<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteSettingController extends Controller
{
    /**
     * Display the site setting form.
     */
    public function index()
    {
        // Ambil setting pertama (asumsi hanya ada 1 row)
        $setting = SiteSetting::first();

        return view('kepsek.site-setting.index', compact('setting'));
    }

    /**
     * Update the site setting.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:150',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:100',
            'telp' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'youtube' => 'nullable|url|max:100',
            'tiktok' => 'nullable|url|max:100',
            'instagram' => 'nullable|url|max:100',
            'jam_operasional' => 'nullable|string|max:100',
            'peta_embed' => 'nullable|string|max:500', // <-- Validasi diubah
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'favicon' => 'nullable|mimes:ico,png|max:1024',
        ]);

        // Ambil atau buat setting baru
        $setting = SiteSetting::firstOrNew();

        // Update data teks
        $setting->nama_sekolah = $request->nama_sekolah;
        $setting->alamat = $request->alamat;
        $setting->email = $request->email;
        $setting->telp = $request->telp;
        $setting->whatsapp = $request->whatsapp;
        $setting->youtube = $request->youtube;
        $setting->tiktok = $request->tiktok;
        $setting->instagram = $request->instagram;
        $setting->jam_operasional = $request->jam_operasional;
        $setting->peta_embed = $request->peta_embed;
        $setting->meta_description = $request->meta_description;
        $setting->meta_keywords = $request->meta_keywords;

        // Ekstrak Latitude dan Longitude dari URL Google Maps
        $coordinates = $this->extractCoordinatesFromUrl($request->peta_embed);
        $setting->latitude = $coordinates['latitude'] ?? null;
        $setting->longitude = $coordinates['longitude'] ?? null;

        \Log::info('Processing Site Setting Update', [
            'original_logo' => $setting->logo,
            'original_favicon' => $setting->favicon,
            'has_logo_file' => $request->hasFile('logo'),
            'has_favicon_file' => $request->hasFile('favicon'),
            'new_peta_embed' => $request->peta_embed,
            'extracted_coords' => $coordinates,
        ]);

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            \Log::info('Logo file detected:', ['original_name' => $request->file('logo')->getClientOriginalName(), 'size' => $request->file('logo')->getSize()]);
            // Hapus logo lama jika ada
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                \Log::info('Deleting old logo:', ['path' => $setting->logo]);
                Storage::disk('public')->delete($setting->logo);
            }

            // Upload logo baru
            $logoPath = $request->file('logo')->store('site-setting/logo', 'public');
            \Log::info('New logo stored at:', ['path' => $logoPath]);
            $setting->logo = $logoPath;
        } else {
            \Log::info('No logo file uploaded this time.');
        }

        // Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            \Log::info('Favicon file detected:', ['original_name' => $request->file('favicon')->getClientOriginalName(), 'size' => $request->file('favicon')->getSize()]);
            // Hapus favicon lama jika ada
            if ($setting->favicon && Storage::disk('public')->exists($setting->favicon)) {
                \Log::info('Deleting old favicon:', ['path' => $setting->favicon]);
                Storage::disk('public')->delete($setting->favicon);
            }

            // Upload favicon baru
            $faviconPath = $request->file('favicon')->store('site-setting/favicon', 'public');
            \Log::info('New favicon stored at:', ['path' => $faviconPath]);
            $setting->favicon = $faviconPath;
        } else {
            \Log::info('No favicon file uploaded this time.');
        }

        \Log::info('About to save setting model.', ['model_data' => $setting->toArray()]);

        $setting->save();

        \Log::info('Site Setting saved successfully.', ['id' => $setting->id, 'logo' => $setting->logo, 'favicon' => $setting->favicon]);

        return redirect()->route('kepsek.site-setting.index')
                         ->with('success', 'Pengaturan website berhasil diperbarui!');
    }

    /**
     * Remove logo or favicon
     */
    public function removeImage(Request $request)
    {
        $request->validate([
            'type' => 'required|in:logo,favicon'
        ]);

        $setting = SiteSetting::first();

        if ($setting) {
            $type = $request->type;

            if ($setting->$type && Storage::disk('public')->exists($setting->$type)) {
                Storage::disk('public')->delete($setting->$type);
                $setting->$type = null;
                $setting->save();

                return response()->json([
                    'success' => true,
                    'message' => ucfirst($type) . ' berhasil dihapus.'
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus gambar.'
        ], 400);
    }

    /**
     * Extract latitude and longitude from Google Maps URL
     */
    private function extractCoordinatesFromUrl($url)
    {
        $latitude = null;
        $longitude = null;

        if ($url && (Str::contains($url, 'google.com/maps') || Str::contains($url, 'google.co.id/maps'))) {
            // Pola regex untuk mengambil latitude dan longitude dari URL
            // Contoh URL: .../@-6.5887248,106.7942897,14z/...
            // Atau: .../place/.../@-6.5887248,106.7942897,14z/...
            // Atau: .../data=!3m1!1e3!2m2!1svideo!2s!4e0!3m5!1s0x2e69c79a8db06383:0x9b49849613ceb6d9!8m2!3d-6.5567313!4d106.8619162...
            // Kita fokus pada pola yang mengandung @lat,lng,z
            if (preg_match('/@(-?\d+\.?\d*),(-?\d+\.?\d*),/', $url, $matches)) {
                $latitude = floatval($matches[1]);
                $longitude = floatval($matches[2]);
            }
            // Jika pola @lat,lng,z tidak ditemukan, coba cari pola !3dlat!4dlng
            elseif (preg_match('/!3d(-?\d+\.?\d*)!4d(-?\d+\.?\d*)/', $url, $matches)) {
                $latitude = floatval($matches[1]);
                $longitude = floatval($matches[2]);
            }
        }

        return [
            'latitude' => $latitude,
            'longitude' => $longitude
        ];
    }
}
