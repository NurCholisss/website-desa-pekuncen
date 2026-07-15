<?php

namespace App\Http\Requests\Pengaduan;

use Illuminate\Foundation\Http\FormRequest;

class PengaduanRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isWarga();
    }

    public function rules()
    {
        return [
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'media' => 'nullable|array|max:5',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240',
        ];
    }
}