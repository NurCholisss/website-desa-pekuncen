<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Anggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggaran = Anggaran::latest()->paginate(15);
        return view('frontend.anggaran.index', compact('anggaran'));
    }

    public function download(Anggaran $anggaran)
    {
        return Storage::disk('public')->download($anggaran->file_excel);
    }

    public function file(Anggaran $anggaran)
    {
        $path = storage_path('app/public/' . $anggaran->file_excel);
        if (!file_exists($path)) abort(404);
        return response()->file($path);
    }

    public function preview(Anggaran $anggaran)
    {
        return view('anggaran.preview', compact('anggaran'));
    }
}