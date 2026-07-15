<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerangkatDesa extends Model
{
    use HasFactory;

    protected $table = 'perangkat_desas';
    
    protected $fillable = ['user_id', 'nama', 'jabatan', 'kontak', 'kategori', 'urutan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
