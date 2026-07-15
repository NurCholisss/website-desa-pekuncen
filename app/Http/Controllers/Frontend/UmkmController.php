<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index()
    {
        $umkms = Umkm::where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(12);

        return view('frontend.umkm.index', compact('umkms'));
    }

    public function show($slug)
    {
        $umkm = Umkm::where('published_at', '<=', now())->where('slug', $slug)->firstOrFail();
        $umkmTerbaru = Umkm::where('published_at', '<=', now())
            ->where('id', '!=', $umkm->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('frontend.umkm.show', compact('umkm', 'umkmTerbaru'));
    }
}
