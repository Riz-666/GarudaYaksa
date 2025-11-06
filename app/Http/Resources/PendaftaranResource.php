<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class PendaftaranResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'no_pendaftaran' => $this->no_pendaftaran,
            'nama_siswa' => $this->nama_siswa,
            'nik_siswa' => $this->nik_siswa,
            'program' => $this->program,
            'program_name' => $this->getProgramName(),
            'status' => $this->status,
            'status_badge' => $this->getStatusText(),
            'tahun_ajaran' => $this->tahun_ajaran,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function getProgramName()
    {
        $programs = [
            'kb_a' => 'KB A (Usia 2-3 Tahun)',
            'kb_b' => 'KB B (Usia 3-4 Tahun)',
            'tk_a' => 'TK A (Usia 4-5 Tahun)',
            'tk_b' => 'TK B (Usia 5-6 Tahun)',
        ];
        return $programs[$this->program] ?? '-';
    }

    private function getStatusText()
    {
        $badges = [
            'diajukan' => 'Diajukan',
            'diproses' => 'Sedang Diproses',
            'diterima' => 'Diterima',
        ];
        return $badges[$this->status] ?? $this->status;
    }
}
