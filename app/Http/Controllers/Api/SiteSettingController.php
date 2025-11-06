<?php

namespace App\Http\Controllers\Api;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SiteSettingController extends Controller
{
    public function show()
    {
        $setting = SiteSetting::first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Setting situs tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'favicon' => $setting->favicon ? asset('storage/' . $setting->favicon) : null,
            ]
        ], 200);
    }
}
