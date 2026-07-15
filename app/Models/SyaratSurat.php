<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyaratSurat extends Model
{
    use HasFactory;

    protected $table = 'syarat_surat';
    
    protected $fillable = ['jenis_surat_id', 'syarat'];

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class);
    }
}