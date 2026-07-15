<?php

namespace App\Services;

use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SuratService
{
    /**
     * Update status and admin note for a PengajuanSurat
     *
     * @param PengajuanSurat $pengajuan
     * @param string $status
     * @param string|null $catatan
     * @return PengajuanSurat
     */
    public static function updateStatus(PengajuanSurat $pengajuan, string $status, ?string $catatan = null)
    {
        return DB::transaction(function () use ($pengajuan, $status, $catatan) {
            $pengajuan->status = $status;
            $pengajuan->catatan_admin = $catatan;

            if ($status === 'selesai') {
                $pengajuan->tanggal_selesai = now();
            } else {
                $pengajuan->tanggal_selesai = null;
            }

            $pengajuan->save();

            // Optional: log the change so admins can trace actions
            Log::info('PengajuanSurat status updated', [
                'id' => $pengajuan->id,
                'status' => $status,
                'catatan_admin' => $catatan,
            ]);

            return $pengajuan;
        });
    }
}
