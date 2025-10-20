<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\BiayaPendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BiayaPendidikanController extends Controller
{
    public function index()
    {
        $biayas = BiayaPendidikan::all(); // DataTable akan handle tampilan

        $totalKb = BiayaPendidikan::where('program', 'kb')->count();
        $totalTkA = BiayaPendidikan::where('program', 'tk_a')->count();
        $totalTkB = BiayaPendidikan::where('program', 'tk_b')->count();
        $totalBiaya = $biayas->count();

        return view('kepsek.biaya-pendidikan.index', compact(
            'biayas',
            'totalKb',
            'totalTkA',
            'totalTkB',
            'totalBiaya'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'program' => 'required|in:kb,tk_a,tk_b',
            'jenis_biaya' => 'required|in:uang_pangkal,SPP,seragam,buku,kegiatan',
            'nominal' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        BiayaPendidikan::create($request->only(['program', 'jenis_biaya', 'nominal']));

        return response()->json(['message' => 'Biaya pendidikan berhasil ditambahkan.']);
    }

    public function edit(BiayaPendidikan $biayaPendidikan)
    {
        return response()->json($biayaPendidikan);
    }

    public function update(Request $request, BiayaPendidikan $biayaPendidikan)
    {
        $validator = Validator::make($request->all(), [
            'program' => 'required|in:kb,tk_a,tk_b',
            'jenis_biaya' => 'required|in:uang_pangkal,SPP,seragam,buku,kegiatan',
            'nominal' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $biayaPendidikan->update($request->only(['program', 'jenis_biaya', 'nominal']));

        return response()->json(['message' => 'Biaya pendidikan berhasil diperbarui.']);
    }

    public function destroy(BiayaPendidikan $biayaPendidikan)
{
    // Tidak ada file, langsung hapus permanen
    $biayaPendidikan->forceDelete();

    return response()->json([
        'message' => 'Biaya pendidikan berhasil dihapus permanen.'
    ]);
}
}
