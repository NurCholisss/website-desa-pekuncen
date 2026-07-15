<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';
    
    protected $fillable = [
        'user_id', 'jenis_surat_id', 'kode_pengajuan', 'status', 
        'catatan_admin', 'tanggal_pengajuan', 'tanggal_selesai', 'files'
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class);
    }

    // Return files stored in JSON column as a collection of objects
    public function getFilesAttribute($value)
    {
        $files = [];

        if (is_array($value)) {
            $files = $value;
        } elseif (is_string($value) && $value !== '') {
            $files = json_decode($value, true) ?: [];
        } elseif (array_key_exists('files', $this->attributes ?? [])) {
            $files = json_decode($this->attributes['files'] ?? '[]', true) ?: [];
        }

        return collect($files)->map(function ($f) {
            return (object) $f;
        });
    }
}