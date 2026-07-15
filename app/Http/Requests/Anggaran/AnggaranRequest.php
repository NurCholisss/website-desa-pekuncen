<?php

namespace App\Http\Requests\Anggaran;

use Illuminate\Foundation\Http\FormRequest;

class AnggaranRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'file_excel' => 'required|file|mimes:xlsx,xls|max:10240',
            'keterangan' => 'nullable|string',
        ];
    }
} 