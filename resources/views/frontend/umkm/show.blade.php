@extends('layouts.app')

@section('title', $umkm->nama . ' - UMKM Desa')

@section('content')
<div class="container-custom py-20">
    <div class="mb-8">
        <a href="{{ route('umkm.index') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700 transition"><i class="fas fa-arrow-left mr-2"></i>Kembali ke UMKM</a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="h-72 bg-gray-100 overflow-hidden">
            @if($umkm->thumbnail)
                <img src="{{ asset('storage/'.$umkm->thumbnail) }}" alt="{{ $umkm->nama }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gradient-to-br from-teal-50 to-blue-50 flex items-center justify-center text-teal-700 text-2xl font-semibold">Tanpa Gambar</div>
            @endif
        </div>
        <div class="p-10">
            <div class="flex flex-wrap gap-2 items-center text-sm text-white">
                <span class="px-4 py-2 rounded-full bg-teal-600">UMKM</span>
                <span class="px-4 py-2 rounded-full bg-slate-100 text-slate-700">{{ ucfirst($umkm->status) }}</span>
            </div>

            <h1 class="mt-6 text-4xl font-bold text-gray-900">{{ $umkm->nama }}</h1>
            <div class="mt-6 prose prose-slate max-w-none text-gray-700">
                {!! nl2br(e($umkm->deskripsi)) !!}
            </div>

            <div class="mt-10">
                <div class="rounded-3xl bg-slate-50 p-6">
                    <h2 class="text-xl font-semibold text-gray-900">Alamat</h2>
                    <p class="mt-3 text-gray-600">{{ $umkm->alamat ?? 'Alamat belum tersedia' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
