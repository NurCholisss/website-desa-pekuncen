<?php

namespace App\Http\Requests\Galeri;

use Illuminate\Foundation\Http\FormRequest;

class StoreGaleriMediaRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'media.*' => 'required|image|mimes:jpg,jpeg,png,gif|max:5120',
        ];
    }

    public function messages()
    {
        return [
            'media.*.required' => 'File media harus diupload',
            'media.*.image' => 'File harus berupa gambar',
            'media.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau gif',
            'media.*.max' => 'Ukuran gambar maksimal 5MB',
        ];
    }
}
