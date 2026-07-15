<?php

namespace App\Http\Requests\Surat;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanSuratRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isWarga();
    }

    public function rules()
    {
        return [
            'jenis_surat_id' => 'required|exists:jenis_surat,id',
            'files' => 'required|array',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }
}