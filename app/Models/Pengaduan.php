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
        $items = [];

        if (is_array($value)) {
            $items = $value;
        } elseif (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            $items = is_array($decoded) ? $decoded : [];
        } elseif (is_object($value)) {
            $items = (array) $value;
        }

        return collect($items)->map(function ($item) {
            if (is_array($item)) {
                $data = $item;
            } elseif (is_object($item)) {
                $data = (array) $item;
            } else {
                $data = [];
            }

            $data['nama_file'] = $data['nama_file'] ?? 'File';
            $data['path_file'] = $data['path_file'] ?? '';
            $data['mime'] = $data['mime'] ?? $this->guessMimeType($data['path_file'] ?? $data['nama_file'] ?? '');

            return (object) $data;
        });
    }

    protected function guessMimeType(string $path): string
    {
        if ($path === '') {
            return '';
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp' => 'image/' . $extension,
            'mp4', 'mov', 'avi', 'webm', 'mkv' => 'video/' . $extension,
            default => '',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}