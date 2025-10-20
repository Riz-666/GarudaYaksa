<?php

namespace App\Http\Controllers;

use App\Models\ProgramUnggulan;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ProgramKbTkController extends Controller
{
    /**
     * Display a listing of KB & TK programs.
     */
    public function indexKBTK(Request $request)
    {
        // Ambil site setting
        $siteSetting = SiteSetting::first();

        // Query dasar - hanya KB dan TK
        $query = ProgramUnggulan::whereIn('nama_program', ['kb', 'tk'])->orderBy('created_at', 'desc');

        // Filter berdasarkan nama_program jika ada
        if ($request->has('program') && $request->program != 'semua') {
            $query->where('nama_program', $request->program);
        }

        // Search berdasarkan judul
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%");
        }

        // Ambil data programs
        $programs = $query->get();

        // Jika request AJAX (untuk filter), return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'programs' => $programs,
                'count' => $programs->count(),
            ]);
        }

        // Return view
        return view('program.kbtk', compact('programs', 'siteSetting'));
    }

    /**
     * Get programs by type (KB/TK) - for AJAX request.
     */
    public function getByType(Request $request)
    {
        $type = $request->type;

        $query = ProgramUnggulan::orderBy('created_at', 'desc');

        if ($type === 'semua') {
            $query->whereIn('nama_program', ['kb', 'tk']);
        } else {
            $query->where('nama_program', $type);
        }

        $programs = $query->get();

        return response()->json([
            'success' => true,
            'programs' => $programs,
            'count' => $programs->count(),
        ]);
    }

    /**
     * Search KB & TK programs - for AJAX request.
     */
    public function searchKBTK(Request $request)
    {
        $search = $request->search;

        $programs = ProgramUnggulan::whereIn('nama_program', ['kb', 'tk'])
            ->where('judul', 'like', "%{$search}%")
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'programs' => $programs,
            'count' => $programs->count(),
        ]);
    }

    /**
     * Get single program detail (for modal or detail page).
     */
    public function show($id)
    {
        $program = ProgramUnggulan::findOrFail($id);

        // Jika request AJAX, return JSON
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'program' => $program,
            ]);
        }

        // Jika bukan AJAX, bisa redirect atau return view detail
        $siteSetting = SiteSetting::first();
        return view('program.detail', compact('program', 'siteSetting'));
    }
}
