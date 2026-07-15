<?php

namespace App\Http\Requests\VisiMisi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVisiMisiRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'visi' => 'required|string',
            'misi' => 'required|string',
        ];
    }
}
