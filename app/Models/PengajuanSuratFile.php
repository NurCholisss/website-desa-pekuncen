<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSuratFile extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat_files';
    
    protected $fillable = ['pengajuan_surat_id', 'nama_file', 'path_file'];

    public function pengajuanSurat()
    {
        return $this->belongsTo(PengajuanSurat::class);
    }
}