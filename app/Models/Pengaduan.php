<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';
    
    protected $fillable = ['user_id', 'judul', 'isi', 'media', 'status', 'balasan_admin'];

    protected $casts = [
        'media' => 'array',
    ];

    public function getMediaAttribute($value)
    {
        return collect($value ?: [])->map(fn($item) => (object) $item);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}