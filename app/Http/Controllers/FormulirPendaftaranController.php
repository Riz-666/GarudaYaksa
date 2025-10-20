<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class FormulirPendaftaranController extends Controller
{
    /**
     * Display the formulir pendaftaran information page
     *
     * This page is for guest users to view information about the registration process
     * before they create an account or login
     */
    public function index()
    {
        // Get site settings for school name and WhatsApp contact
        $siteSetting = SiteSetting::first();

        // If no site setting exists, create default
        if (!$siteSetting) {
            $siteSetting = (object) [
                'nama_sekolah' => 'KB & TK',
                'whatsapp' => '081234567890'
            ];
        }

        return view('formulir-pendaftaran', compact('siteSetting'));
    }
}
